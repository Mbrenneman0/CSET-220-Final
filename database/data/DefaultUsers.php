<?php

use App\Models\User;
use App\Models\Role;
use App\Enums\UserRole;

return [
    [
        'email' => 'admin1@oldpeople.com',
        'password' => 'admin1',
        'role' => UserRole::ADMIN->value,
        'age_range' => ['min' => 25, 'max' => 60],
        'is_approved' => 1,
    ],
    [
        'email' => 'patient1@oldpeople.com',
        'password' => 'patient1',
        'role' => UserRole::PATIENT->value,
        'age_range' => ['min' => 70, 'max' => 100],
        'is_approved' => 1,
    ],
    [
        'email' => 'patient2@oldpeople.com',
        'password' => 'patient2',
        'role' => UserRole::PATIENT->value,
        'age_range' => ['min' => 70, 'max' => 100],
        'is_approved' => 1,
    ],
    [
        'email' => 'patient3@oldpeople.com',
        'password' => 'patient3',
        'role' => UserRole::PATIENT->value,
        'age_range' => ['min' => 70, 'max' => 100],
        'is_approved' => 0,
    ],
    [
        'email' => 'supervisor1@oldpeople.com',
        'password' => 'supervisor1',
        'role' => UserRole::SUPERVISOR->value,
        'age_range' => ['min' => 30, 'max' => 60],
        'is_approved' => 1,
    ],
    [
        'email' => 'supervisor2@oldpeople.com',
        'password' => 'supervisor2',
        'role' => UserRole::SUPERVISOR->value,
        'age_range' => ['min' => 40, 'max' => 60],
        'is_approved' => 1,
    ],
    [
        'email' => 'supervisor3@oldpeople.com',
        'password' => 'supervisor3',
        'role' => UserRole::SUPERVISOR->value,
        'age_range' => ['min' => 35, 'max' => 60],
        'is_approved' => 1,
    ],
    [
        'email' => 'doctor1@oldpeople.com',
        'password' => 'doctor1',
        'role' => UserRole::DOCTOR->value,
        'age_range' => ['min' => 27, 'max' => 60],
        'is_approved' => 1,
    ],
    [
        'email' => 'doctor2@oldpeople.com',
        'password' => 'doctor2',
        'role' => UserRole::DOCTOR->value,
        'age_range' => ['min' => 27, 'max' => 60],
        'is_approved' => 1,
    ],
    [
        'email' => 'doctor3@oldpeople.com',
        'password' => 'doctor3',
        'role' => UserRole::DOCTOR->value,
        'age_range' => ['min' => 27, 'max' => 60],
        'is_approved' => 1,
    ],
    [
        'email' => 'doctor4@oldpeople.com',
        'password' => 'doctor4',
        'role' => UserRole::DOCTOR->value,
        'age_range' => ['min' => 27, 'max' => 60],
        'is_approved' => 1,
    ],
    [
        'email' => 'caregiver1@oldpeople.com',
        'password' => 'caregiver1',
        'role' => UserRole::CAREGIVER->value,
        'age_range' => ['min' => 20, 'max' => 40],
        'is_approved' => 1,
    ],
    [
        'email' => 'caregiver2@oldpeople.com',
        'password' => 'caregiver2',
        'role' => UserRole::CAREGIVER->value,
        'age_range' => ['min' => 20, 'max' => 40],
        'is_approved' => 1,
    ],
    [
        'email' => 'caregiver3@oldpeople.com',
        'password' => 'caregiver3',
        'role' => UserRole::CAREGIVER->value,
        'age_range' => ['min' => 20, 'max' => 40],
        'is_approved' => 1,
    ],
    [
        'email' => 'caregiver4@oldpeople.com',
        'password' => 'caregiver4',
        'role' => UserRole::CAREGIVER->value,
        'age_range' => ['min' => 20, 'max' => 40],
        'is_approved' => 1,
    ],
    [
        'email' => 'family1@oldpeople.com',
        'password' => 'family1',
        'role' => UserRole::FAMILY_MEMBER->value,
        'age_range' => ['min' => 20, 'max' => 60],
        'is_approved' => 1,
        ],
    [
        'email' => 'family2@oldpeople.com',
        'password' => 'family1',
        'role' => UserRole::FAMILY_MEMBER->value,
        'age_range' => ['min' => 20, 'max' => 60],
        'is_approved' => 1,
    ],
    [
        'email' => 'family3@oldpeople.com',
        'password' => 'family1',
        'role' => UserRole::FAMILY_MEMBER->value,
        'age_range' => ['min' => 20, 'max' => 60],
        'is_approved' => 1,
    ],
    [
        'email' => 'family4@oldpeople.com',
        'password' => 'family1',
        'role' => UserRole::FAMILY_MEMBER->value,
        'age_range' => ['min' => 20, 'max' => 60],
        'is_approved' => 0,
    ],
];

// return [
//     new User([
//         User::EMAIL => 'admin1@oldpeople.com',
//         User::PASSWORD => 'admin1',
//         User::ROLE_ID => Role::where(
//             Role::ROLE_NAME,
//             UserRole::ADMIN->value
//         )->firstOrFail()->getKey(),
//         User::FIRST_NAME => fake()->firstName(),
//         User::LAST_NAME => fake()->lastName(),
//         User::PHONE_NUMBER => fake()->unique()->numerify('##########'),
//         User::DOB => fake()->dateTimeBetween('-60 years', '-30 years'),
//     ]),
//     new User([
//         User::EMAIL => 'patient1@oldpeople.com',
//         User::PASSWORD => 'pat1',
//         User::ROLE_ID => Role::where(
//             Role::ROLE_NAME,
//             UserRole::PATIENT->value
//         )->firstOrFail()->getKey(),
//         User::FIRST_NAME => fake()->firstName(),
//         User::LAST_NAME => fake()->lastName(),
//         User::PHONE_NUMBER => fake()->unique()->numerify('##########'),
//         User::DOB => fake()->dateTimeBetween('-60 years', '-30 years'),
//     ]),
//     new User([
//         User::EMAIL => 'patient2@oldpeople.com',
//         User::PASSWORD => 'pat2',
//         User::ROLE_ID => Role::where(
//             Role::ROLE_NAME,
//             UserRole::PATIENT->value
//         )->firstOrFail()->getKey(),
//         User::FIRST_NAME => fake()->firstName(),
//         User::LAST_NAME => fake()->lastName(),
//         User::PHONE_NUMBER => fake()->unique()->numerify('##########'),
//         User::DOB => fake()->dateTimeBetween('-60 years', '-30 years'),
//     ]),
// ];