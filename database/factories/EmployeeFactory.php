<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Employee;
use App\Models\User;
use App\Models\Role;
use App\Enums\UserRole;
use InvalidArgumentException;

class EmployeeFactory extends Factory
{
    public function definition(): array
    {
        return [
            Employee::SALARY => fake()->numberBetween(30000, 200000),
        ];
    }

    public function withRole(UserRole $role): static
    {
        if (!in_array($role, [
            UserRole::ADMIN,
            UserRole::SUPERVISOR,
            UserRole::DOCTOR,
            UserRole::CAREGIVER,
        ], true)) {
            throw new InvalidArgumentException('Invalid employee role.');
        }

        $roleId = Role::where(
            Role::ROLE_NAME,
            $role->value
        )->firstOrFail()->getKey();

        return $this->state([
            Employee::EMPLOYEE_ID => User::factory()->state([
                User::ROLE_ID => $roleId,
                User::IS_APPROVED => true,
            ]),
        ]);
    }
}