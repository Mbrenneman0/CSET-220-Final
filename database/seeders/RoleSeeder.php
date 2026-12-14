<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roleLevels = [
            UserRole::ADMIN->value => 100,
            UserRole::SUPERVISOR->value => 90,
            UserRole::DOCTOR->value => 50,
            UserRole::CAREGIVER->value => 40,
            UserRole::PATIENT->value => 30,
            UserRole::FAMILY_MEMBER->value => 10,
        ];

        foreach (UserRole::cases() as $role) {
            Role::firstOrCreate([
                Role::ROLE_NAME => $role->value,
            ], [
                Role::ROLE_LEVEL => $roleLevels[$role->value],
            ]);
        }
    }
}
