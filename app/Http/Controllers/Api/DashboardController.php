<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Professeur;
use App\Models\Specialite;
use App\Models\Absence;
use App\Models\Note;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function admin()
    {
        $anneeEnCours = AnneeScolaire::where('is_active', true)->first();

        $stats = [
            'total_eleves' => Eleve::count(),
            'total_professeurs' => Professeur::count(),
            'total_classes' => Classe::count(),
            'total_specialites' => Specialite::count(),
            'eleves_par_specialite' => Specialite::withCount('eleves')->get(),
            'eleves_par_classe' => Classe::withCount('eleves')->get(),
            'absences_aujourdhui' => Absence::whereDate('date', today())->count(),
            'nouvelles_inscriptions' => Eleve::whereMonth('created_at', now()->month)->count(),
        ];

        // Graphique : Inscriptions par mois
        $inscriptionsParMois = Eleve::select(
                DB::raw('MONTH(created_at) as mois'),
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('created_at', now()->year)
            ->groupBy('mois')
            ->orderBy('mois')
            ->get();

        // Absences des 7 derniers jours
        $absencesSemaine = Absence::select(
                DB::raw('DATE(date) as jour'),
                DB::raw('COUNT(*) as total')
            )
            ->whereBetween('date', [now()->subDays(7), now()])
            ->groupBy('jour')
            ->orderBy('jour')
            ->get();

        // Répartition par spécialité (pour graphique)
        $specialites = Specialite::withCount('eleves')->get();

        return response()->json([
            'stats' => $stats,
            'inscriptions_par_mois' => $inscriptionsParMois,
            'absences_semaine' => $absencesSemaine,
            'specialites' => $specialites,
            'annee_scolaire' => $anneeEnCours,
        ]);
    }

    public function directeur()
    {
        $anneeEnCours = AnneeScolaire::where('is_active', true)->first();

        // Statistiques globales
        $stats = [
            'total_eleves' => Eleve::count(),
            'total_professeurs' => Professeur::count(),
            'total_classes' => Classe::count(),
            'absences_aujourdhui' => Absence::whereDate('date', today())->count(),
            'absences_non_justifiees' => Absence::whereDate('date', today())
                ->where('est_justifie', false)
                ->count(),
            'taux_reussite' => $this->calculerTauxReussite(),
        ];

        // Top 5 classes avec le plus d'absences
        $classesProblemes = Classe::withCount(['absences' => function ($q) {
                $q->whereDate('date', today());
            }])
            ->orderByDesc('absences_count')
            ->take(5)
            ->get();

        // Dernières absences
        $dernieresAbsences = Absence::with(['eleve.user', 'seance'])
            ->latest()
            ->take(10)
            ->get();

        // Statistiques par classe
        $statsClasses = Classe::withCount('eleves')
            ->withCount(['absences' => function ($q) use ($anneeEnCours) {
                $q->where('annee_scolaire_id', $anneeEnCours?->id);
            }])
            ->get();

        return response()->json([
            'stats' => $stats,
            'classes_problemes' => $classesProblemes,
            'dernieres_absences' => $dernieresAbsences,
            'stats_classes' => $statsClasses,
            'annee_scolaire' => $anneeEnCours,
        ]);
    }

    public function professeur()
    {
        $professeur = auth()->user()->professeur;
        if (!$professeur) {
            return response()->json(['message' => 'Profil professeur non trouvé'], 404);
        }

        $anneeEnCours = AnneeScolaire::where('is_active', true)->first();

        // Matières enseignées
        $matieres = $professeur->matieres;

        // Classes enseignées
        $classes = $professeur->classes;

        // Séances du jour
        $seancesAujourdhui = $professeur->seances()
            ->with(['classe', 'matiere'])
            ->whereDate('jour', today())
            ->orderBy('heure_debut')
            ->get();

        // Nombre d'absences marquées aujourd'hui
        $absencesAujourdhui = Absence::where('professeur_id', $professeur->id)
            ->whereDate('date', today())
            ->count();

        // Évaluations à venir
        $evaluationsAVenir = $professeur->evaluations()
            ->with(['matiere', 'classe'])
            ->where('date', '>=', today())
            ->orderBy('date')
            ->take(5)
            ->get();

        // Derniers messages
        $derniersMessages = $professeur->messagesRecus()
            ->with(['expediteur'])
            ->latest()
            ->take(5)
            ->get();

        // Statistiques par classe
        $statsClasses = $classes->map(function ($classe) use ($professeur, $anneeEnCours) {
            $elevesCount = $classe->eleves()->count();
            $evaluationsCount = \App\Models\Evaluation::where('professeur_id', $professeur->id)
                ->where('classe_id', $classe->id)
                ->where('annee_scolaire_id', $anneeEnCours?->id)
                ->count();

            return [
                'classe' => $classe,
                'eleves_count' => $elevesCount,
                'evaluations_count' => $evaluationsCount,
            ];
        });

        return response()->json([
            'professeur' => $professeur,
            'matieres' => $matieres,
            'classes' => $classes,
            'seances_aujourdhui' => $seancesAujourdhui,
            'absences_aujourdhui' => $absencesAujourdhui,
            'evaluations_a_venir' => $evaluationsAVenir,
            'derniers_messages' => $derniersMessages,
            'stats_classes' => $statsClasses,
            'annee_scolaire' => $anneeEnCours,
        ]);
    }

    public function eleve()
    {
        $eleve = auth()->user()->eleve;
        if (!$eleve) {
            return response()->json(['message' => 'Profil élève non trouvé'], 404);
        }

        $anneeEnCours = AnneeScolaire::where('is_active', true)->first();

        // Prochaines séances
        $prochainesSeances = \App\Models\Seance::where('classe_id', $eleve->classe_id)
            ->where('jour', '>=', today())
            ->with(['matiere', 'professeur.user', 'salle'])
            ->orderBy('jour')
            ->orderBy('heure_debut')
            ->take(10)
            ->get();

        // Dernières notes
        $dernieresNotes = Note::where('eleve_id', $eleve->id)
            ->whereHas('evaluation', function ($q) use ($anneeEnCours) {
                $q->where('annee_scolaire_id', $anneeEnCours?->id);
            })
            ->with(['evaluation.matiere'])
            ->latest()
            ->take(10)
            ->get();

        // Absences
        $absences = Absence::where('eleve_id', $eleve->id)
            ->where('annee_scolaire_id', $anneeEnCours?->id)
            ->count();

        $absencesJustifiees = Absence::where('eleve_id', $eleve->id)
            ->where('annee_scolaire_id', $anneeEnCours?->id)
            ->where('est_justifie', true)
            ->count();

        // Moyennes par matière
        $moyennesParMatiere = $this->calculerMoyennesEleve($eleve->id, $anneeEnCours?->id);

        // Bulletins disponibles
        $bulletins = \App\Models\Bulletin::where('eleve_id', $eleve->id)
            ->orderBy('semestre')
            ->get();

        // Messages non lus
        $messagesNonLus = \App\Models\Message::where('destinataire_id', auth()->id())
            ->where('is_read', false)
            ->count();

        // Notifications non lues
        $notificationsNonLues = \App\Models\Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->count();

        return response()->json([
            'eleve' => $eleve,
            'prochaines_seances' => $prochainesSeances,
            'dernieres_notes' => $dernieresNotes,
            'absences_total' => $absences,
            'absences_justifiees' => $absencesJustifiees,
            'moyennes_par_matiere' => $moyennesParMatiere,
            'bulletins' => $bulletins,
            'messages_non_lus' => $messagesNonLus,
            'notifications_non_lues' => $notificationsNonLues,
            'annee_scolaire' => $anneeEnCours,
        ]);
    }

    public function parent()
    {
        $parent = auth()->user()->parent;
        if (!$parent) {
            return response()->json(['message' => 'Profil parent non trouvé'], 404);
        }

        $eleves = Eleve::where('parent_id', $parent->id)
            ->with(['user', 'classe.specialite'])
            ->get();

        $anneeEnCours = AnneeScolaire::where('is_active', true)->first();

        // Récupérer les infos pour chaque enfant
        $enfantsStats = $eleves->map(function ($eleve) use ($anneeEnCours) {
            $absences = Absence::where('eleve_id', $eleve->id)
                ->where('annee_scolaire_id', $anneeEnCours?->id)
                ->count();

            $bulletin = \App\Models\Bulletin::where('eleve_id', $eleve->id)
                ->where('annee_scolaire_id', $anneeEnCours?->id)
                ->where('semestre', now()->month <= 6 ? 1 : 2)
                ->first();

            $moyenne = $bulletin->moyenne_generale ?? null;

            return [
                'eleve' => $eleve,
                'absences' => $absences,
                'moyenne_generale' => $moyenne,
                'bulletin_disponible' => !is_null($moyenne),
            ];
        });

        // Messages non lus
        $messagesNonLus = \App\Models\Message::where('destinataire_id', auth()->id())
            ->where('is_read', false)
            ->count();

        // Notifications non lues
        $notificationsNonLues = \App\Models\Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->count();

        // Alertes (absences non justifiées récentes)
        $alertes = Absence::whereIn('eleve_id', $eleves->pluck('id'))
            ->where('est_justifie', false)
            ->whereDate('date', '>=', now()->subDays(7))
            ->with(['eleve.user'])
            ->get();

        return response()->json([
            'parent' => $parent,
            'enfants' => $eleves,
            'enfants_stats' => $enfantsStats,
            'messages_non_lus' => $messagesNonLus,
            'notifications_non_lues' => $notificationsNonLues,
            'alertes' => $alertes,
            'annee_scolaire' => $anneeEnCours,
        ]);
    }

    private function calculerTauxReussite()
    {
        // Calcul simplifié du taux de réussite basé sur les bulletins
        $bulletinsValides = \App\Models\Bulletin::whereNotNull('moyenne_generale')->get();
        if ($bulletinsValides->isEmpty()) {
            return null;
        }

        $reussis = $bulletinsValides->where('moyenne_generale', '>=', 10)->count();
        return round(($reussis / $bulletinsValides->count()) * 100, 2);
    }

    private function calculerMoyennesEleve($eleveId, $anneeScolaireId)
    {
        if (!$anneeScolaireId) {
            return [];
        }

        $notes = Note::where('eleve_id', $eleveId)
            ->whereHas('evaluation', function ($q) use ($anneeScolaireId) {
                $q->where('annee_scolaire_id', $anneeScolaireId);
            })
            ->with(['evaluation.matiere'])
            ->get();

        return $notes->groupBy(fn($n) => $n->evaluation->matiere->nom)
            ->map(function ($group) {
                return [
                    'moyenne' => round($group->avg('note'), 2),
                    'coef_total' => $group->sum(fn($n) => $n->evaluation->coefficient),
                ];
            });
    }
}
