<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Patient;
use App\Models\Employee;
use App\Models\Care_Activity;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class SupervisorController extends Controller
{
    public function Dashboard(): Response
    {
        $patients = Patient::query()
            ->with([
                'user:user_id,first_name,last_name,phone_number,DOB',
                'care_activities' => fn ($query) => $query
                    ->whereDate(Care_Activity::DATE, today())
                    ->orderByDesc('id'),
            ])
            ->orderBy(Patient::GROUP_ID)
            ->orderBy(Patient::PATIENT_ID)
            ->get()
            ->map(fn (Patient $patient): array => [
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
                    ->map(fn (Care_Activity $activity): array => [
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
            ]);

        return Inertia::render('supervisor/Dashboard', [
            'patients' => $patients,
        ]);
    }

    public function CreateAppointment()
    {
        //
    }

    public function CreateRoster()
    {
        //
    }

    public function ApproveAccount(User $user)
    {
        $user->update(['is_approved' => true]);

        return back()->with('success', 'User account approved successfully.');
    }

    public function RejectAccount(User $user)
    {
        $user->update(['is_approved' => false]);

        return back()->with('success', 'User account rejected successfully.');
    }


    public function ViewAdminReport()
    {
        //
    }

    public function ViewPatients()
    {
        $patients = Patient::query()
        ->with('user:user_id,first_name,last_name,email,phone_number,DOB')
        ->get()
        ->map(fn (Patient $patient) => [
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
            ->map(fn (Employee $employee): array => [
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
