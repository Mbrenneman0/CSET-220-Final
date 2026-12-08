<?php

namespace App\Http\Controllers;

use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;

class AdminController extends Controller
{
    public function Dashboard()
    {
        return Inertia::render('admin/Dashboard');
    }

    public function RegistrationApprovals(): Response
    {
        $applicants = User::query()
            ->with('role')
            ->whereNull(User::IS_APPROVED)
            ->latest()
            ->get()
            ->map(fn (User $user): array => [
                'id' => $user->getKey(),
                'name' => "{$user->first_name} {$user->last_name}",
                'role' => $user->role->role_name,
                'email' => $user->email,
                'phone' => $user->phone_number,
                'date' => $user->created_at?->toDateString(),
                'status' => 'Pending',
            ]);

        return Inertia::render('admin/Registration-Approval', [
            'applicants' => $applicants,
        ]);
    }

    public function ViewEmployees()
    {
        //
    }

    public function CreateAppointment()
    {
        //
    }

    public function CreateRoster()
    {
        //
    }

    public function ApproveAccount(User $user)
    {
        $user->update(['is_approved' => true]);

        return back()->with('success', 'User account approved successfully.');
    }

    public function RejectAccount(User $user)
    {
        $user->update(['is_approved' => false]);

        return back()->with('success', 'User account rejected successfully.');
    }

    public function ViewAdminReport()
    {
        //
    }

    public function ViewPayments()
    {
        //
    }

    public function MakePayment()
    {
        //
    }

    public function CreateUserRole()
    {
        //
    }
}
