<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Roster;
use RuntimeException;

class AppointmentFactory extends Factory
{
    public function definition(): array
    {
        $comments = require database_path('data/AppointmentComments.php');
        return [
            Appointment::PATIENT_ID => Patient::factory(),

            Appointment::TIME_DATE => function (array $attributes) {
                $patient = Patient::findOrFail(
                    $attributes[Appointment::PATIENT_ID]
                );

                return $this->generateAppointmentDate($patient);
            },

            Appointment::DOCTOR_ID => function (array $attributes) {
                $date = Carbon::parse(
                    $attributes[Appointment::TIME_DATE]
                )->toDateString();

                return Roster::findOrFail($date)->doctor_id;
            },

            Appointment::COMPLETED => function (array $attributes) {
                return Carbon::parse(
                    $attributes[Appointment::TIME_DATE]
                )->isPast() && fake()->boolean(90);
            },
            Appointment::COMMENTS => fake()->randomElement($comments),
        ];
    }

    private function generateAppointmentDate(Patient $patient): string
    {
        $rosters = Roster::where(
            Roster::DATE,
            '>=',
            $patient->admission_date->toDateString()
        )->get();

        if ($rosters->isEmpty()) {
            throw new RuntimeException(
                'No eligible roster dates found.'
            );
        }

        [$past, $upcoming] = $rosters->partition(
            fn ($roster) => $roster->date->lt(today())
        );

        for ($attempt = 0; $attempt < 100; $attempt++) {
            $pool = fake()->boolean(25) ? $upcoming : $past;

            if ($pool->isEmpty()) {
                $pool = $rosters;
            }

            $roster = $pool->random();

            $date = $roster->date->copy()
                ->setTime(9, 0)
                ->addMinutes(30 * random_int(0, 15))
                ->toDateTimeString();

            if (!Appointment::whereKey($date)->exists()) {
                return $date;
            }
        }

        throw new RuntimeException(
            'Unable to generate a unique appointment time.'
        );
    }
}