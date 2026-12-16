<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Care_Activity;
use App\Models\Patient;
use App\Models\Prescription;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class PatientController extends Controller
{
    public function Dashboard(Request $request): Response
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $selectedDate = $validated['date'] ?? today()->toDateString();

        $patient = Patient::query()
            ->with('user:user_id,first_name,last_name')
            ->findOrFail(Auth::id());

        $dailyActivity = Care_Activity::query()
            ->where(Care_Activity::PATIENT_ID, $patient->getKey())
            ->whereDate(Care_Activity::DATE, $selectedDate)
            ->orderByDesc('id')
            ->first();

        $patient->load([
            'prescriptions' => fn($query) => $query
                ->whereDate(Prescription::DATE, '<=', $selectedDate)
                ->with([
                    'morningMed',
                    'afternoonMed',
                    'nightMed',
                ]),
        ]);
        $prescription = $patient->prescriptionOn(Carbon::parse($selectedDate));

        $appointments = Appointment::query()
            ->with('doctor.user:user_id,first_name,last_name')
            ->where(Appointment::PATIENT_ID, $patient->getKey())
            ->whereDate(Appointment::TIME_DATE, $selectedDate)
            ->orderBy(Appointment::TIME_DATE)
            ->get()
            ->map(fn (Appointment $appointment): array => [
                'id' => (string) $appointment->getKey(),
                'completed' => $appointment->completed,
                'doctor' => trim(
                    ($appointment->doctor?->user?->first_name ?? '') . ' ' .
                    ($appointment->doctor?->user?->last_name ?? '')
                ),
                'time' => $appointment->time_date !== null
                    ? Carbon::parse($appointment->time_date)->format('g:i A')
                    : null,
            ]);

        return Inertia::render('patient/Dashboard', [
            'patient' => [
                'patient_id' => $patient->getKey(),
                'name' => trim(
                    ($patient->user?->first_name ?? '') . ' ' .
                    ($patient->user?->last_name ?? '')
                ),
            ],
            'selectedDate' => $selectedDate,
            'dailyActivity' => $dailyActivity
                ? [
                    'morning_med' => $dailyActivity->morning_med,
                    'afternoon_med' => $dailyActivity->afternoon_med,
                    'night_med' => $dailyActivity->night_med,
                    'morning_meal' => $dailyActivity->morning_meal,
                    'afternoon_meal' => $dailyActivity->afternoon_meal,
                    'night_meal' => $dailyActivity->night_meal,
                ]
                : null,
            'prescribedMedications' => [
                'morning_med' => $prescription?->morningMed?->medication_name,
                'afternoon_med' => $prescription?->afternoonMed?->medication_name,
                'night_med' => $prescription?->nightMed?->medication_name,
            ],
            'appointments' => $appointments,
        ]);
    }
}
