<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class CaregiverController extends Controller
{
    public function Dashboard()
    {
        return Inertia::render('caregiver/Dashboard');
    }

    public function MarkActivity()
    {
        //
    }
}
