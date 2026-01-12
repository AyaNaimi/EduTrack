<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bulletin;
use App\Models\Eleve;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class BulletinController extends Controller
{
    public function index(Request $request)
    {
        $query = Bulletin::with(['eleve.user', 'eleve.classe']);

        if (auth()->user()->hasRole('Eleve')) {
            $eleve = Eleve::where('user_id', auth()->id())->first();
            if ($eleve) {
                $query->where('eleve_id', $eleve->id);
            }
        }

        if (auth()->user()->hasRole('Parent')) {
            $eleves = Eleve::where('parent_id', auth()->user()->parent->id)->pluck('id');
            $query->whereIn('eleve_id', $eleves);
        }

        if ($request->filled('eleve_id')) {
            $query->where('eleve_id', $request->eleve_id);
        }

        if ($request->filled('annee_scolaire_id')) {
            $query->where('annee_scolaire_id', $request->annee_scolaire_id);
        }

        if ($request->filled('semestre')) {
            $query->where('semestre', $request->semestre);
        }

        return response()->json([
            'bulletins' => $query->orderBy('created_at', 'desc')->paginate(20)
        ]);
    }

    public function show(Bulletin $bulletin)
    {
        // Vérifier les droits d'accès
        if (auth()->user()->hasRole('Eleve')) {
            $eleve = Eleve::where('user_id', auth()->id())->first();
            if (!$eleve || $bulletin->eleve_id !== $eleve->id) {
                return response()->json(['message' => 'Accès non autorisé'], 403);
            }
        }

        if (auth()->user()->hasRole('Parent')) {
            $eleveIds = Eleve::where('parent_id', auth()->user()->parent->id)->pluck('id');
            if (!in_array($bulletin->eleve_id, $eleveIds->toArray())) {
                return response()->json(['message' => 'Accès non autorisé'], 403);
            }
        }

        $bulletin->load(['eleve.user', 'eleve.classe', 'eleve.classe.specialite']);

        return response()->json(['bulletin' => $bulletin]);
    }

    public function generate(Request $request)
    {
        $validated = $request->validate([
            'eleve_id' => 'required|exists:eleves,id',
            'semestre' => 'required|in:1,2',
            'annee_scolaire_id' => 'required|exists:annee_scolaires,id',
        ]);

        $eleve = Eleve::with(['user', 'classe.matiere_classes.matiere', 'evaluations.notes'])
            ->findOrFail($validated['eleve_id']);

        // Calculer les statistiques
        $matieresStats = [];
        $totalCoefficient = 0;
        $totalPoints = 0;

        foreach ($eleve->classe->matiere_classes as $mc) {
            $matiere = $mc->matiere;
            $coefficient = $mc->coefficient;

            $notes = \App\Models\Note::whereHas('evaluation', function ($q) use ($validated, $matiere) {
                    $q->where('annee_scolaire_id', $validated['annee_scolaire_id'])
                      ->where('semestre', $validated['semestre'])
                      ->where('matiere_id', $matiere->id);
                })
                ->where('eleve_id', $eleve->id)
                ->get();

            $moyenne = $notes->count() > 0 ? $notes->avg('note') : null;
            $points = $moyenne ? $moyenne * $coefficient : 0;

            $matieresStats[] = [
                'matiere' => $matiere,
                'coefficient' => $coefficient,
                'notes' => $notes,
                'moyenne' => $moyenne,
                'points' => $points,
            ];

            if ($moyenne !== null) {
                $totalCoefficient += $coefficient;
                $totalPoints += $points;
            }
        }

        $moyenneGenerale = $totalCoefficient > 0 ? round($totalPoints / $totalCoefficient, 2) : null;

        // Récupérer les absences
        $absences = \App\Models\Absence::where('eleve_id', $eleve->id)
            ->where('annee_scolaire_id', $validated['annee_scolaire_id'])
            ->where('semestre', $validated['semestre'])
            ->count();

        // Créer ou mettre à jour le bulletin
        $bulletin = Bulletin::updateOrCreate(
            [
                'eleve_id' => $eleve->id,
                'semestre' => $validated['semestre'],
                'annee_scolaire_id' => $validated['annee_scolaire_id'],
            ],
            [
                'moyenne_generale' => $moyenneGenerale,
                'total_absences' => $absences,
                'total_matieres' => count($matieresStats),
                'matieres_details' => $matieresStats,
                'classement' => $this->calculerClassement($eleve->id, $validated['annee_scolaire_id'], $validated['semestre']),
                'generated_at' => now(),
            ]
        );

        return response()->json([
            'message' => 'Bulletin généré avec succès',
            'bulletin' => $bulletin
        ], 201);
    }

    public function telecharger(Bulletin $bulletin)
    {
        // Vérifier les droits
        if (auth()->user()->hasRole('Eleve')) {
            $eleve = Eleve::where('user_id', auth()->id())->first();
            if (!$eleve || $bulletin->eleve_id !== $eleve->id) {
                return response()->json(['message' => 'Accès non autorisé'], 403);
            }
        }

        $bulletin->load(['eleve.user', 'eleve.classe', 'eleve.classe.specialite']);

        $pdf = Pdf::loadView('bulletins.pdf', compact('bulletin'));

        return $pdf->download("bulletin_{$bulletin->eleve->user->nom}_{$bulletin->semestre}.pdf");
    }

    private function calculerClassement($eleveId, $anneeScolaireId, $semestre)
    {
        $elevesClasse = Eleve::whereHas('bulletins', function ($q) use ($anneeScolaireId, $semestre) {
                $q->where('annee_scolaire_id', $anneeScolaireId)
                  ->where('semestre', $semestre);
            })
            ->where('classe_id', Eleve::find($eleveId)->classe_id)
            ->get();

        $moyennes = $elevesClasse->map(function ($e) use ($anneeScolaireId, $semestre) {
            $bulletin = $e->bulletins()
                ->where('annee_scolaire_id', $anneeScolaireId)
                ->where('semestre', $semestre)
                ->first();
            return ['id' => $e->id, 'moyenne' => $bulletin->moyenne_generale ?? 0];
        })->sortByDesc('moyenne');

        $position = 1;
        foreach ($moyennes as $item) {
            if ($item['id'] === $eleveId) {
                return $position;
            }
            $position++;
        }

        return $moyennes->count();
    }

    public function getByEleve($eleveId)
    {
        $user = auth()->user();
        
        // Check if user has permission to view this student's bulletins
        if (!$user->hasAnyRole(['Administrateur', 'Directeur', 'Professeur'])) {
            // If user is an eleve, they can only view their own bulletins
            if ($user->hasRole('Eleve')) {
                if ($user->eleve && $user->eleve->id != $eleveId) {
                    return response()->json(['message' => 'Accès non autorisé'], 403);
                }
            } else {
                return response()->json(['message' => 'Accès non autorisé'], 403);
            }
        }
        
        $bulletins = Bulletin::where('eleve_id', $eleveId)
            ->with(['eleve.user', 'eleve.classe', 'eleve.classe.specialite'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'bulletins' => $bulletins
        ]);
    }

    /**
     * Get authenticated eleve's own bulletins
     */
    public function getMesBulletins()
    {
        $user = auth()->user();
        
        if (!$user->eleve) {
            return response()->json(['message' => 'Utilisateur non associé à un élève'], 404);
        }
        
        $bulletins = Bulletin::where('eleve_id', $user->eleve->id)
            ->with(['eleve.user', 'eleve.classe', 'eleve.classe.specialite'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'bulletins' => $bulletins
        ]);
    }

    public function destroy(Bulletin $bulletin)
    {
        $bulletin->delete();
        return response()->json(['message' => 'Bulletin supprimé']);
    }
}
