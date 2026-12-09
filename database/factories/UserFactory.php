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
        $firstName = fake()->firstName();
        $lastName = fake()->lastName();

        $baseEmail = strtolower(substr($firstName, 0, 1) . $lastName);
        $baseEmail = preg_replace('/[^a-z0-9]/', '', $baseEmail);
        static $emailCounts = [];
        $count = $emailCounts[$baseEmail] ?? 0;
        $emailCounts[$baseEmail] = $count + 1;
        $email = $baseEmail . ($count ?: '') . '@oldpeople.com';
        
        return [
            User::ROLE_ID => fn () => Role::where(
                Role::ROLE_NAME,
                fake()->randomElement(UserRole::cases())->value
            )->firstOrFail()->getKey(),
            User::FIRST_NAME => $firstName,
            User::LAST_NAME => $lastName,
            User::EMAIL => $email,
            User::PHONE_NUMBER => fake()->unique()->numerify('##########'),
            User::PASSWORD => fake()->password(6, 12),
            User::DOB => fake()->date(),
            User::IS_APPROVED => fake()->randomElement([
                true,
                false,
                null,
            ]),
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

    public function withApprovalStatus(?bool $status): static
    {
        return $this->state([
            User::IS_APPROVED => $status,
        ]);
    }
}
