<?php

namespace App\Http\Controllers;

use App\Models\Eleve;
use App\Models\Professeur;
use App\Models\Classe;
use App\Models\Absence;
use App\Models\Evaluation;
use App\Models\AnneeScolaire;
use App\Models\Note;
use App\Models\EmploiDuTemps;
use App\Models\Matiere;
use App\Services\RoleBasedDataService;
use Illuminate\Http\Request;

class RoleBasedDashboardController extends Controller
{
    protected $roleDataService;

    public function __construct(RoleBasedDataService $roleDataService)
    {
        $this->roleDataService = $roleDataService;
    }

    public function index(Request $request)
    {
        $user = auth()->user();

        // Redirection selon le rôle de l'utilisateur
        if ($user->hasRole('Administrateur')) {
            return $this->adminDashboard($request);
        } elseif ($user->hasRole('Directeur')) {
            return $this->directeurDashboard($request);
        } elseif ($user->hasRole('Secretaire')) {
            return $this->secretaireDashboard($request);
        } elseif ($user->hasRole('Professeur')) {
            return $this->professeurDashboard($request);
        } elseif ($user->hasRole('Eleve')) {
            return $this->eleveDashboard($request);
        } elseif ($user->hasRole('Parent')) {
            return $this->parentDashboard($request);
        }

        // Fallback si aucun rôle reconnu
        abort(403, 'Aucun rôle valide assigné à cet utilisateur.');
    }

