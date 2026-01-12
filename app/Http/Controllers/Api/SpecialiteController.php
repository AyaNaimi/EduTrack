<?php

namespace App\Http\Controllers\Api;

use App\Models\Specialite;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SpecialiteController extends BaseApiController
{
    public function index(): JsonResponse
    {
        $specialites = Specialite::with(['classes', 'matieres'])->get();
        return $this->sendResponse($specialites, 'Spécialités récupérées avec succès.');
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nom' => 'required|string|max:255|unique:specialites,nom',
            'code' => 'required|string|max:50|unique:specialites,code',
            'description' => 'nullable|string',
        ]);

        $specialite = Specialite::create($validated);
        return $this->sendResponse($specialite, 'Spécialité créée avec succès.', 201);
    }

    public function show(Specialite $specialite): JsonResponse
    {
        return $this->sendResponse($specialite->load(['classes', 'matieres']), 'Spécialité récupérée avec succès.');
    }

    public function update(Request $request, Specialite $specialite): JsonResponse
    {
        $validated = $request->validate([
            'nom' => 'sometimes|string|max:255|unique:specialites,nom,' . $specialite->id,
            'code' => 'sometimes|string|max:50|unique:specialites,code,' . $specialite->id,
            'description' => 'nullable|string',
        ]);

        $specialite->update($validated);
        return $this->sendResponse($specialite, 'Spécialité mise à jour avec succès.');
    }

    public function destroy(Specialite $specialite): JsonResponse
    {
        $specialite->delete();
        return $this->sendResponse(null, 'Spécialité supprimée avec succès.');
    }
}
