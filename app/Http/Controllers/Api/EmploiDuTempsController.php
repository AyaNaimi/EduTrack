<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Classe;
use App\Models\EmploiDuTemps;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmploiDuTempsController extends Controller
{
    public function index(Request $request)
    {
        $classeId = $request->get('classe_id');
        $anneeId = $request->get('annee_scolaire_id');

        $query = EmploiDuTemps::with(['matiere', 'professeur.user']);

        if ($classeId) {
            $query->where('classe_id', $classeId);
        }

        if ($anneeId) {
            $query->where('annee_scolaire_id', $anneeId);
        }

        // Filter by professor if user is a teacher
        if (Auth::user()->isProfesseur()) {
            $professeurId = Auth::user()->professeur->id;
            $query->where('professeur_id', $professeurId);
        }

        $emploiDuTemps = $query->orderBy('jour')->orderBy('numero_seance')->get();

        return response()->json([
            'emploi_du_temps' => $emploiDuTemps,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'classe_id' => 'required|exists:classes,id',
            'annee_scolaire_id' => 'required|exists:annee_scolaires,id',
            'jour' => 'required|string',
            'numero_seance' => 'required|integer',
            'heure_debut' => 'required',
            'heure_fin' => 'required',
            'matiere_id' => 'required|exists:matieres,id',
            'professeur_id' => 'required|exists:professeurs,id',
            'salle' => 'nullable|string',
        ]);

        $emploiDuTemps = EmploiDuTemps::create($validated);

        return response()->json([
            'message' => 'Emploi du temps créé avec succès',
            'emploi_du_temps' => $emploiDuTemps->load(['matiere', 'professeur']),
        ], 201);
    }

    public function show(EmploiDuTemps $emploiDuTemps)
    {
        return response()->json([
            'emploi_du_temps' => $emploiDuTemps->load(['matiere', 'professeur.user', 'classe']),
        ]);
    }

    public function update(Request $request, EmploiDuTemps $emploiDuTemps)
    {
        $validated = $request->validate([
            'salle' => 'nullable|string',
            'valide' => 'boolean',
        ]);

        $emploiDuTemps->update($validated);

        return response()->json([
            'message' => 'Emploi du temps mis à jour',
            'emploi_du_temps' => $emploiDuTemps->fresh()->load(['matiere', 'professeur']),
        ]);
    }

    public function destroy(EmploiDuTemps $emploiDuTemps)
    {
        $emploiDuTemps->delete();

        return response()->json([
            'message' => 'Emploi du temps supprimé',
        ]);
    }

    public function getByDay(Request $request, $jour)
    {
        $classeId = $request->get('classe_id');

        $query = EmploiDuTemps::with(['matiere', 'professeur.user'])
            ->where('jour', $jour);

        if ($classeId) {
            $query->where('classe_id', $classeId);
        }

        $seances = $query->orderBy('numero_seance')->get();

        return response()->json([
            'jour' => $jour,
            'seances' => $seances,
        ]);
    }
}
