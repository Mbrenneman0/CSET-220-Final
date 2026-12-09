<?php

namespace App\Http\Controllers;

use App\Models\Care_Activity;
use App\Models\Patient;
use App\Models\Roster;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class CaregiverController extends Controller
{
    public function Dashboard(): Response
    {
        $roster = Roster::query()
            ->whereDate(Roster::DATE, today())
            ->first();
        $groupIds = [];

        if ($roster !== null) {
            foreach ([
                1 => Roster::CAREGIVER_1,
                2 => Roster::CAREGIVER_2,
                3 => Roster::CAREGIVER_3,
                4 => Roster::CAREGIVER_4,
            ] as $careGroupId => $caregiverColumn) {
                if ((int) $roster->getAttribute($caregiverColumn) === (int) Auth::id()) {
                    $groupIds[] = $careGroupId;
                }
            }
        }
        $groupIds = array_values(array_unique($groupIds));

        $patients = collect();
        if ($groupIds !== []) {
            $patients = Patient::query()
                ->whereIn(Patient::GROUP_ID, $groupIds)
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
        }

        return Inertia::render('caregiver/Dashboard', [
            'patients' => $patients,
        ]);
    }

    public function MarkActivity(
        \Illuminate\Http\Request $request,
        Patient $patient
    ): \Illuminate\Http\RedirectResponse
    {
        $roster = Roster::query()
            ->whereDate(Roster::DATE, today())
            ->first();

        $isAssignedToday = false;
        if ($roster !== null) {
            foreach ([
                1 => Roster::CAREGIVER_1,
                2 => Roster::CAREGIVER_2,
                3 => Roster::CAREGIVER_3,
                4 => Roster::CAREGIVER_4,
            ] as $groupId => $caregiverColumn) {
                if (
                    (int) $roster->getAttribute($caregiverColumn) === (int) Auth::id()
                    && (int) $patient->group_id === $groupId
                ) {
                    $isAssignedToday = true;
                    break;
                }
            }
        }

        abort_unless($isAssignedToday, 403, 'You are not assigned to this patient today.');

        $validated = $request->validate([
            'activity' => [
                'required',
                \Illuminate\Validation\Rule::in([
                    Care_Activity::MORNING_MED,
                    Care_Activity::AFTERNOON_MED,
                    Care_Activity::NIGHT_MED,
                    Care_Activity::MORNING_MEAL,
                    Care_Activity::AFTERNOON_MEAL,
                    Care_Activity::NIGHT_MEAL,
                ]),
            ],
            'completed' => ['required', 'boolean'],
        ]);

        $activity = Care_Activity::query()->firstOrNew([
            Care_Activity::CAREGIVER_ID => Auth::id(),
            Care_Activity::PATIENT_ID => $patient->getKey(),
            Care_Activity::DATE => today()->toDateString(),
        ]);
        $activity->setAttribute($validated['activity'], $validated['completed']);
        $activity->save();

        return back()->with('success', 'Daily activity updated.');
    }
}
