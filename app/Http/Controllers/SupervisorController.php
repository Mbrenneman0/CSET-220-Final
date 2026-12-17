<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Patient;
use App\Models\Employee;
use App\Models\Care_Group;
use App\Models\Care_Activity;
use App\Models\Appointment;
use App\Models\Roster;
use App\Enums\UserRole;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\UniqueConstraintViolationException;

class SupervisorController extends Controller
{
    public function Dashboard(Request $request): Response
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $selectedDate = $validated['date'] ?? today()->toDateString();

        $patients = Patient::query()
            ->with([
                'user:user_id,first_name,last_name,phone_number,DOB',
                'care_activities' => fn($query) => $query
                    ->whereDate(Care_Activity::DATE, $selectedDate)
                    ->orderByDesc('id'),
                'appointments' => fn($query) => $query
                    ->with('doctor.user:user_id,first_name,last_name')
                    ->whereDate(Appointment::TIME_DATE, $selectedDate)
                    ->orderBy(Appointment::TIME_DATE),
            ])
            ->orderBy(Patient::GROUP_ID)
            ->orderBy(Patient::PATIENT_ID)
            ->get()
            ->map(fn(Patient $patient): array => [
                'id' => $patient->getKey(),
                'patient_id' => $patient->getKey(),
                'group_id' => $patient->group_id === null
                    ? null
                    : (int) $patient->group_id,
                'name' => trim(
                    ($patient->user?->first_name ?? '') . ' ' .
                        ($patient->user?->last_name ?? '')
                ),
                'phone' => $patient->user?->phone_number,
                'dob' => $patient->user?->DOB?->format('Y-m-d'),
                'admission_date' => $patient->admission_date?->format('Y-m-d'),
                'daily_activities' => $patient->care_activities
                    ->take(1)
                    ->values()
                    ->map(fn(Care_Activity $activity): array => [
                        'date' => $activity->date
                            ? \Illuminate\Support\Carbon::parse($activity->date)->toDateString()
                            : null,
                        'morning_med' => $activity->morning_med,
                        'afternoon_med' => $activity->afternoon_med,
                        'night_med' => $activity->night_med,
                        'morning_meal' => $activity->morning_meal,
                        'afternoon_meal' => $activity->afternoon_meal,
                        'night_meal' => $activity->night_meal,
                    ])
                    ->all(),
                'appointments' => $patient->appointments
                    ->map(fn(Appointment $appointment): array => [
                        'id' => (string) $appointment->getKey(),
                        'completed' => $appointment->completed,
                        'doctor' => trim(
                            ($appointment->doctor?->user?->first_name ?? '') . ' ' .
                                ($appointment->doctor?->user?->last_name ?? '')
                        ),
                        'time' => $appointment->time_date
                            ? \Illuminate\Support\Carbon::parse($appointment->time_date)->format('g:i A')
                            : null,
                    ])
                    ->all(),
            ]);

