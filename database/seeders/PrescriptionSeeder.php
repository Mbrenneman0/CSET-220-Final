<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Appointment;
use App\Models\Medication;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\User;

class PrescriptionSeeder extends Seeder
{
    public function run(): void
    {
        $medications = Medication::pluck(
            Medication::MEDICATION_ID
        );

        $patients = Patient::whereHas('user', function ($query) {
            $query->where(User::IS_APPROVED, true);
        })->get();

        foreach ($patients as $patient) {

            $current_meds = [
                Prescription::MORNING_MED => null,
                Prescription::AFTERNOON_MED => null,
                Prescription::NIGHT_MED => null,
            ];

            $appointments = $patient->appointments()
                ->where(Appointment::COMPLETED, true)
                ->where(Appointment::TIME_DATE, '<=', now())
                ->orderBy(Appointment::TIME_DATE)
                ->get()
                ->unique(fn ($appointment) =>
                    $appointment->time_date->toDateString()
                );

            foreach ($appointments as $appointment) {

                // 40% chance of changing medications
                if (!fake()->boolean(40)) {
                    continue;
                }

                // Select a medication time to change
                $med_time = array_rand($current_meds);

                // Include null to allow discontinuing medication
                $options = $medications
                    ->concat([null])
                    ->reject(fn ($medication) =>
                        $medication === $current_meds[$med_time]
                    );

                if ($options->isEmpty()) {
                    continue;
                }

                $current_meds[$med_time] = $options->random();

                $patient->prescriptions()->create([
                    Prescription::DATE =>
                        $appointment->time_date->toDateString(),

                    Prescription::COMMENTS =>
                        'Medication regimen updated.',

                    ...$current_meds,
                ]);
            }
        }
    }
}