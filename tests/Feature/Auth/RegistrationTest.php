<?php

use App\Enums\UserRole;
use App\Models\Role;
use App\Models\User;
use Laravel\Fortify\Features;

beforeEach(function () {
    $this->skipUnlessFortifyHas(Features::registration());
});

test('registration screen can be rendered', function () {
    $response = $this->get(route('register'));

    $response->assertOk();
});

test('new users can register with a pending approval status', function () {
    $role = Role::create(['role_name' => UserRole::PATIENT->value]);

    $response = $this->post(route('register.store'), [
        'first_name' => 'Test',
        'last_name' => 'User',
        'email' => 'test@example.com',
        'phone_number' => '5551234567',
        'DOB' => '1990-01-01',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));

    // Attempt to access the dashboard
    $dashboardResponse = $this->get(route('dashboard'));

    $dashboardResponse->assertRedirect(route('auth.pending-approval'));

    $this->assertGuest();

    $this->assertDatabaseHas('users', [
        'email' => 'test@example.com',
        'role_id' => $role->getKey(),
        'is_approved' => null,
    ]);
});

test('duplicate registration emails are shown in an error toast', function () {
    $role = Role::create(['role_name' => UserRole::PATIENT->value]);

    User::factory()->create([
        'role_id' => $role->getKey(),
        'email' => 'taken@example.com',
    ]);

    $response = $this
        ->from(route('register'))
        ->post(route('register.store'), [
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'taken@example.com',
            'phone_number' => '5551234567',
            'DOB' => '1990-01-01',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

    $response
        ->assertRedirect(route('register'))
        ->assertSessionHasErrors(['email'])
        ->assertInertiaFlash('toast', [
            'type' => 'error',
            'message' => 'The email has already been taken.',
        ]);
});
