<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Enums\UserRole;
use App\Enums\EmergencyRelation;
use App\Models\Patient;
use App\Models\User;

class PatientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            Patient::PATIENT_ID => User::factory()->withRole(UserRole::PATIENT),
            Patient::FAMILY_CODE => $this->faker->unique()->randomNumber(),
            Patient::EMERGENCY_CONTACT => $this->faker->word(),
            Patient::EMERGENCY_PHONE => fake()->unique()->numerify('##########'),
            Patient::EMERGENCY_RELATION => fake()->randomElement(EmergencyRelation::cases())->value,
            Patient::ADMISSION_DATE => function (array $attributes) {
                $user = User::findOrFail($attributes[Patient::PATIENT_ID]);

                $max_diff = max($user->dob->age - Patient::MIN_ADMISSION_AGE, 0);

                return fake()->dateTimeBetween("-{$max_diff} years", now());
            },
        ];
    }
}
