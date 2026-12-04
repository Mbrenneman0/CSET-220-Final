<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class DoctorController extends Controller
{
    public function Dashboard()
    {
        return redirect()->route('doctor.dashboard');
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
