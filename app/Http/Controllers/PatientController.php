<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class PatientController extends Controller
{
    public function Dashboard()
    {
        return Inertia::render('patient/Dashboard');
    }
}
