<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class SupervisorController extends Controller
{
    public function Dashboard()
    {
        return redirect()->route('supervisor.dashboard');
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
