<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;
use App\Models\Appointment;
use App\Models\Prescription;
use App\Models\Medication;
use App\Models\User;

class DoctorController extends Controller
{
    public function Dashboard()
    {
        $appointments = Appointment::where(
            Appointment::DOCTOR_ID,
            Auth::id()
        )
            ->with('patient.user')
            ->orderBy(Appointment::TIME_DATE)
            ->get()
            ->map(fn (Appointment $appointment) => [
                'id' => $appointment->getRawOriginal(
                    Appointment::TIME_DATE
                ),
                ...$appointment->only([
                    'patient_name',
                    Appointment::TIME_DATE,
                    Appointment::COMPLETED,
                ]),
            ]);

        return Inertia::render('doctor/Dashboard', [
            'appointments' => $appointments,
        ]);
    }

    public function ViewAppointments(Appointment $appointment)
    {
        //
    }

    public function CreatePrescription(
        Request $request,
        Appointment $appointment
    ) {
        //
    }

    public function CompleteAppointment(Appointment $appointment)
    {
        //
    }
}