    /**
     * Dashboard Administrateur avec layout role-based
     */
    protected function adminDashboard(Request $request)
    {
        // Apply filters
        $filters = $request->all();

        // Get stats with filters - Admins see all data
        $eleveQuery = $this->roleDataService->getFilteredData(Eleve::class);
        $anneeScolaireId = $request->get('annee_scolaire_id');

        if ($anneeScolaireId) {
            $eleveQuery->where('annee_scolaire_id', $anneeScolaireId);
        }
        if ($classeId = $request->get('classe_id')) {
            $eleveQuery->where('classe_id', $classeId);
        }
        if ($statut = $request->get('statut')) {
            $eleveQuery->where('statut', $statut);
        }
        if ($search = $request->get('search')) {
            $eleveQuery->where(function ($q) use ($search) {
                $q->where('nom', 'LIKE', "%{$search}%")
                  ->orWhere('prenom', 'LIKE', "%{$search}%")
                  ->orWhere('matricule', 'LIKE', "%{$search}%");
            });
        }

        $stats = [
            'eleves' => $eleveQuery->count(),
            'professeurs' => $this->roleDataService->getFilteredData(Professeur::class)->count(),
            'classes' => $this->roleDataService->getFilteredData(Classe::class)->count(),
            'evaluations' => $this->roleDataService->getFilteredData(Evaluation::class)
                ->when($anneeScolaireId, fn($q) => $q->where('annee_scolaire_id', $anneeScolaireId))
                ->count(),
        ];

        // Get related data for filters
        $anneesScolaires = AnneeScolaire::orderBy('date_debut', 'desc')->get();
        $classes = $this->roleDataService->getFilteredData(Classe::class)->orderBy('nom')->get();

        // Recent evaluations
        $recentEvaluations = $this->roleDataService->getFilteredData(Evaluation::class)
            ->with(['matiere', 'classe'])
            ->when($anneeScolaireId, fn($q) => $q->where('annee_scolaire_id', $anneeScolaireId))
            ->orderBy('date_evaluation', 'desc')
            ->limit(5)
            ->get();

        // Today's absences
        $todayAbsences = $this->roleDataService->getFilteredData(Absence::class)
            ->with(['eleve', 'classe'])
            ->whereDate('date_absence', today())
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard.admin-role', compact(
            'stats',
            'anneesScolaires',
            'classes',
            'recentEvaluations',
            'todayAbsences'
        ));
    }

    /**
     * Dashboard Professeur avec layout role-based
     */
    protected function professeurDashboard(Request $request)
    {
        $user = auth()->user();
        $professeur = Professeur::where('user_id', $user->id)->first();

        if (!$professeur) {
            abort(404, 'Profil professeur non trouvé.');
        }

        // Classes du professeur - use role-based filtering
        $mesClasses = $this->roleDataService->getFilteredData(Classe::class)
            ->with('eleves')
            ->get();
        
        // Évaluations récentes - use role-based filtering
        $mesEvaluations = $this->roleDataService->getFilteredData(Evaluation::class)
            ->with(['matiere', 'classe'])
            ->orderBy('date_evaluation', 'desc')
            ->limit(10)
            ->get();

        // Absences d'aujourd'hui dans mes classes - use role-based filtering
        $absencesAujourdhui = $this->roleDataService->getFilteredData(Absence::class)
            ->with(['eleve', 'eleve.classe'])
            ->whereDate('date_absence', today())
            ->get();

        $stats = [
            'mes_classes' => $mesClasses->count(),
            'mes_evaluations' => $mesEvaluations->count(),
            'absences_aujourdhui' => $absencesAujourdhui->count(),
        ];

        return view('dashboard.professeur-role', compact(
            'stats',
            'mesClasses',
            'mesEvaluations',
            'absencesAujourdhui'
        ));
    }

    /**
     * Dashboard Élève avec layout role-based
     */
    protected function eleveDashboard(Request $request)
    {
        $user = auth()->user();
        $eleve = $this->roleDataService->getFilteredData(Eleve::class)
            ->where('user_id', $user->id)
            ->with([
                'classe',
                'notes.evaluation.matiere',
                'absences'
            ])
            ->first();

        if (!$eleve) {
            abort(404, 'Profil élève non trouvé.');
        }

        // Notes récentes - use role-based filtering
        $mesNotes = $this->roleDataService->getFilteredData(Note::class)
            ->where('eleve_id', $eleve->id)
            ->with(['evaluation.matiere'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Absences - use role-based filtering
        $mesAbsences = $this->roleDataService->getFilteredData(Absence::class)
            ->where('eleve_id', $eleve->id)
            ->orderBy('date_absence', 'desc')
            ->limit(10)
            ->get();

        // Moyenne générale (si disponible)
        $moyenneGenerale = $mesNotes->avg('note');

        // Emploi du temps d'aujourd'hui - use role-based filtering
        $today = now()->format('l'); // Jour de la semaine en anglais
        $joursFranais = [
            'Monday' => 'lundi',
            'Tuesday' => 'mardi',
            'Wednesday' => 'mercredi',
            'Thursday' => 'jeudi',
            'Friday' => 'vendredi',
            'Saturday' => 'samedi',
            'Sunday' => 'dimanche'
        ];
        $jourFrançais = $joursFranais[$today];

        $emploiDuTempsAujourdhui = $this->roleDataService->getFilteredData(EmploiDuTemps::class)
            ->where('classe_id', $eleve->classe_id)
            ->where('jour', $jourFrançais)
            ->with(['matiere', 'professeur'])
            ->orderBy('numero_seance')
            ->limit(5)
            ->get();

        // Prochaines évaluations (cette semaine et la suivante)
        $aujourdhui = now();
        $finSemaine = $aujourdhui->copy()->endOfWeek();
        
        $prochainesEvaluations = $this->roleDataService->getFilteredData(Evaluation::class)
            ->whereHas('notes', function($query) use ($eleve) {
                $query->where('eleve_id', $eleve->id);
            })
            ->with(['matiere', 'classe'])
            ->whereBetween('date_evaluation', [$aujourdhui, $finSemaine->copy()->addWeek()])
            ->orderBy('date_evaluation')
            ->limit(5)
            ->get();

        // Messages récents de l'élève
        $userConversations = $user->conversations()
            ->with(['messages' => function($query) {
                $query->latest()->limit(3);
            }])
            ->get();

        $messagesRecents = collect();
        foreach ($userConversations as $conversation) {
            foreach ($conversation->messages as $message) {
                $messagesRecents->push([
                    'conversation' => $conversation,
                    'message' => $message,
                    'sender' => $message->sender
                ]);
            }
        }
        $messagesRecents = $messagesRecents->sortByDesc('message.created_at')->take(5);

        // Statistiques enrichies
        $stats = [
            'moyenne_generale' => round($moyenneGenerale ?? 0, 2),
            'total_absences' => $mesAbsences->count(),
            'absences_non_justifiees' => $mesAbsences->where('est_justifie', false)->count(),
            'evaluations_a_venir' => $prochainesEvaluations->count(),
        ];

        return view('dashboard.eleve-role', compact(
            'eleve',
            'stats',
            'mesNotes',
            'mesAbsences',
            'emploiDuTempsAujourdhui',
            'prochainesEvaluations',
            'messagesRecents'
        ));
    }

    /**
     * Dashboard Parent avec layout role-based
     */
    protected function parentDashboard(Request $request)
    {
        $user = auth()->user();
        
        // Récupérer les enfants du parent via the pivot table
        $mesEnfants = $this->roleDataService->getFilteredData(Eleve::class)
            ->whereHas('parents', function($query) use ($user) {
                $query->where('parent_id', $user->parent->id);
            })
            ->with(['classe', 'notes', 'absences'])
            ->get();

        if ($mesEnfants->isEmpty()) {
            abort(404, 'Aucun élève associé à ce parent.');
        }

        // Statistiques par enfant
        $enfantsStats = $mesEnfants->map(function ($enfant) {
            return [
                'eleve' => $enfant,
                'moyenne' => round($enfant->notes()->avg('note') ?? 0, 2),
                'absences' => $enfant->absences()->count(),
                'absences_non_justifiees' => $enfant->absences()->where('est_justifie', false)->count(),
            ];
        });

        return view('dashboard.parent-role', compact('mesEnfants', 'enfantsStats'));
    }

    /**
     * Dashboard Directeur avec layout role-based
     */
    protected function directeurDashboard(Request $request)
    {
        // Même logique que Admin (sans gestion utilisateurs)
        return $this->adminDashboard($request);
    }

    /**
     * Dashboard Secrétaire avec layout role-based
     */
    protected function secretaireDashboard(Request $request)
    {
        $anneeScolaireId = $request->get('annee_scolaire_id');
        
        $stats = [
            'eleves' => $this->roleDataService->getFilteredData(Eleve::class)
                ->when($anneeScolaireId, fn($q) => $q->where('annee_scolaire_id', $anneeScolaireId))
                ->count(),
            'professeurs' => $this->roleDataService->getFilteredData(Professeur::class)->count(),
            'classes' => $this->roleDataService->getFilteredData(Classe::class)->count(),
        ];

        $anneesScolaires = AnneeScolaire::orderBy('date_debut', 'desc')->get();

        return view('dashboard.secretaire-role', compact('stats', 'anneesScolaires'));
    }

    public function stats(Request $request)
    {
        $anneeScolaireId = $request->get('annee_scolaire_id');

        return response()->json([
            'eleves' => $this->roleDataService->getFilteredData(Eleve::class)
                ->when($anneeScolaireId, fn($q) => $q->where('annee_scolaire_id', $anneeScolaireId))
                ->count(),
            'professeurs' => $this->roleDataService->getFilteredData(Professeur::class)->count(),
            'classes' => $this->roleDataService->getFilteredData(Classe::class)->count(),
            'evaluations' => $this->roleDataService->getFilteredData(Evaluation::class)
                ->when($anneeScolaireId, fn($q) => $q->where('annee_scolaire_id', $anneeScolaireId))
                ->count(),
            'absences_today' => $this->roleDataService->getFilteredData(Absence::class)
                ->whereDate('date_absence', today())
                ->count(),
        ]);
    }
}