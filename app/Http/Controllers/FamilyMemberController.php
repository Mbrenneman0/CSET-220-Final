<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Care_Activity;
use App\Models\Appointment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;
use Inertia\Response;

class FamilyMemberController extends Controller
{
    public function Dashboard($request): Response
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $patientId = $request->session()->get('family_patient_id');
        $selectedDate = $validated['date']
            ?? $request->session()->get('family_date', today()->toDateString());

        $patient = $patientId === null
            ? null
            : Patient::query()
            ->with('user:user_id,first_name,last_name')
            ->find($patientId);

        if ($patient === null) {
            $request->session()->forget([
                'family_patient_id',
                'family_date',
            ]);

            return Inertia::render('family/Dashboard', [
                'patient' => null,
                'selectedDate' => $selectedDate,
                'dailyActivity' => null,
                'appointments' => [],
            ]);
        }

        $request->session()->put('family_date', $selectedDate);

        $dailyActivity = Care_Activity::query()
            ->where(Care_Activity::PATIENT_ID, $patient->getKey())
            ->whereDate(Care_Activity::DATE, $selectedDate)
            ->orderByDesc('id')
            ->first();

        $appointments = Appointment::query()
            ->with('doctor.user:user_id,first_name,last_name')
            ->where(Appointment::PATIENT_ID, $patient->getKey())
            ->whereDate(Appointment::TIME_DATE, $selectedDate)
            ->orderBy(Appointment::TIME_DATE)
            ->get()
            ->map(fn(Appointment $appointment): array => [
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

        return Inertia::render('family/Dashboard', [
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
            'appointments' => $appointments,
        ]);
    }


    public function LookupPatient(Request $request): Response|RedirectResponse
    {
        //clear stored info from before
        $request->session()->forget([
            'family_patient_id',
            'family_date',
        ]);

        //validate info
        $validator = Validator::make($request->all(), [
            'patient_id' => ['required', 'integer'],
            'family_code' => ['required', 'string'],
            'date' => ['required', 'date_format:Y-m-d'],
        ]);

        //do validator errors without flashing fam code
        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput($request->except('family_code'));
        }

        $validated = $validator->validated();

        //find patient by id
        $patient = Patient::find($validated['patient_id']);

        //check if patient exists
        if (!$patient || !Hash::check($validated['family_code'], $patient->family_code)) {
            return back()->withErrors([
                'patient_id' => 'Invalid patient ID or family code.',
            ])->withInput($request->except('family_code'));
        }

        //store only patient id and date
        $request->session()->put([
            'family_patient_id' => $patient->patient_id,
            'family_date' => $validated['date'],
        ]);

        return redirect()->route('dashboard');
    }
}
