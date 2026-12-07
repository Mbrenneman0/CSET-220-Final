<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;

class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        $patients = Patient::whereHas('user', function ($query) {
            $query->where(User::IS_APPROVED, true);
        })->get();

        foreach ($patients as $patient) {
            $num_appointments = random_int(0, 10);

            for ($i = 0; $i < $num_appointments; $i++) {
                Appointment::factory()
                    ->for($patient)
                    ->create();
            }
        }
    }
}