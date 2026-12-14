<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Enums\UserRole;

class DashboardController extends Controller
{
    public function index()
    {
        $role = Auth::user()->role->role_name;

        return match ($role) {
            UserRole::ADMIN->value => app(AdminController::class)->Dashboard(request()),
            UserRole::PATIENT->value => app(PatientController::class)->Dashboard(request()),
            UserRole::DOCTOR->value => app(DoctorController::class)->Dashboard(),
            UserRole::CAREGIVER->value => app(CaregiverController::class)->Dashboard(),
            UserRole::FAMILY_MEMBER->value => app(FamilyMemberController::class)->Dashboard(request()),
            UserRole::SUPERVISOR->value => app(SupervisorController::class)->Dashboard(request()),
            default => abort(403, 'Unauthorized action.'),
        };
    }
}
