<?php

namespace App\Http\Responses;

use Inertia\Inertia;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Login successful!',
        ]);

        return to_route('dashboard');
    }
}
