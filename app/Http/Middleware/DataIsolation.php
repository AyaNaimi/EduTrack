<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class DataIsolation
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();

        try {
            // Store user context in session for data filtering
            session([
                'user_role' => $user->roles->pluck('name')->first(),
                'user_id' => $user->id,
                'user_data_context' => $this->getUserDataContext($user)
            ]);
        } catch (\Exception $e) {
            // If there's an issue with role access, continue without data isolation
            // This prevents blocking the request if there are database issues
            \Log::warning('Data isolation middleware failed: ' . $e->getMessage());
        }

        return $next($request);
    }

    /**
     * Get user data context for filtering
     */
    protected function getUserDataContext($user)
    {
        $context = [
            'user_id' => $user->id,
            'role' => $user->roles->pluck('name')->first(),
        ];

        if ($user->hasRole('Professeur')) {
            $professeur = $user->professeur;
            if ($professeur) {
                $context['professeur_id'] = $professeur->id;
                $context['matieres_ids'] = $professeur->matieres->pluck('id')->toArray();
                $context['classes_ids'] = $professeur->classes->pluck('id')->toArray();
            }
        } elseif ($user->hasRole('Eleve')) {
            $eleve = $user->eleve;
            if ($eleve) {
                $context['eleve_id'] = $eleve->id;
                $context['classe_id'] = $eleve->classe_id;
                $context['annee_scolaire_id'] = $eleve->annee_scolaire_id;
            }
        } elseif ($user->hasRole('Parent')) {
            $parent = $user->parent;
            if ($parent) {
                $context['parent_id'] = $parent->id;
                $context['enfants_ids'] = $parent->eleves->pluck('id')->toArray();
            }
        }

        return $context;
    }
}