<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use App\Models\Appointment;
use App\Models\Prescription;
use App\Models\Medication;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DoctorController extends Controller
{
    public function Dashboard()
    {
        $appointments = Appointment::where(
            Appointment::DOCTOR_ID,
            Auth::id()
        )
            ->with([
                'patient.user',
                'patient.prescriptions.morningMed',
                'patient.prescriptions.afternoonMed',
                'patient.prescriptions.nightMed',
            ])
            ->orderBy(Appointment::TIME_DATE)
            ->get()
            ->map(function (Appointment $appointment) {
                $prescription = $appointment->patient
                    ->prescriptionOn($appointment->time_date);
                return [
                    'id' => $appointment->getRawOriginal(
                        Appointment::TIME_DATE
                    ),
                    ...$appointment->only([
                        'patient_name',
                        Appointment::TIME_DATE,
                        Appointment::COMPLETED,
                    ]),
                    'appointment_date' => $appointment->time_date
                        ->toDateString(),
                    'morning_med' =>
                        $prescription?->morningMed?->medication_name ?? 'None',
                    'afternoon_med' =>
                        $prescription?->afternoonMed?->medication_name ?? 'None',
                    'night_med' =>
                        $prescription?->nightMed?->medication_name ?? 'None',
                    'comments' => $appointment->comments,
                ];
            });

        return Inertia::render('doctor/Dashboard', [
            'appointments' => $appointments,
            'today' => today()->toDateString(),
        ]);
    }

    public function ViewAppointments(Appointment $appointment)
    {
        abort_unless(
            (int) $appointment->doctor_id === (int) Auth::id(),
            403
        );

        $appointment->load('patient.user');

        $referenceDate = $appointment->time_date->isFuture()
            ? today()->toDateString()
            : $appointment->time_date->toDateString();

        $prescriptions = $appointment->patient
            ->prescriptions()
            ->whereDate(Prescription::DATE, '<=', $referenceDate)
            ->with([
                'morningMed',
                'afternoonMed',
                'nightMed'
            ])
            ->orderByDesc(Prescription::DATE)
            ->get();

        $currentPrescription = $prescriptions->first();

        $canEdit = $appointment->time_date->isToday()
            && !$appointment->completed;

        $canPrescribe = $canEdit &&
            $currentPrescription?->date->toDateString()
                !== $referenceDate;

        $appointmentId = $appointment->getRawOriginal(
            Appointment::TIME_DATE
        );

        return Inertia::render('doctor/Appointment-Details', [

            'appointment' => [
                'id' => $appointmentId,
                'patient_id' => $appointment->patient_id,
                'patient_name' => $appointment->patient_name,
                'time_date' => $appointment->time_date
                    ->format('Y-m-d g:i A'),
                'completed' => $appointment->completed,
                'comments' => $appointment->comments,
            ],

            'prescriptions' => $prescriptions->map(
                fn (Prescription $prescription) => [
                    'id' => $prescription->getKey(),
                    'date' => $prescription->date->toDateString(),
                    'comments' => $prescription->comments,
                    'morning_med' => $prescription->morningMed
                        ?->medication_name,
                    'afternoon_med' => $prescription->afternoonMed
                        ?->medication_name,
                    'night_med' => $prescription->nightMed
                        ?->medication_name,
                ]
            ),

            'medications' => $canPrescribe
                ? Medication::orderBy(Medication::MEDICATION_NAME)
                    ->get([
                        Medication::MEDICATION_ID,
                        Medication::MEDICATION_NAME
                    ])
                : [],

            'currentMeds' => [
                'morning_med' => $currentPrescription?->morning_med,
                'afternoon_med' => $currentPrescription?->afternoon_med,
                'night_med' => $currentPrescription?->night_med,
            ],

            'canPrescribe' => $canPrescribe,

            'canComplete' => $canEdit,

            'saveUrl' => route(
                'doctor.appointments.prescriptions.store',
                ['appointment' => $appointmentId]
            ),

            'completeUrl' => route(
                'doctor.appointments.complete',
                ['appointment' => $appointmentId]
            ),
        ]);
    }

    public function CreatePrescription(
        Request $request,
        Appointment $appointment
    ): RedirectResponse {
        $appointmentKey = $appointment->getRawOriginal(Appointment::TIME_DATE);
        $doctorId = (int) Auth::id();

        DB::transaction(function () use ($request, $appointmentKey, $doctorId): void {
            $appointment = Appointment::query()
                ->lockForUpdate()
                ->findOrFail($appointmentKey);

            abort_unless((int) $appointment->doctor_id === $doctorId, 403);

            $date = $appointment->time_date->toDateString();

            if ($date !== today()->toDateString() || $appointment->completed) {
                throw ValidationException::withMessages([
                    'appointment' => 'Prescriptions can only be added to an open appointment scheduled for today.',
                ]);
            }

            $patient = $appointment->patient()->lockForUpdate()->firstOrFail();

            $medicationRules = [
                'present',
                'nullable',
                'integer',
                Rule::exists(Medication::class, Medication::MEDICATION_ID),
            ];

            $validated = $request->validate([
                Prescription::MORNING_MED => $medicationRules,
                Prescription::AFTERNOON_MED => $medicationRules,
                Prescription::NIGHT_MED => $medicationRules,
                Prescription::COMMENTS => ['required', 'string', 'max:2048'],
            ]);

            $current = $patient->prescriptionOn($appointment->time_date);

            if ($current?->date->toDateString() === $date) {
                throw ValidationException::withMessages([
                    'prescription' => 'This patient already has a prescription for this date.',
                ]);
            }

            $medicationFields = [
                Prescription::MORNING_MED,
                Prescription::AFTERNOON_MED,
                Prescription::NIGHT_MED,
            ];

            $medicationsChanged = false;

            foreach ($medicationFields as $field) {
                $submittedId = $validated[$field];
                $currentId = $current?->{$field};

                $submittedId = $submittedId === null ? null : (int) $submittedId;
                $currentId = $currentId === null ? null : (int) $currentId;

                if ($submittedId !== $currentId) {
                    $medicationsChanged = true;
                    break;
                }
            }

            if (!$medicationsChanged) {
                throw ValidationException::withMessages([
                    'prescription' => 'Change at least one medication before saving a new prescription.',
                ]);
            }

            $patient->prescriptions()->create([
                ...$validated,
                Prescription::DATE => $date,
            ]);
        });

        return redirect()->route('doctor.appointments.show', [
            'appointment' => $appointmentKey,
        ]);
    }

    public function CompleteAppointment(Appointment $appointment)
    {
        abort_unless(
            (int) $appointment->doctor_id === (int) Auth::id(),
            403
        );

        abort_unless(
            $appointment->time_date->isToday(),
            403
        );

        $appointment->completed = true;
        $appointment->save();

        return back()->with(
            'success',
            'Appointment completed successfully.'
        );
    }
}
