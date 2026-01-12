<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class RoleBasedExceptionHandler
{
    /**
     * Handle unauthorized access attempts
     */
    public function handleUnauthorizedAccess(Request $request, Exception $exception): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Accès non autorisé. Veuillez vérifier vos permissions.',
                'error' => 'unauthorized_access',
                'user_role' => Auth::check() ? Auth::user()->roles->pluck('name')->first() : null
            ], Response::HTTP_FORBIDDEN);
        }

        // For web requests, redirect to appropriate dashboard
        if (Auth::check()) {
            $user = Auth::user();
            $userRole = $user->roles->pluck('name')->first();
            
            // Log the unauthorized access attempt
            \Log::warning('Unauthorized access attempt', [
                'user_id' => $user->id,
                'user_role' => $userRole,
                'route' => $request->path(),
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);

            // Redirect to user's appropriate dashboard
            return $this->redirectToUserDashboard($userRole);
        }

        // If not authenticated, redirect to login
        return Redirect::route('login')->with('error', 'Veuillez vous connecter pour accéder à cette ressource.');
    }

    /**
     * Redirect user to their appropriate dashboard
     */
    protected function redirectToUserDashboard(string $role): RedirectResponse
    {
        switch ($role) {
            case 'Administrateur':
            case 'Directeur':
            case 'Secretaire':
                return Redirect::route('dashboard')->with('error', 'Accès refusé à cette ressource.');
            
            case 'Professeur':
                return Redirect::route('dashboard')->with('error', 'Accès refusé à cette ressource.');
            
            case 'Eleve':
                return Redirect::route('dashboard')->with('error', 'Accès refusé à cette ressource.');
            
            case 'Parent':
                return Redirect::route('dashboard')->with('error', 'Accès refusé à cette ressource.');
            
            default:
                return Redirect::route('login')->with('error', 'Role non reconnu. Veuillez contacter l\'administrateur.');
        }
    }

    /**
     * Handle resource not found for user's role
     */
    public function handleResourceNotFound(Request $request, string $resourceType): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Ressource {$resourceType} non trouvée ou non accessible avec vos permissions.",
                'error' => 'resource_not_found',
                'resource_type' => $resourceType
            ], Response::HTTP_NOT_FOUND);
        }

        if (Auth::check()) {
            return Redirect::back()->with('error', "Ressource {$resourceType} non trouvée ou non accessible.");
        }

        return Redirect::route('login')->with('error', 'Veuillez vous connecter pour accéder à cette ressource.');
    }

    /**
     * Handle permission denied errors
     */
    public function handlePermissionDenied(Request $request, string $permission): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Permission '{$permission}' requise pour accéder à cette ressource.",
                'error' => 'permission_denied',
                'required_permission' => $permission
            ], Response::HTTP_FORBIDDEN);
        }

        if (Auth::check()) {
            $user = Auth::user();
            \Log::warning('Permission denied', [
                'user_id' => $user->id,
                'user_role' => $user->roles->pluck('name')->first(),
                'required_permission' => $permission,
                'route' => $request->path()
            ]);

            return Redirect::back()->with('error', "Permission '{$permission}' requise pour accéder à cette ressource.");
        }

        return Redirect::route('login')->with('error', 'Veuillez vous connecter pour accéder à cette ressource.');
    }
}