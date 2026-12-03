<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FamilyMemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = require database_path('data/DefaultUsers.php');

        foreach($users as $user){
            $role = $user['role'];
            if($role === UserRole::FAMILY_MEMBER){
                    $min_age = $user['age_range']['min'];
                    $max_age = $user['age_range']['max'];
                    User::factory()
                        ->withRole(UserRole::FAMILY_MEMBER)
                        ->withAgeRange($min_age, $max_age)
                        ->create([
                            User::EMAIL => $user['email'],
                            User::PASSWORD => $user['password'],
                            User::IS_APPROVED => $user['is_approved']
                        ]);
            }
        }

        User::factory()->count(10)->withRole(UserRole::FAMILY_MEMBER)->withAgeRange(20, 60)->create();
    }
}
