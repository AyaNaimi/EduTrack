<?php

namespace App\Http\Controllers\Api;

use App\Models\Seance;
use App\Models\Classe;
use App\Models\Matiere;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SeanceController extends BaseApiController
{
    public function index()
    {
        $seances = Seance::with(['classe', 'matiere', 'professeur.user', 'salle'])
            ->when(request('classe_id'), fn($q) => $q->where('classe_id', request('classe_id')))
            ->when(request('professeur_id'), fn($q) => $q->where('professeur_id', request('professeur_id')))
            ->when(request('date'), fn($q) => $q->whereDate('date', request('date')))
            ->when(request('annee_scolaire_id'), fn($q) => $q->where('annee_scolaire_id', request('annee_scolaire_id')))
            ->orderBy('date')
            ->orderBy('heure_debut')
            ->get();
        
        return $this->sendResponse($seances, 'Liste des séances récupérée avec succès.');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'classe_id' => 'required|exists:classes,id',
            'matiere_id' => 'required|exists:matieres,id',
            'professeur_id' => 'required|exists:professeurs,id',
            'salle_id' => 'nullable|exists:salles,id',
            'date' => 'required|date',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i|after:heure_debut',
            'type' => 'nullable|in:cours,td,tp,examen,devoir,autre',
            'statut' => 'nullable|in:planifie,realise,annule,remplace',
            'description' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Erreur de validation', $validator->errors()->toArray(), 422);
        }

        // Vérifier les conflits de salle
        $conflict = Seance::where('salle_id', $request->salle_id)
            ->where('date', $request->date)
            ->where('statut', '!=', 'annule')
            ->where(function ($q) use ($request) {
                $q->where(function ($q2) use ($request) {
                    $q2->where('heure_debut', '<', $request->heure_fin)
                       ->where('heure_fin', '>', $request->heure_debut);
                });
            })
            ->exists();

        if ($conflict && $request->salle_id) {
            return $this->sendError('Conflit de salle détecté.', [], 422);
        }

        $seance = Seance::create($validator->validated());

        return $this->sendResponse($seance->load(['classe', 'matiere', 'professeur.user', 'salle']), 'Séance créée avec succès.', 201);
    }

    public function show($id)
    {
        $seance = Seance::with(['classe', 'matiere', 'professeur.user', 'salle', 'absences.eleve.user'])->find($id);
        
        if (!$seance) {
            return $this->sendError('Séance non trouvée.', [], 404);
        }

        return $this->sendResponse($seance, 'Séance récupérée avec succès.');
    }

    public function update(Request $request, $id)
    {
        $seance = Seance::find($id);
        
        if (!$seance) {
            return $this->sendError('Séance non trouvée.', [], 404);
        }

        $validator = Validator::make($request->all(), [
            'classe_id' => 'sometimes|exists:classes,id',
            'matiere_id' => 'sometimes|exists:matieres,id',
            'professeur_id' => 'sometimes|exists:professeurs,id',
            'salle_id' => 'nullable|exists:salles,id',
            'date' => 'sometimes|date',
            'heure_debut' => 'sometimes|date_format:H:i',
            'heure_fin' => 'sometimes|date_format:H:i|after:heure_debut',
            'type' => 'nullable|in:cours,td,tp,examen,devoir,autre',
            'statut' => 'nullable|in:planifie,realise,annule,remplace',
            'description' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Erreur de validation', $validator->errors()->toArray(), 422);
        }

        $seance->update($validator->validated());

        return $this->sendResponse($seance->fresh()->load(['classe', 'matiere', 'professeur.user', 'salle']), 'Séance mise à jour avec succès.');
    }

    public function destroy($id)
    {
        $seance = Seance::find($id);
        
        if (!$seance) {
            return $this->sendError('Séance non trouvée.', [], 404);
        }

        $seance->delete();

        return $this->sendResponse([], 'Séance supprimée avec succès.');
    }

    public function getByClasse($classeId)
    {
        $seances = Seance::where('classe_id', $classeId)
            ->with(['matiere', 'professeur.user', 'salle'])
            ->when(request('semaine'), fn($q) => $q->whereBetween('date', [now()->startOfWeek(), now()->endOfWeek()]))
            ->orderBy('date')
            ->orderBy('heure_debut')
            ->get();
        
        return $this->sendResponse($seances, 'Emploi du temps de la classe récupéré avec succès.');
    }

    public function getByProfesseur($professeurId)
    {
        $seances = Seance::where('professeur_id', $professeurId)
            ->with(['classe', 'matiere', 'salle'])
            ->when(request('semaine'), fn($q) => $q->whereBetween('date', [now()->startOfWeek(), now()->endOfWeek()]))
            ->orderBy('date')
            ->orderBy('heure_debut')
            ->get();
        
        return $this->sendResponse($seances, 'Emploi du temps du professeur récupéré avec succès.');
    }

    public function getEmploiDuTemps(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'classe_id' => 'required_without:professeur_id|exists:classes,id',
            'professeur_id' => 'required_without:classe_id|exists:professeurs,id',
            'semaine_debut' => 'nullable|date',
            'semaine_fin' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Erreur de validation', $validator->errors()->toArray(), 422);
        }

        $seances = Seance::with(['classe', 'matiere', 'professeur.user', 'salle'])
            ->when($request->classe_id, fn($q) => $q->where('classe_id', $request->classe_id))
            ->when($request->professeur_id, fn($q) => $q->where('professeur_id', $request->professeur_id))
            ->when($request->semaine_debut && $request->semaine_fin, fn($q) => $q->whereBetween('date', [$request->semaine_debut, $request->semaine_fin]))
            ->orderBy('date')
            ->orderBy('heure_debut')
            ->get();
        
        return $this->sendResponse($seances, 'Emploi du temps récupéré avec succès.');
    }

    public function generateEmploiDuTemps(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'classe_id' => 'required|exists:classes,id',
            'annee_scolaire_id' => 'required|exists:annee_scolaires,id',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Erreur de validation', $validator->errors()->toArray(), 422);
        }

        // Algorithme simple de génération d'emploi du temps
        // À implémenter selon les règles de l'établissement
        
        return $this->sendResponse([], 'Fonctionnalité à implémenter selon les règles de l\'établissement.');
    }
}
