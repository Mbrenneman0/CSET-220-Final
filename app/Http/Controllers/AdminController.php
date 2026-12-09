<?php

namespace App\Http\Controllers;

use App\Models\User;
use Inertia\Inertia;

class AdminController extends Controller
{
    public function Dashboard()
    {
        return Inertia::render('admin/Dashboard');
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
