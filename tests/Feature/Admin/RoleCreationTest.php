<?php

use App\Enums\UserRole;
use App\Models\Role;
use App\Models\User;

test('admins can create roles with a level', function () {
    $adminRole = Role::create([
        Role::ROLE_NAME => UserRole::ADMIN->value,
        Role::ROLE_LEVEL => 100,
    ]);
    $admin = User::factory()->create([
        User::ROLE_ID => $adminRole->getKey(),
        User::IS_APPROVED => true,
    ]);

    $response = $this->actingAs($admin)->post(route('admin.roles.create'), [
        Role::ROLE_NAME => 'nurse',
        Role::ROLE_LEVEL => 45,
    ]);

    $response->assertRedirect(route('admin.roles'));
    $this->assertDatabaseHas('roles', [
        Role::ROLE_NAME => 'nurse',
        Role::ROLE_LEVEL => 45,
    ]);
});

test('role creation requires a name and a level', function () {
    $adminRole = Role::create([
        Role::ROLE_NAME => UserRole::ADMIN->value,
        Role::ROLE_LEVEL => 100,
    ]);
    $admin = User::factory()->create([
        User::ROLE_ID => $adminRole->getKey(),
        User::IS_APPROVED => true,
    ]);

    $response = $this->from(route('admin.roles'))
        ->actingAs($admin)
        ->post(route('admin.roles.create'));

    $response->assertRedirect(route('admin.roles'))
        ->assertSessionHasErrors(['role_name', 'role_level']);
    $this->assertDatabaseCount('roles', 1);
});

test('role creation rejects invalid levels', function ($roleLevel) {
    $adminRole = Role::create([
        Role::ROLE_NAME => UserRole::ADMIN->value,
        Role::ROLE_LEVEL => 100,
    ]);
    $admin = User::factory()->create([
        User::ROLE_ID => $adminRole->getKey(),
        User::IS_APPROVED => true,
    ]);

    $response = $this->from(route('admin.roles'))
        ->actingAs($admin)
        ->post(route('admin.roles.create'), [
            Role::ROLE_NAME => 'nurse',
            Role::ROLE_LEVEL => $roleLevel,
        ]);

    $response->assertRedirect(route('admin.roles'))
        ->assertSessionHasErrors(Role::ROLE_LEVEL);
    $this->assertDatabaseMissing('roles', [
        Role::ROLE_NAME => 'nurse',
    ]);
})->with([
    'non-numeric' => 'manager',
    'negative' => -1,
    'above column range' => 65536,
]);

test('non-admin users cannot create roles', function () {
    $patientRole = Role::create([
        Role::ROLE_NAME => UserRole::PATIENT->value,
        Role::ROLE_LEVEL => 30,
    ]);
    $patient = User::factory()->create([
        User::ROLE_ID => $patientRole->getKey(),
        User::IS_APPROVED => true,
    ]);

    $response = $this->actingAs($patient)->post(route('admin.roles.create'), [
        Role::ROLE_NAME => 'nurse',
        Role::ROLE_LEVEL => 45,
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertDatabaseMissing('roles', [
        Role::ROLE_NAME => 'nurse',
    ]);
});
