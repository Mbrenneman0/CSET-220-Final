<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Care_Activity;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\Roster;
use App\Models\User;
use Carbon\CarbonPeriod;
use RuntimeException;

class CareActivitySeeder extends Seeder
{
    public function run(): void
    {
        $rosters = Roster::all()->keyBy(
            fn ($roster) => $roster->date->toDateString()
        );

        $patients = Patient::whereHas('user', function ($query) {
            $query->where(User::IS_APPROVED, true);
        })->with('prescriptions')->get();

        $caregiver_columns = [
            1 => Roster::CAREGIVER_1,
            2 => Roster::CAREGIVER_2,
            3 => Roster::CAREGIVER_3,
            4 => Roster::CAREGIVER_4,
        ];

        $today = today();

        foreach ($patients as $patient) {

            $prescriptions = $patient->prescriptions->keyBy(
                fn ($prescription) =>
                    $prescription->date->toDateString()
            );

            $current_prescription = null;

            $caregiver_column =
                $caregiver_columns[$patient->group_id]
                ?? throw new RuntimeException(
                    'Patient has no valid care group.'
                );

            $activities = [];

            $dates = CarbonPeriod::create(
                $patient->admission_date,
                $today
            );

            foreach ($dates as $date) {

                $date_string = $date->toDateString();

                $roster = $rosters->get($date_string)
                    ?? throw new RuntimeException(
                        "No roster found for {$date_string}."
                    );

                // Update the active prescription if it changed
                // on this date.
                $current_prescription =
                    $prescriptions->get(
                        $date_string,
                        $current_prescription
                    );

                $is_past = $date->lt($today);

                $activities[] = [
                    Care_Activity::PATIENT_ID =>
                        $patient->getKey(),

                    Care_Activity::CAREGIVER_ID =>
                        $roster->{$caregiver_column},

                    Care_Activity::DATE =>
                        $date_string,

                    Care_Activity::MORNING_MED =>
                        $is_past
                        && $current_prescription?->morning_med !== null
                        && fake()->boolean(98),

                    Care_Activity::AFTERNOON_MED =>
                        $is_past
                        && $current_prescription?->afternoon_med !== null
                        && fake()->boolean(98),

                    Care_Activity::NIGHT_MED =>
                        $is_past
                        && $current_prescription?->night_med !== null
                        && fake()->boolean(98),

                    Care_Activity::MORNING_MEAL =>
                        $is_past && fake()->boolean(95),

                    Care_Activity::AFTERNOON_MEAL =>
                        $is_past && fake()->boolean(95),

                    Care_Activity::NIGHT_MEAL =>
                        $is_past && fake()->boolean(95),

                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            foreach (array_chunk($activities, 500) as $chunk) {
                Care_Activity::insert($chunk);
            }
        }
    }
}