<?php

namespace App\Policies;

use App\Models\Evaluation;
use App\Models\User;
use App\Models\Professeur;
use Illuminate\Auth\Access\HandlesAuthorization;

class EvaluationPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any evaluations.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view-evaluations');
    }

    /**
     * Determine whether the user can view the evaluation.
     */
    public function view(User $user, Evaluation $evaluation): bool
    {
        // Students can only view evaluations for their own class
        if ($user->hasRole('Eleve')) {
            return $evaluation->classe_id === $user->eleve->classe_id;
        }

        // Teachers can view their own evaluations
        if ($user->hasRole('Professeur')) {
            $professeur = Professeur::where('user_id', $user->id)->first();
            return $evaluation->professeur_id === $professeur->id;
        }

        // Admin, directeur, secretaire can view all evaluations
        return $user->hasPermissionTo('view-evaluations');
    }

    /**
     * Determine whether the user can create evaluations.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('create-evaluations');
    }

    /**
     * Determine whether the user can update the evaluation.
     */
    public function update(User $user, Evaluation $evaluation): bool
    {
        // Teachers can only update their own evaluations
        if ($user->hasRole('Professeur')) {
            $professeur = Professeur::where('user_id', $user->id)->first();
            return $evaluation->professeur_id === $professeur->id;
        }

        // Admin, directeur, secretaire can update all evaluations
        return $user->hasPermissionTo('edit-evaluations');
    }

    /**
     * Determine whether the user can delete the evaluation.
     */
    public function delete(User $user, Evaluation $evaluation): bool
    {
        // Teachers can only delete their own evaluations
        if ($user->hasRole('Professeur')) {
            $professeur = Professeur::where('user_id', $user->id)->first();
            return $evaluation->professeur_id === $professeur->id;
        }

        // Admin, directeur, secretaire can delete all evaluations
        return $user->hasPermissionTo('delete-evaluations');
    }

    /**
     * Determine whether the user can enter notes for the evaluation.
     */
    public function saisirNotes(User $user, Evaluation $evaluation): bool
    {
        // Teachers can only enter notes for their own evaluations
        if ($user->hasRole('Professeur')) {
            $professeur = Professeur::where('user_id', $user->id)->first();
            return $evaluation->professeur_id === $professeur->id;
        }

        return $user->hasPermissionTo('edit-evaluations');
    }
}