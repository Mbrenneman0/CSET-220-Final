<?php

namespace App\Http\Responses;

use Inertia\Inertia;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        if ($request->user()->isPending()) {

            auth()->guard('web')->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            Inertia::flash('toast', [
                'type' => 'error',
                'message' => 'Your account is awaiting approval.',
            ]);

            return to_route('auth.pending-approval');
        } elseif ($request->user()->isRejected()) {

            auth()->guard('web')->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            Inertia::flash('toast', [
                'type' => 'error',
                'message' => 'Your account has been rejected.',
            ]);

            return to_route('auth.account-rejected');
        }

        // Approved users continue to the dashboard
        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Login successful!',
        ]);

        return to_route('dashboard');
    }
}
