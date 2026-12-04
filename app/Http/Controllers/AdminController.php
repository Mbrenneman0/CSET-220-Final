<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class AdminController extends Controller
{
    public function Dashboard()
    {
        return Inertia::render('admin/dashboard');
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

    public function ApproveAccounts()
    {
        //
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