        return Inertia::render('supervisor/Dashboard', [
            'patients' => $patients,
            'selectedDate' => $selectedDate,
        ]);
    }

    public function NewAppointment(): Response
    {
        $today = today()->toDateString();

        $patients = Patient::query()
            ->with('user')
            ->whereHas('user', fn ($query) => $query->where(User::IS_APPROVED, true))
            ->whereNotNull(Patient::ADMISSION_DATE)
            ->orderBy(Patient::PATIENT_ID)
            ->get()
            ->map(fn (Patient $patient): array => [
                'id' => $patient->getKey(),
                'name' => $patient->patient_name,
                'admission_date' => $patient->admission_date->toDateString(),
            ]);

        $rosters = Roster::query()
            ->with('doctor.user.role')
            ->where(Roster::DATE, '>=', $today)
            ->orderBy(Roster::DATE)
            ->get()
            ->map(function (Roster $roster): array {
                $doctor = $this->scheduledDoctor($roster);

                return [
                    'date' => $roster->date->toDateString(),
                    'doctor_name' => $doctor?->fullName(),
                ];
            });

        return Inertia::render('shared/Create-Appointment', [
            'patients' => $patients,
            'rosters' => $rosters,
            'today' => $today,
            'timezone' => config('app.timezone'),
            'storeUrl' => route('appointments.store'),
            'cancelUrl' => route('dashboard'),
        ]);
    }

    public function CreateAppointment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'patient_id' => [
                'required',
                'integer',
                Rule::exists('patients', Patient::PATIENT_ID),
            ],
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'time' => ['required', 'date_format:H:i'],
            'confirmed' => ['required', 'accepted'],
            'doctor_id' => ['prohibited'],
        ]);

        $timeDate = $validated['date'] . ' ' . $validated['time'] . ':00';

        try {
            $doctorName = DB::transaction(function () use ($validated, $timeDate): string {
                // Serialize bookings for this roster date.
                $roster = Roster::query()
                    ->whereKey($validated['date'])
                    ->lockForUpdate()
                    ->first();

                if ($roster === null) {
                    throw ValidationException::withMessages([
                        'date' => 'No roster exists for this date. Create its roster first.',
                    ]);
                }

                $doctor = $this->scheduledDoctor($roster);

                if ($doctor === null) {
                    throw ValidationException::withMessages([
                        'date' => 'This roster does not have an approved doctor.',
                    ]);
                }

                $patient = Patient::query()
                    ->with('user')
                    ->find($validated['patient_id']);

                if ($patient === null || $patient->user?->isApproved() !== true) {
                    throw ValidationException::withMessages([
                        'patient_id' => 'Select an approved patient.',
                    ]);
                }

                if (
                    $patient->admission_date === null
                    || $validated['date'] < $patient->admission_date->toDateString()
                ) {
                    throw ValidationException::withMessages([
                        'date' => 'The appointment must be on or after the admission date.',
                    ]);
                }

                if ($timeDate < now()->toDateTimeString()) {
                    throw ValidationException::withMessages([
                        'time' => 'Choose an appointment time that has not passed.',
                    ]);
                }

                if (Appointment::whereKey($timeDate)->exists()) {
                    throw ValidationException::withMessages([
                        'time' => 'That appointment time is already booked.',
                    ]);
                }

                $appointment = new Appointment();
                $appointment->patient_id = $patient->getKey();
                $appointment->time_date = $timeDate;

                // Core requirement 17: assignment comes from the database roster.
                $appointment->doctor_id = $roster->doctor_id;
                $appointment->completed = false;
                $appointment->save();

                return $doctor->fullName();
            });
        } catch (UniqueConstraintViolationException $exception) {
            throw ValidationException::withMessages([
                'time' => 'That appointment time was just booked. Choose another time.',
            ]);
        }

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Appointment created. Assigned doctor: ' . $doctorName . '.',
        ]);

        return to_route('dashboard', ['date' => $validated['date']]);
    }

    private function scheduledDoctor(Roster $roster): ?Employee
    {
        $roster->loadMissing('doctor.user.role');
        $doctor = $roster->doctor;

        if (
            $doctor?->user?->isApproved() !== true
            || $doctor->user->role?->role_name !== UserRole::DOCTOR->value
        ) {
            return null;
        }

        return $doctor;
    }

    public function CreateRoster(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'date_format:Y-m-d', Rule::unique('rosters', Roster::DATE)],
            'supervisor_id' => ['required', 'integer', Rule::exists('employees', Employee::EMPLOYEE_ID)],
            'doctor_id' => ['required', 'integer', Rule::exists('employees', Employee::EMPLOYEE_ID)],
            'caregiver_1' => ['required', 'integer', Rule::exists('employees', Employee::EMPLOYEE_ID)],
            'caregiver_2' => ['required', 'integer', Rule::exists('employees', Employee::EMPLOYEE_ID)],
            'caregiver_3' => ['required', 'integer', Rule::exists('employees', Employee::EMPLOYEE_ID)],
            'caregiver_4' => ['required', 'integer', Rule::exists('employees', Employee::EMPLOYEE_ID)],
        ]);

        $roleByField = [
            'supervisor_id' => UserRole::SUPERVISOR->value,
            'doctor_id' => UserRole::DOCTOR->value,
            'caregiver_1' => UserRole::CAREGIVER->value,
            'caregiver_2' => UserRole::CAREGIVER->value,
            'caregiver_3' => UserRole::CAREGIVER->value,
            'caregiver_4' => UserRole::CAREGIVER->value,
        ];
        $employeeIds = collect(array_keys($roleByField))
            ->map(fn(string $field) => $validated[$field] ?? null)
            ->filter()
            ->unique()
            ->all();
        $employees = Employee::query()
            ->with('user.role')
            ->whereIn(Employee::EMPLOYEE_ID, $employeeIds)
            ->get()
            ->keyBy(Employee::EMPLOYEE_ID);
        $roleErrors = [];

        foreach ($roleByField as $field => $role) {
            $employee = $employees->get($validated[$field]);

            if ($employee?->user?->role?->role_name !== $role) {
                $roleErrors[$field] = "Select a valid {$role}.";
            }
        }

        if ($roleErrors !== []) {
            throw ValidationException::withMessages($roleErrors);
        }

        Roster::create($validated);

        return back()->with('success', 'Roster created successfully.');
    }


    public function ApproveAccount(Request $request, User $user): RedirectResponse
    {
        $employeeRoles = [
            UserRole::DOCTOR->value,
            UserRole::SUPERVISOR->value,
            UserRole::CAREGIVER->value,
        ];

        $isEmployee = in_array($user->role->role_name, $employeeRoles, true);

        $validated = $request->validate([
            'salary' => $isEmployee
                ? ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:99999999.99']
                : ['prohibited'],
        ]);

        $isPatient = $user->role->role_name === UserRole::PATIENT->value;

        DB::transaction(function () use ($user, $isEmployee, $isPatient, $validated): void {
            if ($isEmployee) {
                $user->employee()->firstOrCreate([], [
                    Employee::SALARY => $validated['salary'],
                ]);
            }

            if ($isPatient) {
                $patient = $user->patient()->lockForUpdate()->firstOrFail();

                if ($patient->{Patient::GROUP_ID} === null) {
                    $group = Care_Group::withCount('patients')
                        ->orderBy('patients_count')
                        ->orderBy(Care_Group::GROUP_ID)
                        ->firstOrFail();

                    $patient->update([Patient::GROUP_ID => $group->getKey()]);
                }
            }

            $user->update([User::IS_APPROVED => true]);
        });

        return back()->with('success', 'User account approved successfully.');
    }


    public function RejectAccount(User $user)
    {
        $user->update(['is_approved' => false]);

        return back()->with('success', 'User account rejected successfully.');
    }


    public function ViewAdminReport(Request $request): Response
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $activityStatus = static fn(?Care_Activity $activity, string $field): string =>
        $activity === null
            ? 'Not recorded'
            : ($activity->{$field} ? 'Completed' : 'Not completed');

        $selectedDate = $validated['date'] ?? today()->toDateString();

        $patients = Patient::query()
            ->with([
                'user:user_id,first_name,last_name',
                'care_activities' => fn($query) => $query
                    ->whereDate(Care_Activity::DATE, $selectedDate)
                    ->orderByDesc('id'),
                'appointments' => fn($query) => $query
                    ->with('doctor.user:user_id,first_name,last_name')
                    ->whereDate(Appointment::TIME_DATE, $selectedDate)
                    ->orderBy(Appointment::TIME_DATE),
            ])
            ->orderBy(Patient::GROUP_ID)
            ->orderBy(Patient::PATIENT_ID)
            ->get()
            ->map(function (Patient $patient) use ($activityStatus): array {
                $activity = $patient->care_activities->first();

                $appointmentStatuses = $patient->appointments
                    ->map(function (Appointment $appointment): string {
                        $status = $appointment->completed
                            ? 'Completed'
                            : 'Not completed';
                        $doctorName = trim(
                            ($appointment->doctor?->user?->first_name ?? '') . ' ' .
                                ($appointment->doctor?->user?->last_name ?? '')
                        );
                        $details = implode(', ', array_filter([
                            $doctorName !== '' ? $doctorName : null,
                            $appointment->time_date
                                ? \Illuminate\Support\Carbon::parse($appointment->time_date)->format('g:i A')
                                : null,
                        ]));

                        return $details === ''
                            ? $status
                            : "{$status} - {$details}";
                    })
                    ->implode('; ');

                return [
                    'patient_id' => $patient->getKey(),
                    'group_id' => $patient->group_id === null
                        ? null
                        : (int) $patient->group_id,
                    'name' => trim(
                        ($patient->user?->first_name ?? '') . ' ' .
                            ($patient->user?->last_name ?? '')
                    ),
                    'morning_med' => $activityStatus($activity, Care_Activity::MORNING_MED),
                    'afternoon_med' => $activityStatus($activity, Care_Activity::AFTERNOON_MED),
                    'night_med' => $activityStatus($activity, Care_Activity::NIGHT_MED),
                    'morning_meal' => $activityStatus($activity, Care_Activity::MORNING_MEAL),
                    'afternoon_meal' => $activityStatus($activity, Care_Activity::AFTERNOON_MEAL),
                    'night_meal' => $activityStatus($activity, Care_Activity::NIGHT_MEAL),
                    'doctor_appointment' => $appointmentStatuses !== ''
                        ? $appointmentStatuses
                        : 'No appointment scheduled',
                ];
            });

        return Inertia::render('supervisor/Reports', [
            'patients' => $patients,
            'reportDate' => $selectedDate,
        ]);
    }

    public function ViewPatients()
    {
        $patients = Patient::query()
            ->with('user:user_id,first_name,last_name,email,phone_number,DOB')
            ->get()
            ->map(fn(Patient $patient) => [
                'patient_id' => $patient->patient_id,
                'name' => trim(
                    ($patient->user?->first_name ?? '') . ' ' .
                        ($patient->user?->last_name ?? '')
                ),
                'email' => $patient->user?->email,
                'phone' => $patient->user?->phone_number,
                'dob' => $patient->user?->DOB?->format('Y-m-d'),
                'emergency_contact' => $patient->emergency_contact,
                'emergency_phone' => $patient->emergency_phone,
                'admission_date' => $patient->admission_date
                    ? \Illuminate\Support\Carbon::parse($patient->admission_date)->format('Y-m-d')
                    : null,
            ]);

        return Inertia::render('admin/Patients', [
            'patients' => $patients,
        ]);
    }

    public function ViewEmployees(): Response
    {
        $employees = Employee::query()
            ->with('user.role')
            ->get()
            ->map(fn(Employee $employee): array => [
                'id' => $employee->getKey(),
                'name' => trim(
                    ($employee->user?->first_name ?? '') . ' ' .
                        ($employee->user?->last_name ?? '')
                ),
                'email' => $employee->user?->email,
                'phone' => $employee->user?->phone_number,
                'role' => $employee->user?->role?->role_name,
                'salary' => $employee->salary,
            ]);

        return Inertia::render('admin/Employees', [
            'employees' => $employees,
        ]);
    }

    public function RegistrationApprovals(): Response
    {
        $applicants = User::query()
            ->with('role')
            ->latest()
            ->get()
            ->map(fn(User $user): array => [
                'id' => $user->getKey(),
                'name' => "{$user->first_name} {$user->last_name}",
                'role' => $user->role->role_name,
                'email' => $user->email,
                'phone' => $user->phone_number,
                'date' => $user->created_at?->toDateString(),
                'is_approved' => $user->is_approved,
            ]);

        return Inertia::render('admin/Registration-Approval', [
            'applicants' => $applicants,
        ]);
    }
}
