<?php

namespace App\Http\Controllers\Api;

use App\Models\Matiere;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MatiereController extends BaseApiController
{
    public function index(): JsonResponse
    {
        $matieres = Matiere::with(['specialites', 'coefficients'])
            ->when(request('specialite_id'), function ($query) {
                return $query->whereHas('specialites', function ($q) {
                    $q->where('id', request('specialite_id'));
                });
            })
            ->get();
        
        return $this->sendResponse($matieres, 'Matières récupérées avec succès.');
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:matieres,code',
            'coefficient' => 'nullable|numeric|min:0|max:10',
            'description' => 'nullable|string',
        ]);

        $matiere = Matiere::create($validated);
        return $this->sendResponse($matiere, 'Matière créée avec succès.', 201);
    }

    public function show(Matiere $matiere): JsonResponse
    {
        return $this->sendResponse($matiere->load(['specialites', 'evaluations']), 'Matière récupérée avec succès.');
    }

    public function update(Request $request, Matiere $matiere): JsonResponse
    {
        $validated = $request->validate([
            'nom' => 'sometimes|string|max:255',
            'code' => 'sometimes|string|max:50|unique:matieres,code,' . $matiere->id,
            'coefficient' => 'nullable|numeric|min:0|max:10',
            'description' => 'nullable|string',
        ]);

        $matiere->update($validated);
        return $this->sendResponse($matiere, 'Matière mise à jour avec succès.');
    }

    public function destroy(Matiere $matiere): JsonResponse
    {
        $matiere->delete();
        return $this->sendResponse(null, 'Matière supprimée avec succès.');
    }
}
