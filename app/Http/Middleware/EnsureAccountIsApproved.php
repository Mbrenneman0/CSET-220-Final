<?php

namespace App\Http\Middleware;


use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Inertia\Inertia;

class EnsureAccountIsApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Pending account
        if ($user->isPending()) {

            auth()->guard('web')->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            Inertia::flash('toast', [
                'type' => 'error',
                'message' => 'Your account is awaiting approval.',
            ]);

            return to_route('auth.pending-approval');
        }

        // Rejected account
        if ($user->isRejected()) {

            auth()->guard('web')->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            Inertia::flash('toast', [
                'type' => 'error',
                'message' => 'Your account registration was rejected.',
            ]);

            return to_route('auth.account-rejected');
        }

        // Approved account
        return $next($request);
    }
}
