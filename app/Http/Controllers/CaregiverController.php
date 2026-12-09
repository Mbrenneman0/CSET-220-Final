<?php

namespace App\Http\Controllers;

use App\Models\Care_Activity;
use App\Models\Patient;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class CaregiverController extends Controller
{
    public function Dashboard(): Response
    {
        $patients = Patient::query()
            ->with([
                'user:user_id,first_name,last_name,email,phone_number,DOB',
                'care_activities' => fn ($query) => $query
                    ->where(Care_Activity::CAREGIVER_ID, Auth::id())
                    ->whereDate(Care_Activity::DATE, today()),
            ])
            ->orderBy(Patient::PATIENT_ID)
            ->get()
            ->map(fn (Patient $patient): array => [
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
                'admission_date' => $patient->admission_date?->format('Y-m-d'),
                'daily_activities' => $patient->care_activities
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

        return Inertia::render('caregiver/Dashboard', [
            'patients' => $patients,
        ]);
    }

    public function MarkActivity()
    {
        //
    }
}
