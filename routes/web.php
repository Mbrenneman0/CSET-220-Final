<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use App\Enums\UserRole;

// homepage
Route::inertia('/', 'Welcome')->name('home');


// auth
Route::prefix('auth')->name('auth.')->group(function () {
    Route::inertia('/login', 'auth/Login')->name('login');
    Route::inertia('/register', 'auth/Register')->name('register');
    Route::inertia('/employee-register', 'auth/employee-register')->name('employee-register');
});




// authenticated routes
Route::middleware(['auth', 'verified'])->group(function () {
    // dashboard
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard', [
            'role' => Auth::user()->role->value
        ]);
    })
        ->name('dashboard')
        ->middleware('role:' .
            UserRole::ADMIN->value . ',' .
            UserRole::CAREGIVER->value . ',' .
            UserRole::DOCTOR->value . ',' .
            UserRole::FAMILY_MEMBER->value . ',' .
            UserRole::PATIENT->value . ',' .
            UserRole::SUPERVISOR->value);


    // admin
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:' . UserRole::ADMIN->value)
        ->group(function () {
            Route::inertia('/doctor-appointments', 'admin/doctor-appointments')->name('doctor-appointments');
            Route::inertia('/employee-salary', 'admin/employee-salary')->name('employee-salary');
            Route::inertia('/employees', 'admin/employees')->name('employees');
            Route::inertia('/new-roster', 'admin/new-roster')->name('new-roster');
            Route::inertia('/patient-info', 'admin/patient-info')->name('patient-info');
            Route::inertia('/patients', 'admin/patients')->name('patients');
            Route::inertia('/payments', 'admin/payments')->name('payments');
            Route::inertia('/registration-approval', 'admin/registration-approval')->name('registration-approval');
            Route::inertia('/reports', 'admin/reports')->name('reports');
            Route::inertia('/roles', 'admin/roles')->name('roles');
            Route::inertia('roster', 'shared/roster')->name('roster');
        });


    // doctor
    Route::prefix('doctor')
        ->name('doctor.')
        ->middleware('role:' . UserRole::DOCTOR->value)
        ->group(function () {
            Route::inertia('/appointments', 'doctor/appointments')->name('appointments');
            Route::inertia('/new-prescription', 'doctor/new-prescription')->name('new-prescription');
            Route::inertia('/patient-prescriptions', 'doctor/patient-prescriptions')->name('patient-prescriptions');
            Route::inertia('roster', 'shared/roster')->name('roster');
        });

    // supervisor
    Route::prefix('supervisor')
        ->name('supervisor.')
        ->middleware('role:' . UserRole::SUPERVISOR->value)
        ->group(function () {
            Route::inertia('/employees', 'supervisor/employees')->name('employees');
            Route::inertia('/patients', 'supervisor/patients')->name('patients');
            Route::inertia('/registration-approval', 'supervisor/registration-approval')->name('registration-approval');
            Route::inertia('/reports', 'supervisor/reports')->name('reports');
            Route::inertia('/roster', 'shared/roster')->name('roster');
        });

    // shared pages
    Route::prefix('shared')
        ->name('shared.')
        ->middleware('role:' .
            UserRole::ADMIN->value . ',' .
            UserRole::CAREGIVER->value . ',' .
            UserRole::DOCTOR->value . ',' .
            UserRole::PATIENT->value . ',' .
            UserRole::SUPERVISOR->value)
        ->group(function () {
            Route::inertia('/patient-details', 'shared/patient-details')->name('patient-details');
            Route::inertia('/appointment-details', 'shared/appointment-details')->name('appointment-details');
        });
});

// settings
require __DIR__ . '/settings.php';
