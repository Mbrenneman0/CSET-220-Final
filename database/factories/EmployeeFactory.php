<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Employee;
use App\Models\User;
use App\Enums\UserRole;
use InvalidArgumentException;

class EmployeeFactory extends Factory
{
    public function definition(): array
    {
        return [
            Employee::EMPLOYEE_ID => $this->userFactory(
                UserRole::CAREGIVER
            ),
            Employee::SALARY => fake()->numberBetween(30000, 200000),
        ];
    }

    public function withRole(UserRole $role): static
    {
        return $this->state([
            Employee::EMPLOYEE_ID => $this->userFactory($role),
        ]);
    }

    private function userFactory(UserRole $role): UserFactory
    {
        [$minAge, $maxAge] = match ($role) {
            UserRole::ADMIN => [25, 60],
            UserRole::SUPERVISOR => [30, 60],
            UserRole::DOCTOR => [27, 60],
            UserRole::CAREGIVER => [20, 65],
            default => throw new InvalidArgumentException(
                'Invalid employee role.'
            ),
        };

        return User::factory()
            ->withRole($role)
            ->withAgeRange($minAge, $maxAge)
            ->state([
                User::IS_APPROVED => true,
            ]);
    }
}