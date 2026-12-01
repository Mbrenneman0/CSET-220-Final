<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Enums\UserRole;
use App\Models\Role;
use App\Models\User;
use App\Models\Employee;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = require database_path('data/DefaultUsers.php');

        foreach($users as $user){
            $role = $user['role'];
            if (in_array($role,
                [
                    UserRole::ADMIN,
                    UserRole::SUPERVISOR,
                    UserRole::DOCTOR,
                    UserRole::CAREGIVER
                ],
                true)){            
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
                    $createdUser->employee()->create([
                        Employee::SALARY => fake()->numberBetween(30000, 200000),
                    ]);
                }
        }
        Employee::factory()->count(3)->withRole(UserRole::SUPERVISOR)->create();
        Employee::factory()->count(4)->withRole(UserRole::DOCTOR)->create();
        Employee::factory()->count(6)->withRole(UserRole::CAREGIVER)->create();
    }
}
