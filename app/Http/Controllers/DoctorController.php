<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use App\Models\Appointment;
use App\Models\User;

class DoctorController extends Controller
{
    public function Dashboard()
    {
        $appointments = Appointment::where(Appointment::DOCTOR_ID, Auth::id())
            ->with('patient.user')
            ->orderBy(Appointment::TIME_DATE)
            ->get();
        return Inertia::render('doctor/Dashboard', ['appointments' => $appointments]);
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
