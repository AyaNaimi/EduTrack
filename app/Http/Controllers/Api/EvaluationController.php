<?php

namespace App\Http\Controllers\Api;

use App\Models\Evaluation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EvaluationController extends BaseApiController
{
    public function index()
    {
        $evaluations = Evaluation::with(['matiere', 'professeur.user', 'classe'])
            ->when(request('matiere_id'), fn($q) => $q->where('matiere_id', request('matiere_id')))
            ->when(request('classe_id'), fn($q) => $q->where('classe_id', request('classe_id')))
            ->when(request('professeur_id'), fn($q) => $q->where('professeur_id', request('professeur_id')))
            ->when(request('type'), fn($q) => $q->where('type', request('type')))
            ->orderBy('date', 'desc')
            ->get();
        
        return $this->sendResponse($evaluations, 'Liste des évaluations récupérée avec succès.');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'libelle' => 'required|string|max:255',
            'type' => 'required|in:controle,examen,tp,devoir,projet',
            'coefficient' => 'required|numeric|min:1|max:10',
            'date' => 'required|date',
            'matiere_id' => 'required|exists:matieres,id',
            'classe_id' => 'required|exists:classes,id',
            'professeur_id' => 'required|exists:professeurs,id',
            'annee_scolaire_id' => 'required|exists:annee_scolaires,id',
            'duree_minutes' => 'nullable|integer|min:1',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Erreur de validation', $validator->errors()->toArray(), 422);
        }

        $evaluation = Evaluation::create($validator->validated());

        return $this->sendResponse(
            $evaluation->load(['matiere', 'professeur.user', 'classe']),
            'Évaluation créée avec succès.',
            201
        );
    }

    public function show($id)
    {
        $evaluation = Evaluation::with(['matiere', 'professeur.user', 'classe', 'notes.eleve.user'])->find($id);
        
        if (!$evaluation) {
            return $this->sendError('Évaluation non trouvée.', [], 404);
        }

        return $this->sendResponse($evaluation, 'Évaluation récupérée avec succès.');
    }

    public function update(Request $request, $id)
    {
        $evaluation = Evaluation::find($id);
        
        if (!$evaluation) {
            return $this->sendError('Évaluation non trouvée.', [], 404);
        }

        $validator = Validator::make($request->all(), [
            'libelle' => 'sometimes|string|max:255',
            'type' => 'sometimes|in:controle,examen,tp,devoir,projet',
            'coefficient' => 'sometimes|numeric|min:1|max:10',
            'date' => 'sometimes|date',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Erreur de validation', $validator->errors()->toArray(), 422);
        }

        $evaluation->update($validator->validated());

        return $this->sendResponse($evaluation->fresh()->load(['matiere', 'professeur.user', 'classe']), 'Évaluation mise à jour avec succès.');
    }

    public function destroy($id)
    {
        $evaluation = Evaluation::find($id);
        
        if (!$evaluation) {
            return $this->sendError('Évaluation non trouvée.', [], 404);
        }

        $evaluation->notes()->delete();
        $evaluation->delete();

        return $this->sendResponse([], 'Évaluation supprimée avec succès.');
    }

    public function lock($id)
    {
        $evaluation = Evaluation::find($id);
        
        if (!$evaluation) {
            return $this->sendError('Évaluation non trouvée.', [], 404);
        }

        $evaluation->update(['verrouille' => true]);

        return $this->sendResponse($evaluation, 'Évaluation verrouillée avec succès.');
    }

    public function unlock($id)
    {
        $evaluation = Evaluation::find($id);
        
        if (!$evaluation) {
            return $this->sendError('Évaluation non trouvée.', [], 404);
        }

        $evaluation->update(['verrouille' => false]);

        return $this->sendResponse($evaluation, 'Évaluation déverrouillée avec succès.');
    }

    public function getStatistics($id)
    {
        $evaluation = Evaluation::with('notes')->find($id);
        
        if (!$evaluation) {
            return $this->sendError('Évaluation non trouvée.', [], 404);
        }

        $notes = $evaluation->notes->pluck('note');
        
        $statistics = [
            'moyenne' => $notes->avg(),
            'min' => $notes->min(),
            'max' => $notes->max(),
            'effectif' => $notes->count(),
        ];

        return $this->sendResponse($statistics, 'Statistiques de l\'évaluation récupérées avec succès.');
    }
}
