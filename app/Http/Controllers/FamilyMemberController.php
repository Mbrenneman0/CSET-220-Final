<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class FamilyMemberController extends Controller
{
    public function Dashboard()
    {
        return redirect()->route('family-member.dashboard');
    }
}
