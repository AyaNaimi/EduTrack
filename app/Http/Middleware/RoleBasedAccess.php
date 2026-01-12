<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleBasedAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }
            return redirect()->route('login');
        }

        $user = Auth::user();

        // If no roles are specified, allow access
        if (empty($roles)) {
            return $next($request);
        }

        // Check if user has any of the specified roles
        foreach ($roles as $role) {
            if ($user->hasRole($role)) {
                return $next($request);
            }
        }

        // User doesn't have required role
        if ($request->expectsJson()) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }
         
        // Redirect to appropriate dashboard based on user role
        return $this->redirectToDashboard($user);
    }

    /**
     * Redirect user to their appropriate dashboard
     */
    protected function redirectToDashboard($user)
    {
        if ($user->hasRole('Administrateur')) {
            return redirect()->route('dashboard');
        } elseif ($user->hasRole('Directeur')) {
            return redirect()->route('dashboard');
        } elseif ($user->hasRole('Secretaire')) {
            return redirect()->route('dashboard');
        } elseif ($user->hasRole('Professeur')) {
            return redirect()->route('dashboard');
        } elseif ($user->hasRole('Eleve')) {
            return redirect()->route('dashboard');
        } elseif ($user->hasRole('Parent')) {
            return redirect()->route('dashboard');
        }

        // Fallback to login if role is not recognized
        return redirect()->route('login')->with('error', 'Role non reconnu. Veuillez contacter l\'administrateur.');
    }
}