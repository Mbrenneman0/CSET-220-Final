<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Enums\UserRole;
use App\Models\Role;

class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            User::ROLE_ID => fn () => Role::where(
                Role::ROLE_NAME,
                fake()->randomElement(UserRole::cases())->value
            )->firstOrFail()->getKey(),
            User::FIRST_NAME => fake()->firstName(),
            User::LAST_NAME => fake()->lastName(),
            User::EMAIL => fake()->unique()->email(),
            User::PHONE_NUMBER => fake()->unique()->numerify('##########'),
            User::PASSWORD => fake()->password(6, 12),
            User::DOB => fake()->date(),
            User::IS_APPROVED => fake()->boolean(),
        ];
    }

    public function withRole(UserRole $role): static
    {
        return $this->state([
            User::ROLE_ID => Role::where(
                Role::ROLE_NAME,
                $role->value
            )->firstOrFail()->getKey(),
        ]);
    }

    public function withAgeRange(int $min, int $max): static
    {
        return $this->state([
            User::DOB => fn () => fake()->dateTimeBetween(
                "-{$max} years",
                "-{$min} years"
            ),
        ]);
    }
}
