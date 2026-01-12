<?php

namespace App\Policies;

use App\Models\Bulletin;
use App\Models\User;
use App\Models\Professeur;
use Illuminate\Auth\Access\HandlesAuthorization;

class BulletinPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any bulletins.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view-bulletins');
    }

    /**
     * Determine whether the user can view the bulletin.
     */
    public function view(User $user, Bulletin $bulletin): bool
    {
        // Students can only view their own bulletins
        if ($user->hasRole('Eleve')) {
            return $bulletin->eleve_id === $user->eleve->id;
        }

        // Parents can only view their children's bulletins
        if ($user->hasRole('Parent')) {
            $eleves = \App\Models\Eleve::where('parent_id', $user->parent->id)->pluck('id');
            return in_array($bulletin->eleve_id, $eleves->toArray());
        }

        // Professors, Admin, Directeur, Secretaire can view all bulletins
        return $user->hasPermissionTo('view-bulletins');
    }

    /**
     * Determine whether the user can create bulletins.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create-bulletins');
    }

    /**
     * Determine whether the user can update the bulletin.
     */
    public function update(User $user, Bulletin $bulletin): bool
    {
        // Admin, Directeur, Secretaire can update all bulletins
        if ($user->hasRole(['Administrateur', 'Directeur', 'Secretaire'])) {
            return $user->hasPermissionTo('edit-bulletins');
        }

        // Professors can update bulletins for their own classes
        if ($user->hasRole('Professeur')) {
            $professeur = Professeur::where('user_id', $user->id)->first();
            if ($professeur) {
                // Check if the bulletin's student is in a class taught by the professor
                $classeIds = $professeur->classes->pluck('id');
                return $classeIds->contains($bulletin->eleve->classe_id);
            }
        }

        return false;
    }

    /**
     * Determine whether the user can delete the bulletin.
     */
    public function delete(User $user, Bulletin $bulletin): bool
    {
        // Admin, Directeur, Secretaire can delete all bulletins
        if ($user->hasRole(['Administrateur', 'Directeur', 'Secretaire'])) {
            return $user->hasPermissionTo('delete-bulletins');
        }

        // Professors can delete bulletins for their own classes
        if ($user->hasRole('Professeur')) {
            $professeur = Professeur::where('user_id', $user->id)->first();
            if ($professeur) {
                // Check if the bulletin's student is in a class taught by the professor
                $classeIds = $professeur->classes->pluck('id');
                return $classeIds->contains($bulletin->eleve->classe_id);
            }
        }

        return false;
    }

    /**
     * Determine whether the user can generate bulletins.
     */
    public function generate(User $user): bool
    {
        // Admin, Directeur, Secretaire can generate all bulletins
        if ($user->hasRole(['Administrateur', 'Directeur', 'Secretaire'])) {
            return true;
        }

        // Professors can generate bulletins for their own classes
        if ($user->hasRole('Professeur')) {
            return true; // Professors can access the generation form
        }

        return false;
    }

    /**
     * Determine whether the user can export bulletins.
     */
    public function export(User $user): bool
    {
        // Admin, Directeur, Secretaire, and Professeur can export bulletins
        return $user->hasPermissionTo('view-bulletins');
    }
}