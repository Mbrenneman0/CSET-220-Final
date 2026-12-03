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
                    $createdUser = User::factory()
                        ->withRole($role)
                        ->withAgeRange($min_age, $max_age)   
                        ->create([
                            User::EMAIL => $user['email'],
                            User::PASSWORD => $user['password'],
                            User::IS_APPROVED => $user['is_approved'],
                        ]);
                    Employee::factory()
                        ->for($createdUser, 'user')
                        ->create();
                }
        }
        Employee::factory()->count(3)->withRole(UserRole::SUPERVISOR)->create();
        Employee::factory()->count(4)->withRole(UserRole::DOCTOR)->create();
        Employee::factory()->count(6)->withRole(UserRole::CAREGIVER)->create();
    }
}
