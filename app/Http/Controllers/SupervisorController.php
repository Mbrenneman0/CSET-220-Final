<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class SupervisorController extends Controller
{
    public function Dashboard()
    {
        return Inertia::render('supervisor/Dashboard');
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
}
