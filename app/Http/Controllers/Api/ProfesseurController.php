<?php

namespace App\Http\Controllers\Api;

use App\Models\Professeur;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class ProfesseurController extends BaseApiController
{
    public function index(): JsonResponse
    {
        $professeurs = User::whereHas('roles', function ($query) {
            $query->where('name', 'Professeur');
        })->with(['professeur.matieres', 'professeur.classes'])->get();
        
        return $this->sendResponse($professeurs, 'Professeurs récupérés avec succès.');
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'telephone' => 'nullable|string|max:20',
            'specialite_id' => 'nullable|exists:specialites,id',
            'matieres' => 'nullable|array',
            'matieres.*' => 'exists:matieres,id',
        ]);

        $user = User::create([
            'name' => $validated['nom'] . ' ' . $validated['prenom'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $user->assignRole('Professeur');

        $professeur = Professeur::create([
            'user_id' => $user->id,
            'nom' => $validated['nom'],
            'prenom' => $validated['prenom'],
            'telephone' => $validated['telephone'] ?? null,
            'specialite_id' => $validated['specialite_id'] ?? null,
        ]);

        if (isset($validated['matieres'])) {
            $professeur->matieres()->sync($validated['matieres']);
        }

        return $this->sendResponse($user->load('professeur'), 'Professeur créé avec succès.', 201);
    }

    public function show(int $id): JsonResponse
    {
        $user = User::whereHas('roles', function ($query) {
            $query->where('name', 'Professeur');
        })->with(['professeur.matieres', 'professeur.classes', 'professeur.emploiDuTemps'])->findOrFail($id);
        
        return $this->sendResponse($user, 'Professeur récupéré avec succès.');
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $user = User::whereHas('roles', function ($query) {
            $query->where('name', 'Professeur');
        })->findOrFail($id);

        $validated = $request->validate([
            'nom' => 'sometimes|string|max:255',
            'prenom' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8',
            'telephone' => 'nullable|string|max:20',
            'specialite_id' => 'nullable|exists:specialites,id',
            'matieres' => 'nullable|array',
            'matieres.*' => 'exists:matieres,id',
        ]);

        $user->update([
            'name' => $validated['nom'] . ' ' . $validated['prenom'],
            'email' => $validated['email'] ?? $user->email,
            'password' => isset($validated['password']) ? Hash::make($validated['password']) : $user->password,
        ]);

        if ($user->professeur) {
            $user->professeur->update([
                'nom' => $validated['nom'] ?? $user->professeur->nom,
                'prenom' => $validated['prenom'] ?? $user->professeur->prenom,
                'telephone' => $validated['telephone'] ?? $user->professeur->telephone,
                'specialite_id' => $validated['specialite_id'] ?? $user->professeur->specialite_id,
            ]);

            if (isset($validated['matieres'])) {
                $user->professeur->matieres()->sync($validated['matieres']);
            }
        }

        return $this->sendResponse($user->fresh()->load('professeur'), 'Professeur mis à jour avec succès.');
    }

    public function destroy(int $id): JsonResponse
    {
        $user = User::whereHas('roles', function ($query) {
            $query->where('name', 'Professeur');
        })->findOrFail($id);
        
        $user->professeur?->delete();
        $user->delete();
        
        return $this->sendResponse(null, 'Professeur supprimé avec succès.');
    }
}
