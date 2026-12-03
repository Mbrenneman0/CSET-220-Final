<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {

        // get currently logged in user
        $user = $request->user();

        // check user has an allowed role
        if (! $user->role || ! in_array($user->role->role_name, $roles)) {

            $requiredRole = implode(' or ', $roles);

            Inertia::flash('toast', [
                'type' => 'error',
                'message' => "You must be a $requiredRole to access this page.",
            ]);

            // redirect to dashboard
            return redirect()->route('dashboard')->with(
                'error',
                'You do not have permission to access this page.'
            );
        }

        // user has permission, continue to the page
        return $next($request);
    }
}
