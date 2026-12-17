<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\Patient;
use App\Models\Care_Activity;
use App\Models\Appointment;
use App\Models\Payment;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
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

    public function ViewPayments(): Response
    {
        $payments = Payment::query()
            ->select([
                Payment::PAYMENT_ID,
                Payment::PATIENT_ID,
                Payment::PAYMENT_AMOUNT,
                Payment::DATE,
            ])
            ->with([
                'patient:' . Patient::PATIENT_ID,
                'patient.user:user_id,first_name,last_name',
            ])
            ->orderByDesc(Payment::DATE)
            ->orderByDesc(Payment::PAYMENT_ID)
            ->get()
            ->map(fn(Payment $payment): array => [
                'payment_id' => $payment->getKey(),
                'patient' => $payment->patient?->user?->fullName(),
                'payment_amount' => $payment->payment_amount,
                'date' => $payment->date
                    ? \Illuminate\Support\Carbon::parse($payment->date)->toDateString()
                    : null,
            ]);

        $patients = Patient::query()
            ->with([
                'user:user_id,first_name,last_name',
                'prescriptions',
            ])
            ->withCount([
                'appointments as completed_appointments_count' => fn($query) =>
                $query->where(Appointment::COMPLETED, true),
            ])
            ->withSum('payments', Payment::PAYMENT_AMOUNT)
            ->orderBy(Patient::PATIENT_ID)
            ->get()
            ->map(fn(Patient $patient): array => [
                'id' => $patient->getKey(),
                'name' => $patient->user?->fullName(),
                'outstanding_balance' => $patient->outstandingBalance(),
            ]);

        return Inertia::render('admin/Payments', [
            'payments' => $payments,
            'patients' => $patients,
            'defaultPaymentDate' => today()->toDateString(),
        ]);
    }

    public function MakePayment(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            Payment::PATIENT_ID => [
                'required',
                'integer',
                Rule::exists('patients', Patient::PATIENT_ID),
            ],
            Payment::PAYMENT_AMOUNT => [
                'required',
                'numeric',
                'gt:0',
                'decimal:0,2',
                'max:999999.99',
            ],
            Payment::DATE => ['required', 'date_format:Y-m-d'],
        ]);

        Payment::create($validated);

        return redirect()
            ->route('admin.payments')
            ->with('success', 'Payment recorded successfully.');
    }

    public function CreateUserRole(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            Role::ROLE_NAME => ['required', 'string', 'max:255', 'unique:roles,role_name'],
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
