<?php

use App\Enums\UserRole;
use App\Models\Role;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('admins see accounts awaiting approval', function () {
    $adminRole = Role::create(['role_name' => UserRole::ADMIN->value]);
    $patientRole = Role::create(['role_name' => UserRole::PATIENT->value]);
    $admin = User::factory()->create([
        'role_id' => $adminRole->getKey(),
        'is_approved' => true,
    ]);

    User::factory()->create([
        'role_id' => $patientRole->getKey(),
        'first_name' => 'Pending',
        'last_name' => 'Applicant',
        'email' => 'pending@example.com',
        'is_approved' => null,
    ]);

    User::factory()->create([
        'role_id' => $patientRole->getKey(),
        'email' => 'approved@example.com',
        'is_approved' => true,
    ]);

    $response = $this->actingAs($admin)->get(route('admin.registration-approval'));

    $response->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('admin/Registration-Approval')
        ->has('applicants', 1)
        ->where('applicants.0.name', 'Pending Applicant')
        ->where('applicants.0.role', UserRole::PATIENT->value)
        ->where('applicants.0.email', 'pending@example.com')
        ->where('applicants.0.status', 'Pending'));
});
