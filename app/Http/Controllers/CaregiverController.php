<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class CaregiverController extends Controller
{
    public function Dashboard()
    {
        return redirect()->route('caregiver.dashboard');
    }

    public function MarkActivity()
    {
        //
    }
}
