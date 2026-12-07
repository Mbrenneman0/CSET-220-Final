<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class DoctorController extends Controller
{
    public function Dashboard()
    {
        return Inertia::render('doctor/Dashboard');
    }

    public function ViewAppointments()
    {
        //
    }

    public function CompleteAppointment()
    {
        //
    }
}
