<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use App\Enums\UserRole;
use App\Enums\EmergencyRelation;
use App\Models\Care_Group;
use App\Models\Patient;
use App\Models\User;
use App\Models\GeneratedCode;

class PatientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        [$minAge, $maxAge] = [Patient::MIN_ADMISSION_AGE, 99];
        return [
            Patient::PATIENT_ID => User::factory()
                ->withRole(UserRole::PATIENT)
                ->withAgeRange($minAge, $maxAge)
                ->state([
                    User::IS_APPROVED => true,
                ]),
            Patient::FAMILY_CODE => fn () => Hash::make(
                    GeneratedCode::generate()
            ),
            Patient::EMERGENCY_CONTACT => fake()->name(),
            Patient::EMERGENCY_PHONE => fake()->unique()->numerify('##########'),
            Patient::EMERGENCY_RELATION => fake()->randomElement(EmergencyRelation::cases())->value,
            Patient::ADMISSION_DATE => function (array $attributes) {
                $user = User::findOrFail($attributes[Patient::PATIENT_ID]);

                $max_diff = min(
                    Patient::MAX_SEEDED_ADMISSION_YEARS,
                    max(
                        $user->{User::DOB}->age - Patient::MIN_ADMISSION_AGE,
                        0
                    )
                );

                return fake()->dateTimeBetween("-{$max_diff} years", now());
            },
            Patient::GROUP_ID => function (array $attributes) {
                $user = User::findOrFail($attributes[Patient::PATIENT_ID]);

                if (!$user->isApproved()) {
                    return null;
                }

                return Care_Group::withCount('patients')
                    ->orderBy('patients_count')
                    ->orderBy(Care_Group::GROUP_ID)
                    ->firstOrFail()
                    ->getKey();
            },
        ];
    }
}
