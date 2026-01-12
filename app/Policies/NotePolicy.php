<?php

namespace App\Policies;

use App\Models\Note;
use App\Models\User;
use App\Models\Professeur;
use Illuminate\Auth\Access\HandlesAuthorization;

class NotePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any notes.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view-notes');
    }

    /**
     * Determine whether the user can view the note.
     */
    public function view(User $user, Note $note): bool
    {
        // Students can only view their own notes
        if ($user->hasRole('Eleve')) {
            return $note->eleve_id === $user->eleve->id;
        }

        // Teachers can view notes for their own evaluations
        if ($user->hasRole('Professeur')) {
            $professeur = Professeur::where('user_id', $user->id)->first();
            return $note->evaluation->professeur_id === $professeur->id;
        }

        // Admin, directeur, secretaire can view all notes
        return $user->hasPermissionTo('view-notes');
    }

    /**
     * Determine whether the user can create notes.
     */
    public function create(User $user): bool
    {
        // Teachers can create notes for their own evaluations
        if ($user->hasRole('Professeur')) {
            return $user->hasPermissionTo('create-notes');
        }

        return $user->hasPermissionTo('create-notes');
    }

    /**
     * Determine whether the user can update the note.
     */
    public function update(User $user, Note $note): bool
    {
        // Teachers can only update notes for their own evaluations
        if ($user->hasRole('Professeur')) {
            $professeur = Professeur::where('user_id', $user->id)->first();
            return $note->evaluation->professeur_id === $professeur->id;
        }

        // Admin, directeur, secretaire can update all notes
        return $user->hasPermissionTo('edit-notes');
    }

    /**
     * Determine whether the user can delete the note.
     */
    public function delete(User $user, Note $note): bool
    {
        // Teachers can only delete notes for their own evaluations
        if ($user->hasRole('Professeur')) {
            $professeur = Professeur::where('user_id', $user->id)->first();
            return $note->evaluation->professeur_id === $professeur->id;
        }

        // Admin, directeur, secretaire can delete all notes
        return $user->hasPermissionTo('delete-notes');
    }

    /**
     * Determine whether the user can create notes for a specific evaluation.
     */
    public function createForEvaluation(User $user, $evaluationId): bool
    {
        // Teachers can only create notes for their own evaluations
        if ($user->hasRole('Professeur')) {
            $professeur = Professeur::where('user_id', $user->id)->first();
            $evaluation = \App\Models\Evaluation::find($evaluationId);
            return $evaluation && $evaluation->professeur_id === $professeur->id;
        }

        return $user->hasPermissionTo('create-notes');
    }
}