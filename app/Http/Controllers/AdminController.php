<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class AdminController extends Controller
{
    public function Dashboard()
    {
        return Inertia::render('admin/Dashboard');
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
