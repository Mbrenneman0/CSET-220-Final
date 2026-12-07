<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class PatientController extends Controller
{
    public function Dashboard()
    {
        return redirect()->route('patient.dashboard');
    }
}
