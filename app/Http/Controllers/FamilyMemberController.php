<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class FamilyMemberController extends Controller
{
    public function Dashboard()
    {
        return Inertia::render('family/Dashboard');
    }
}
