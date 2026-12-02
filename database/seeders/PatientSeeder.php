<?php

namespace Database\Seeders;

use App\Enums\EmergencyRelation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Enums\UserRole;
use App\Models\Role;
use App\Models\User;
use App\Models\Patient;
use Database\Factories\PatientFactory;

class PatientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = require database_path('data/DefaultUsers.php');

        foreach($users as $user){
            $role = $user['role'];
            if ($role === UserRole::PATIENT){            
                    $min_age = $user['age_range']['min'];
                    $max_age = $user['age_range']['max'];
                    $createdUser = User::create([
                        User::EMAIL => $user['email'],
                        User::PASSWORD => $user['password'],
                        User::ROLE_ID => Role::where(
                            Role::ROLE_NAME,
                            $role->value
                        )->firstOrFail()->getKey(),
                        User::FIRST_NAME => fake()->firstName(),
                        User::LAST_NAME => fake()->lastName(),
                        User::PHONE_NUMBER => fake()->unique()->numerify('##########'),
                        User::DOB => fake()->dateTimeBetween("-{$max_age} years", "-{$min_age} years"),
                        User::IS_APPROVED => $user['is_approved'],
                    ]);

                    $max_diff = max($createdUser->{User::DOB}->age - Patient::MIN_ADMISSION_AGE, 0);
                    $createdUser->patient()->create([
                        Patient::EMERGENCY_CONTACT=>fake()->name(),
                        Patient::EMERGENCY_PHONE=>fake()->unique()->numerify('##########'),
                        Patient::EMERGENCY_RELATION=>fake()->randomElement(EmergencyRelation::cases())->value,
                        Patient::ADMISSION_DATE=>fake()->dateTimeBetween("-{$max_diff} years", now()),
                        Patient::FAMILY_CODE=>$user['family_code'],
                    ]);
                }
        }

        Patient::factory()->count(50)->create();
    }
}
