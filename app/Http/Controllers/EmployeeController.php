<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\RedirectResponse;

use Illuminate\Http\Request;
use App\Models\Patient;
use Inertia\Inertia;
use Inertia\Response;

class EmployeeController extends Controller
{
    public function ViewRoster()
    {
        //
    }

    public function ViewPatientInformation(): Response
    {
        $patients = Patient::query()
            ->with('user')
            ->orderBy(Patient::PATIENT_ID)
            ->get()
            ->map(fn (Patient $patient): array => [
                'patient_id' => $patient->getKey(),
                'name' => $patient->patient_name,
                'age' => $patient->user?->DOB?->age,
                'email' => $patient->user?->email,
                'phone' => $patient->user?->phone_number,
                'dob' => $patient->user?->DOB?->format('Y-m-d'),
                'emergency_contact' => $patient->emergency_contact,
                'emergency_phone' => $patient->emergency_phone,
                'admission_date' => $patient->admission_date?->format('Y-m-d'),
            ]);

        return Inertia::render('shared/Patients', ['patients' => $patients]);
    }

    public function UpdateSalary(Request $request, Employee $employee): RedirectResponse
    {
        $validated = $request->validate([
            'salary' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:99999999.99'],
        ]);

        $employee->update(['salary' => $validated['salary']]);

        return back();
    }
}
