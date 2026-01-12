<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Absence;
use App\Models\Eleve;
use App\Models\EmploiDuTemps;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsenceController extends Controller
{
    public function index(Request $request)
    {
        $query = Absence::with(['eleve.user', 'seance.matiere', 'professeur.user', 'justificatif']);

        if ($request->has('eleve_id')) {
            $query->where('eleve_id', $request->eleve_id);
        }

        if ($request->has('type')) {
            $query->where('type', $request->type);
        }

        if ($request->has('justifiee')) {
            $query->where('justifiee', $request->justifiee);
        }

        $absences = $query->orderBy('date_absence', 'desc')->get();

        return response()->json([
            'absences' => $absences,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'eleve_id' => 'required|exists:eleves,id',
            'seance_id' => 'nullable|exists:emploi_du_temps,id',
            'date_absence' => 'required|date',
            'type' => 'required|in:absence,retard',
            'minutes_retard' => 'nullable|integer',
            'motif' => 'nullable|string',
        ]);

        // If professor is recording, add their ID
        if (Auth::user()->isProfesseur() && !$request->has('professeur_id')) {
            $validated['professeur_id'] = Auth::user()->professeur->id;
        }

        $absence = Absence::create($validated);

        return response()->json([
            'message' => 'Absence/retard enregistré avec succès',
            'absence' => $absence->load(['eleve.user', 'seance.matiere']),
        ], 201);
    }

    public function show(Absence $absence)
    {
        return response()->json([
            'absence' => $absence->load(['eleve.user', 'seance.matiere', 'professeur.user', 'justificatif']),
        ]);
    }

    public function update(Request $request, Absence $absence)
    {
        $validated = $request->validate([
            'justifiee' => 'boolean',
            'motif' => 'nullable|string',
        ]);

        $absence->update($validated);

        return response()->json([
            'message' => 'Absence mise à jour',
            'absence' => $absence->fresh()->load(['eleve.user', 'seance.matiere']),
        ]);
    }

    public function destroy(Absence $absence)
    {
        $absence->delete();

        return response()->json([
            'message' => 'Absence supprimée',
        ]);
    }

    public function getEleveAbsences($eleveId)
    {
        $user = auth()->user();
        
        // Check if user has permission to view this student's absences
        if (!$user->hasAnyRole(['Administrateur', 'Directeur', 'Professeur'])) {
            // If user is an eleve, they can only view their own absences
            if ($user->hasRole('Eleve')) {
                if ($user->eleve && $user->eleve->id != $eleveId) {
                    return response()->json(['message' => 'Accès non autorisé'], 403);
                }
            } else {
                return response()->json(['message' => 'Accès non autorisé'], 403);
            }
        }
        
        $eleve = Eleve::findOrFail($eleveId);
        $absences = $eleve->absences()->with(['seance.matiere', 'justificatif', 'professeur.user'])->get();

        $stats = [
            'total_absences' => $absences->where('type', 'absence')->count(),
            'total_retards' => $absences->where('type', 'retard')->count(),
            'absences_justifiees' => $absences->where('type', 'absence')->where('justifiee', true)->count(),
            'absences_non_justifiees' => $absences->where('type', 'absence')->where('justifiee', false)->count(),
        ];

        return response()->json([
            'eleve' => $eleve->load('user'),
            'absences' => $absences,
            'stats' => $stats,
        ]);
    }

    /**
     * Get authenticated eleve's own absences
     */
    public function getMesAbsences()
    {
        $user = auth()->user();
        
        if (!$user->eleve) {
            return response()->json(['message' => 'Utilisateur non associé à un élève'], 404);
        }
        
        $absences = Absence::where('eleve_id', $user->eleve->id)
            ->with(['seance.matiere', 'justificatif', 'professeur.user'])
            ->orderBy('date_absence', 'desc')
            ->get();

        $stats = [
            'total_absences' => $absences->where('type', 'absence')->count(),
            'total_retards' => $absences->where('type', 'retard')->count(),
            'absences_justifiees' => $absences->where('type', 'absence')->where('justifiee', true)->count(),
            'absences_non_justifiees' => $absences->where('type', 'absence')->where('justifiee', false)->count(),
        ];

        return response()->json([
            'absences' => $absences,
            'stats' => $stats,
        ]);
    }

    public function justify(Absence $absence, Request $request)
    {
        $validated = $request->validate([
            'type' => 'nullable|string',
            'description' => 'nullable|string',
            'fichier_path' => 'nullable|string',
        ]);

        $absence->justificatif()->create($validated);
        $absence->update(['justifiee' => true]);

        return response()->json([
            'message' => 'Justificatif ajouté',
            'absence' => $absence->fresh()->load('justificatif'),
        ]);
    }
}
