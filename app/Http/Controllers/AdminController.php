<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\Patient;
use App\Models\Care_Activity;
use App\Models\Appointment;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Response;

class AdminController extends Controller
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

        return Inertia::render('admin/Dashboard', [
            'patients' => $patients,
            'selectedDate' => $selectedDate,
        ]);
    }

    public function ViewEmployees()
    {
        //
    }

    public function CreateAppointment()
    {
        //
    }

    public function CreateRoster()
    {
        //
    }

    public function ViewAdminReport()
    {
        //
    }

    public function ViewPayments()
    {
        //
    }

    public function MakePayment()
    {
        //
    }

    public function CreateUserRole(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            Role::ROLE_NAME => ['required', 'string', 'max:255'],
            Role::ROLE_LEVEL => ['required', 'integer', 'min:0', 'max:65535'],
        ]);

        Role::create($validated);

        return redirect()->route('admin.roles');
    }

    public function ViewUserRoles()
    {
        $roles = Role::all();

        return Inertia::render('admin/Roles', ['roles' => $roles]);
    }
}
