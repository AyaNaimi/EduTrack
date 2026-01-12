<?php

namespace App\Http\Controllers\Api;

use App\Models\ParentModel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ParentController extends BaseApiController
{
    public function index()
    {
        $parents = ParentModel::with(['user', 'eleves.user', 'eleves.classe'])->get();
        return $this->sendResponse($parents, 'Liste des parents récupérée avec succès.');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'nullable|string|max:255',
            'sexe' => 'required|in:M,F',
            'adresse' => 'nullable|string',
            'telephone' => 'nullable|string|max:20',
            'profession' => 'nullable|string|max:255',
            'lien_parental' => 'required|in:pere,mere,tuteur,autre',
            'eleve_ids' => 'nullable|array',
            'eleve_ids.*' => 'exists:eleves,id',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Erreur de validation', $validator->errors()->toArray(), 422);
        }

        $user = User::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'date_naissance' => $request->date_naissance,
            'lieu_naissance' => $request->lieu_naissance,
            'sexe' => $request->sexe,
            'adresse' => $request->adresse,
            'telephone' => $request->telephone,
            'role' => 'parent',
        ]);

        $parent = ParentModel::create([
            'user_id' => $user->id,
            'profession' => $request->profession,
            'lien_parental' => $request->lien_parental,
        ]);

        if ($request->has('eleve_ids')) {
            $parent->eleves()->attach($request->eleve_ids);
        }

        return $this->sendResponse(
            $parent->load(['user', 'eleves']),
            'Parent créé avec succès.',
            201
        );
    }

    public function show($id)
    {
        $parent = ParentModel::with(['user', 'eleves.user', 'eleves.classe'])->find($id);
        
        if (!$parent) {
            return $this->sendError('Parent non trouvé.', [], 404);
        }

        return $this->sendResponse($parent, 'Parent récupéré avec succès.');
    }

    public function update(Request $request, $id)
    {
        $parent = ParentModel::find($id);
        
        if (!$parent) {
            return $this->sendError('Parent non trouvé.', [], 404);
        }

        $validator = Validator::make($request->all(), [
            'nom' => 'sometimes|string|max:255',
            'prenom' => 'sometimes|string|max:255',
            'email' => 'sometimes|string|email|max:255|unique:users,email,' . $parent->user_id,
            'date_naissance' => 'sometimes|date',
            'lieu_naissance' => 'nullable|string|max:255',
            'sexe' => 'sometimes|in:M,F',
            'adresse' => 'nullable|string',
            'telephone' => 'nullable|string|max:20',
            'profession' => 'nullable|string|max:255',
            'lien_parental' => 'sometimes|in:pere,mere,tuteur,autre',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Erreur de validation', $validator->errors()->toArray(), 422);
        }

        $parent->user->update($request->only([
            'nom', 'prenom', 'email', 'date_naissance', 'lieu_naissance', 'sexe', 'adresse', 'telephone'
        ]));
        
        $parent->update($request->only(['profession', 'lien_parental']));

        if ($request->has('eleve_ids')) {
            $parent->eleves()->sync($request->eleve_ids);
        }

        return $this->sendResponse(
            $parent->fresh()->load(['user', 'eleves']),
            'Parent mis à jour avec succès.'
        );
    }

    public function destroy($id)
    {
        $parent = ParentModel::find($id);
        
        if (!$parent) {
            return $this->sendError('Parent non trouvé.', [], 404);
        }

        $parent->eleves()->detach();
        $parent->user->delete();
        $parent->delete();

        return $this->sendResponse([], 'Parent supprimé avec succès.');
    }

    public function getEleves($id)
    {
        $parent = ParentModel::with(['eleves.user', 'eleves.classe', 'eleves.notes', 'eleves.absences'])->find($id);
        
        if (!$parent) {
            return $this->sendError('Parent non trouvé.', [], 404);
        }

        return $this->sendResponse($parent->eleves, 'Élèves du parent récupérés avec succès.');
    }

    public function assignerEleves(Request $request, $id)
    {
        $parent = ParentModel::find($id);
        
        if (!$parent) {
            return $this->sendError('Parent non trouvé.', [], 404);
        }

        $request->validate([
            'eleve_ids' => 'required|array',
            'eleve_ids.*' => 'exists:eleves,id',
        ]);

        $parent->eleves()->sync($request->eleve_ids);

        return $this->sendResponse(
            $parent->fresh()->eleves,
            'Élèves assignés avec succès.'
        );
    }
}
