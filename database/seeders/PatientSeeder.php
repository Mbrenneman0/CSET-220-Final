<?php

namespace Database\Seeders;

use App\Enums\EmergencyRelation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Enums\UserRole;
use App\Models\GeneratedCode;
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

        $patients = Patient::whereHas('user', function ($query) {
            $query->where(User::IS_APPROVED, true);
        })->get();

        foreach ($users as $user) {
            $role = $user['role'];
            if ($role === UserRole::PATIENT){            
                    $min_age = $user['age_range']['min'];
                    $max_age = $user['age_range']['max'];
                    $createdUser = User::factory()
                        ->withRole(UserRole::PATIENT)
                        ->withAgeRange($min_age, $max_age)
                        ->create([
                            User::EMAIL => $user['email'],
                            User::PASSWORD => $user['password'],
                            User::IS_APPROVED => $user['is_approved']
                        ]);
                    
                    dump($user['family_code']);
                    GeneratedCode::create([
                        GeneratedCode::CODE => $user['family_code'],
                    ]);

                    Patient::factory()
                        ->for($createdUser, 'user')
                        ->create([
                            Patient::FAMILY_CODE => $user['family_code'],
                        ]);
                }
        }

        Patient::factory()->count(50)->create();
    }
}
