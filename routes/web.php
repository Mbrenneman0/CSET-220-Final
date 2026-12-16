<?php

use App\Enums\UserRole;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CaregiverController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SupervisorController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\FamilyMemberController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// homepage
Route::inertia('/', 'Welcome')->name('home');

// auth
Route::prefix('auth')->name('auth.')->group(function () {
    Route::get('/login', [UserController::class, 'Login'])->name('login');
    Route::get('/register', [UserController::class, 'Register'])->name('register');
    Route::inertia('/employee-register', 'auth/Employee-Register')->name('employee-register');
    Route::inertia('/pending-approval', 'auth/Pending-Approval')->name('pending-approval');
    Route::inertia('/account-rejected', 'auth/Account-Rejected')->name('account-rejected');
    Route::get('/family-code', [UserController::class, 'GenerateFamilyCode'])->name('family-code');
});

// authenticated routes
Route::middleware(['auth', 'approved', 'verified'])->group(function () {
    // dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/roster', [SupervisorController::class, 'CreateRoster'])
        ->middleware('role:' . UserRole::ADMIN->value . ',' . UserRole::SUPERVISOR->value)
        ->name('roster.create');

    //create appointments
    Route::middleware('role:' . UserRole::ADMIN->value . ',' . UserRole::SUPERVISOR->value)
        ->group(function () {
            Route::get('/appointments/create', [SupervisorController::class, 'NewAppointment'])
                ->name('appointments.create');
            Route::post('/appointments', [SupervisorController::class, 'CreateAppointment'])
                ->name('appointments.store');
        });

    // admin
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:' . UserRole::ADMIN->value)
        ->group(function () {
            Route::inertia('/doctor-appointments', 'admin/Doctor-Appointments')->name('doctor-appointments');
            Route::inertia('/employee-salary', 'admin/Employee-Salary')->name('employee-salary');
            Route::get('/employees', [SupervisorController::class, 'ViewEmployees'])->name('employees');
            Route::get('/new-roster', fn() => to_route('admin.roster', ['create' => 1]))
                ->name('new-roster');
            Route::inertia('/patient-info', 'admin/Patient-Info')->name('patient-info');
            Route::get('/patients', [EmployeeController::class, 'ViewPatientInformation'])
                ->name('patients');
            Route::get('/payments', [AdminController::class, 'ViewPayments'])->name('payments');
            Route::post('/payments', [AdminController::class, 'MakePayment'])->name('payments.create');
            Route::get('/registration-approval', [SupervisorController::class, 'RegistrationApprovals'])
                ->name('registration-approval');
            Route::get('/reports', [SupervisorController::class, 'ViewAdminReport'])->name('reports');
            Route::get('/roles', [AdminController::class, 'ViewUserRoles'])->name('roles');
            Route::post('/create-role', [AdminController::class, 'CreateUserRole'])->name('roles.create');
            Route::get('/roster', [UserController::class, 'ViewSchedule'])->name('roster');

            Route::post('/accounts/{user}/approve', [SupervisorController::class, 'ApproveAccount'])
                ->name('accounts.approve');

            Route::post('/accounts/{user}/reject', [SupervisorController::class, 'RejectAccount'])
                ->name('accounts.reject');
            Route::patch('/employees/{employee}/salary', [EmployeeController::class, 'UpdateSalary'])->name('employees.salary.update');
        });

    // doctor
    Route::prefix('doctor')
        ->name('doctor.')
        ->middleware('role:' . UserRole::DOCTOR->value)
        ->group(function () {
            Route::get('/roster', [UserController::class, 'ViewSchedule'])
                ->name('roster');
            Route::get('/appointments/{appointment}', [DoctorController::class, 'ViewAppointments'])
                ->name('appointments.show');
            Route::post('/appointments/{appointment}/prescriptions', [DoctorController::class, 'CreatePrescription'])
                ->name('appointments.prescriptions.store');
            Route::patch('/appointments/{appointment}/complete', [DoctorController::class, 'CompleteAppointment'])
                ->name('appointments.complete');
            Route::get('/patients', [EmployeeController::class, 'ViewPatientInformation'])
                ->name('patients');
        });

    // supervisor
    Route::prefix('supervisor')
        ->name('supervisor.')
        ->middleware('role:' . UserRole::SUPERVISOR->value)
        ->group(function () {
            Route::get('/employees', [SupervisorController::class, 'ViewEmployees'])->name('employees');
            Route::get('/patients', [EmployeeController::class, 'ViewPatientInformation'])
                ->name('patients');
            Route::get('/registration-approval', [SupervisorController::class, 'RegistrationApprovals'])
                ->name('registration-approval');
            Route::get('/reports', [SupervisorController::class, 'ViewAdminReport'])->name('reports');
            Route::get('/roster', [UserController::class, 'ViewSchedule'])->name('roster');
            Route::post('/accounts/{user}/approve', [SupervisorController::class, 'ApproveAccount'])
                ->name('accounts.approve');

            Route::post('/accounts/{user}/reject', [SupervisorController::class, 'RejectAccount'])
                ->name('accounts.reject');
        });

    // caregiver
    Route::prefix('caregiver')
        ->name('cargiver.')
        ->middleware('role:' . UserRole::CAREGIVER->value)
        ->group(function () {
            Route::post('/patients/{patient}/activities', [CaregiverController::class, 'MarkActivity'])
                ->name('patients.activities.mark');
            Route::get('/roster', [UserController::class, 'ViewSchedule'])->name('roster');
            Route::get('/patients', [EmployeeController::class, 'ViewPatientInformation'])
                ->name('patients');
        });

    // patient
    Route::prefix('patient')
        ->name('patient.')
        ->middleware('role:' . UserRole::PATIENT->value)
        ->group(function () {
            Route::get('/roster', [UserController::class, 'ViewSchedule'])->name('roster');
        });

    // family
    Route::prefix('family')
        ->name('family.')
        ->middleware('role:' . UserRole::FAMILY_MEMBER->value)
        ->group(function () {
            Route::get('/roster', [UserController::class, 'ViewSchedule'])->name('roster');
            Route::post('/patient-lookup', [FamilyMemberController::class, 'LookupPatient'])->name('patient-lookup');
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
            Route::inertia('/patient-details', 'shared/Patient-Details')->name('patient-details');
            Route::inertia('/appointment-details', 'shared/Appointment-Details')->name('appointment-details');
        });
});

// settings
require __DIR__ . '/settings.php';
