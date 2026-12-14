<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\RedirectResponse;

use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function ViewRoster()
    {
        //
    }

    public function ViewPatientInformation()
    {
        //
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
