<?php

namespace App\Http\Controllers\Api;

use App\Models\Classe;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ClasseController extends BaseApiController
{
    public function index(): JsonResponse
    {
        $classes = Classe::with(['specialite', 'anneeScolaire', 'eleves', 'professeurs'])
            ->when(request('specialite_id'), function ($query) {
                return $query->where('specialite_id', request('specialite_id'));
            })
            ->when(request('annee_scolaire_id'), function ($query) {
                return $query->where('annee_scolaire_id', request('annee_scolaire_id'));
            })
            ->get();
        
        return $this->sendResponse($classes, 'Classes récupérées avec succès.');
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:classes,code',
            'niveau' => 'required|integer',
            'specialite_id' => 'required|exists:specialites,id',
            'annee_scolaire_id' => 'required|exists:annee_scolaires,id',
            'effectif_max' => 'nullable|integer',
        ]);

        $classe = Classe::create($validated);
        return $this->sendResponse($classe, 'Classe créée avec succès.', 201);
    }

    public function show(Classe $classe): JsonResponse
    {
        return $this->sendResponse($classe->load(['specialite', 'anneeScolaire', 'eleves', 'matieres']), 'Classe récupérée avec succès.');
    }

    public function update(Request $request, Classe $classe): JsonResponse
    {
        $validated = $request->validate([
            'nom' => 'sometimes|string|max:255',
            'code' => 'sometimes|string|max:50|unique:classes,code,' . $classe->id,
            'niveau' => 'sometimes|integer',
            'specialite_id' => 'sometimes|exists:specialites,id',
            'annee_scolaire_id' => 'sometimes|exists:annee_scolaires,id',
            'effectif_max' => 'nullable|integer',
        ]);

        $classe->update($validated);
        return $this->sendResponse($classe, 'Classe mise à jour avec succès.');
    }

    public function destroy(Classe $classe): JsonResponse
    {
        $classe->delete();
        return $this->sendResponse(null, 'Classe supprimée avec succès.');
    }
    
    /**
     * Get students for a specific class
     */
    public function getStudents(Classe $classe): JsonResponse
    {
        $eleves = $classe->eleves()->orderBy('nom')->orderBy('prenom')->get();
        
        return $this->sendResponse($eleves, 'Élèves récupérés avec succès.');
    }
}
