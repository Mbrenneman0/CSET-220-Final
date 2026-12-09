<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use App\Models\Patient;

class AdminController extends Controller
{
    public function Dashboard()
    {
        return Inertia::render('admin/Dashboard');
    }

    public function ViewPatients()
    {
        $patients = Patient::query()
        ->with('user:user_id,first_name,last_name,email,phone_number,DOB')
        ->get()
        ->map(fn (Patient $patient) => [
            'patient_id' => $patient->patient_id,
            'name' => trim(
                ($patient->user?->first_name ?? '') . ' ' .
                ($patient->user?->last_name ?? '')
            ),
            'email' => $patient->user?->email,
            'phone' => $patient->user?->phone_number,
            'dob' => $patient->user?->DOB?->format('Y-m-d'),
            'emergency_contact' => $patient->emergency_contact,
            'emergency_phone' => $patient->emergency_phone,
            'admission_date' => $patient->admission_date
                ? \Illuminate\Support\Carbon::parse($patient->admission_date)->format('Y-m-d')
                : null,
        ]);

    return Inertia::render('admin/Patients', [
        'patients' => $patients,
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
