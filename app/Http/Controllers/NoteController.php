<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Eleve;
use App\Models\Matiere;
use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Professeur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\NotesExport;
use App\Imports\NotesImport;

class NoteController extends Controller
{
    use AuthorizesRequests;
    public function index(Request $request)
    {
        $user = auth()->user();

        // Vérifier le rôle
        if ($user->hasRole('Eleve')) {
            $eleve = Eleve::where('user_id', $user->id)->first();
            if (!$eleve) {
                abort(404, 'Profil élève non trouvé.');
            }
            $eleveId = $eleve->id;
            $query = Note::where('eleve_id', $eleveId)
                ->with(['evaluation.matiere', 'evaluation']);

        } elseif ($user->hasRole('Parent')) {
            // Pour parent, on pourrait permettre de voir les notes d'un enfant spécifique
            $eleveId = $request->get('eleve_id');
            if (!$eleveId) {
                abort(400, 'Veuillez spécifier un élève.');
            }
            // Vérifier que l'élève appartient au parent
            $eleve = Eleve::where('id', $eleveId)->where('parent_id', $user->parent->id)->first();
            if (!$eleve) {
                abort(403, 'Accès non autorisé.');
            }
            $query = Note::where('eleve_id', $eleveId)
                ->with(['evaluation.matiere', 'evaluation']);

        } elseif ($user->hasRole('Professeur')) {
            // Pour les professeurs - gestion des notes par matière et classe
            
            $professeur = Professeur::where('user_id', $user->id)->first();
            if (!$professeur) {
                abort(404, 'Profil professeur non trouvé.');
            }

            // Teachers can only see notes for their own evaluations
            $query = Note::with(['evaluation.matiere', 'evaluation.classe', 'eleve'])
                ->whereHas('evaluation', function($q) use ($professeur) {
                    $q->where('professeur_id', $professeur->id);
                });

        } else {
            // Pour admin, directeur, secrétaire - accès complet
            Gate::authorize('view-notes');
            $query = Note::with(['evaluation.matiere', 'evaluation.classe', 'eleve']);
        }

        // Filtres avancés
        if ($request->filled('matiere_id')) {
            $query->whereHas('evaluation', function($q) use ($request) {
                $q->where('matiere_id', $request->matiere_id);
            });
        }

        if ($request->filled('classe_id')) {
            $query->whereHas('evaluation', function($q) use ($request) {
                $q->where('classe_id', $request->classe_id);
            });
        }

        if ($request->filled('eleve_id')) {
            $query->where('eleve_id', $request->eleve_id);
        }

        if ($request->filled('annee_scolaire_id')) {
            $query->whereHas('evaluation', function($q) use ($request) {
                $q->where('annee_scolaire_id', $request->annee_scolaire_id);
            });
        }

        if ($request->filled('periode')) {
            $query->whereHas('evaluation', function($q) use ($request) {
                $q->where('periode', $request->periode);
            });
        }

        // Note: niveau field doesn't exist in classes table, removing this filter
        // if ($request->filled('niveau')) {
        //     $query->whereHas('evaluation.classe', function($q) use ($request) {
        //         $q->where('niveau', $request->niveau);
        //     });
        // }

        // Recherche par nom d'élève
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->whereHas('eleve', function($q) use ($searchTerm) {
                $q->where('nom', 'like', '%' . $searchTerm . '%')
                  ->orWhere('prenom', 'like', '%' . $searchTerm . '%')
                  ->orWhere('matricule', 'like', '%' . $searchTerm . '%');
            });
        }

        // Tri et pagination
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        $notes = $query->orderBy($sortBy, $sortOrder)->paginate($request->get('per_page', 20));

        // Données pour les filtres
        $matieres = Matiere::orderBy('nom')->get();
        $classes = Classe::orderBy('nom')->get();
        $annees = AnneeScolaire::orderBy('date_debut', 'desc')->get();
        $eleves = Eleve::orderBy('nom')->orderBy('prenom')->get();
        // Note: niveau field doesn't exist in classes table, so we don't fetch it

        return view('notes.index', compact('notes', 'matieres', 'classes', 'annees', 'eleves'));
    }

    /**
     * Show form for bulk note entry
     */
    public function createBulk(Request $request)
    {
        $user = auth()->user();
         
        // Use policy for authorization
        $this->authorize('create', Note::class);
         
        $professeur = Professeur::where('user_id', $user->id)->first();
         
        if ($user->hasRole('Professeur')) {
            if (!$professeur) {
                abort(404, 'Profil professeur non trouvé.');
            }
             
            // Teachers can only see their assigned subjects
            $matieres = $professeur->matieres()->orderBy('nom')->get();
             
            // If no subjects assigned, show message
            if ($matieres->isEmpty()) {
                return back()->with('error', 'Aucune matière assignée à ce professeur.');
            }
             
            // Teachers can only see their assigned classes
            $classes = $professeur->classes()->orderBy('nom')->get();
             
            if ($classes->isEmpty()) {
                return back()->with('error', 'Aucune classe assignée à ce professeur.');
            }
        } else {
            // Admin/director can see all
            $matieres = Matiere::orderBy('nom')->get();
            $classes = Classe::orderBy('nom')->get();
        }
         
        $annees = AnneeScolaire::orderBy('date_debut', 'desc')->get();
        
        // Initialize variables for statistics section
        $eleves = collect();
        $existingNotes = collect();
        
        // If form is submitted with parameters, fetch the required data
        if ($request->has(['matiere_id', 'classe_id', 'annee_scolaire_id'])) {
            // Find or create evaluation
            $evaluation = \App\Models\Evaluation::firstOrCreate(
                [
                    'titre' => 'Évaluation - ' . $matieres->firstWhere('id', $request->matiere_id)->libelle . ' - ' . $classes->firstWhere('id', $request->classe_id)->nom,
                    'matiere_id' => $request->matiere_id,
                    'classe_id' => $request->classe_id,
                    'annee_scolaire_id' => $request->annee_scolaire_id,
                    'professeur_id' => $professeur->id,
                ],
                [
                    'type' => 'controle',
                    'date_evaluation' => now(),
                    'coefficient' => 1,
                    'max_note' => 20,
                    'periode' => 'semestre1',
                    'description' => 'Évaluation créée pour saisie des notes',
                ]
            );
            
            // Get students for this class
            $eleves = \App\Models\Eleve::where('classe_id', $request->classe_id)
                ->orderBy('nom')->orderBy('prenom')->get();
            
            // Get existing notes for this evaluation
            $existingNotes = \App\Models\Note::where('evaluation_id', $evaluation->id)
                ->pluck('valeur', 'eleve_id');
        }
        
        return view('notes.bulk-create', compact('matieres', 'classes', 'annees', 'eleves', 'existingNotes'));
    }

    /**
     * Store bulk notes
     */
    public function storeBulk(Request $request)
    {
        $user = auth()->user();
        
        $request->validate([
            'evaluation_id' => 'required|exists:evaluations,id',
            'notes' => 'required|array',
            'notes.*' => 'nullable|numeric|min:0|max:20',
        ], [
            'evaluation_id.required' => 'L\'évaluation est obligatoire',
            'evaluation_id.exists' => 'Évaluation non valide',
            'notes.required' => 'Aucune note fournie',
            'notes.*.numeric' => 'La note doit être un nombre',
            'notes.*.min' => 'La note ne peut pas être inférieure à 0',
            'notes.*.max' => 'La note ne peut pas dépasser 20',
        ]);

        // Get the evaluation to check teacher ownership
        $evaluation = \App\Models\Evaluation::find($request->evaluation_id);
        
        if (!$evaluation) {
            return back()->with('error', 'Évaluation non trouvée')->withInput();
        }
        
        // Check if teacher owns this evaluation
        if ($user->hasRole('Professeur')) {
            $professeur = Professeur::where('user_id', $user->id)->first();
            if ($evaluation->professeur_id !== $professeur->id) {
                return back()->with('error', 'Vous n\'êtes pas autorisé à modifier les notes de cette évaluation.')->withInput();
            }
        }

        // Use policy for authorization
        try {
            $this->authorize('createForEvaluation', [$evaluation->id]);
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return back()->with('error', 'Accès non autorisé: ' . $e->getMessage())->withInput();
        }

        $successCount = 0;
        $errorCount = 0;
        $errors = [];

        foreach ($request->notes as $eleveId => $noteValue) {
            try {
                // Check if student exists and belongs to the evaluation's class
                $eleve = \App\Models\Eleve::find($eleveId);
                if (!$eleve) {
                    $errors[] = "Élève ID $eleveId non trouvé";
                    $errorCount++;
                    continue;
                }
                
                // Check if student belongs to the evaluation's class
                if ($eleve->classe_id != $evaluation->classe_id) {
                    $errors[] = "L'élève $eleve->nom $eleve->prenom ne fait pas partie de la classe de cette évaluation";
                    $errorCount++;
                    continue;
                }

                Note::updateOrCreate(
                    ['evaluation_id' => $request->evaluation_id, 'eleve_id' => $eleveId],
                    ['valeur' => $noteValue]
                );
                $successCount++;
            } catch (\Exception $e) {
                $errors[] = "Erreur pour l'élève ID $eleveId: " . $e->getMessage();
                $errorCount++;
            }
        }

        $message = 'Notes enregistrées avec succès: ' . $successCount . ' notes traitées';
        if ($errorCount > 0) {
            $message .= ', ' . $errorCount . ' erreurs';
            return back()->with('warning', $message)->with('errors', $errors)->withInput();
        }

        return redirect()->route('notes.index')->with('success', $message);
    }

    /**
     * Export notes to Excel
     */
    public function export(Request $request)
    {
        $user = auth()->user();
        
        // Use policy for authorization
        $this->authorize('viewAny', Note::class);
        
        // Teachers can only export notes for their own evaluations
        if ($user->hasRole('Professeur')) {
            $professeur = Professeur::where('user_id', $user->id)->first();
            
            // Check if the teacher is authorized for this subject and class
            if ($request->matiere_id) {
                $matiere = Matiere::find($request->matiere_id);
                $hasMatiere = $professeur->matieres()->where('matiere_id', $matiere->id)->exists();
                
                if (!$hasMatiere) {
                    abort(403, 'Vous n\'êtes pas autorisé à exporter des notes pour cette matière.');
                }
            }
            
            if ($request->classe_id) {
                $classe = Classe::find($request->classe_id);
                $hasClasse = $professeur->classes()->where('classe_id', $classe->id)->exists();
                
                if (!$hasClasse) {
                    abort(403, 'Vous n\'êtes pas autorisé à exporter des notes pour cette classe.');
                }
            }
        }

        return Excel::download(new NotesExport(
            $request->matiere_id,
            $request->classe_id,
            $request->annee_scolaire_id,
            $request->periode
        ), 'notes-export.xlsx');
    }

    /**
     * Show import form
     */
    public function showImportForm()
    {
        $user = auth()->user();
        
        // Use policy for authorization
        $this->authorize('create', Note::class);
        
        if ($user->hasRole('Professeur')) {
            $professeur = Professeur::where('user_id', $user->id)->first();
            
            // Teachers can only see their assigned subjects
            $matieres = $professeur->matieres()->orderBy('nom')->get();
            
            if ($matieres->isEmpty()) {
                return back()->with('error', 'Aucune matière assignée à ce professeur.');
            }
            
            // Teachers can only see their assigned classes
            $classes = $professeur->classes()->orderBy('nom')->get();
            
            if ($classes->isEmpty()) {
                return back()->with('error', 'Aucune classe assignée à ce professeur.');
            }
        } else {
            // Admin/director can see all
            $matieres = Matiere::all();
            $classes = Classe::all();
        }
        
        $annees = AnneeScolaire::all();
        
        return view('notes.import', compact('matieres', 'classes', 'annees'));
    }

    /**
     * Import notes from Excel
     */
    public function import(Request $request)
    {
        $user = auth()->user();
        
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv',
            'matiere_id' => 'required|exists:matieres,id',
            'classe_id' => 'required|exists:classes,id',
            'annee_scolaire_id' => 'required|exists:annee_scolaires,id',
        ]);

        // Teachers can only import notes for their own evaluations
        if ($user->hasRole('Professeur')) {
            $professeur = Professeur::where('user_id', $user->id)->first();
            
            // Check if the teacher is authorized for this subject and class
            $matiere = Matiere::find($request->matiere_id);
            $classe = Classe::find($request->classe_id);
            
            $hasMatiere = $professeur->matieres()->where('matiere_id', $matiere->id)->exists();
            $hasClasse = $professeur->classes()->where('classe_id', $classe->id)->exists();
            
            if (!$hasMatiere || !$hasClasse) {
                abort(403, 'Vous n\'êtes pas autorisé à importer des notes pour cette matière ou classe.');
            }
        }

        // Use policy for authorization
        $this->authorize('create', Note::class);

        try {
            Excel::import(new NotesImport(
                $request->matiere_id,
                $request->classe_id,
                $request->annee_scolaire_id,
                auth()->id()
            ), $request->file('file'));

            return redirect()->route('notes.index')->with('success', 'Notes importées avec succès');
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de l\'import: ' . $e->getMessage());
        }
    }

    /**
     * Show statistics dashboard
     */
    public function statistics(Request $request)
    {
        $user = auth()->user();
        
        // Use policy for authorization
        $this->authorize('viewAny', Note::class);
        
        if ($user->hasRole('Professeur')) {
            $professeur = Professeur::where('user_id', $user->id)->first();
            
            // Teachers can only see statistics for their own evaluations
            $query = Note::whereHas('evaluation', function($q) use ($professeur) {
                $q->where('professeur_id', $professeur->id);
            });
        } else {
            $query = Note::query();
        }

        // Apply filters
        if ($request->filled('matiere_id')) {
            $query->whereHas('evaluation', function($q) use ($request) {
                $q->where('matiere_id', $request->matiere_id);
            });
        }

        if ($request->filled('classe_id')) {
            $query->whereHas('evaluation', function($q) use ($request) {
                $q->where('classe_id', $request->classe_id);
            });
        }

        if ($request->filled('annee_scolaire_id')) {
            $query->whereHas('evaluation', function($q) use ($request) {
                $q->where('annee_scolaire_id', $request->annee_scolaire_id);
            });
        }

        $notes = $query->with(['evaluation.matiere', 'evaluation.classe', 'eleve'])->get();
        
        // Calculate statistics
        $stats = [
            'total_notes' => $notes->count(),
            'moyenne_generale' => $notes->avg('note'),
            'notes_by_range' => [
                'excellent' => $notes->where('note', '>=', 16)->count(),
                'bien' => $notes->whereBetween('note', [12, 15.9])->count(),
                'moyen' => $notes->whereBetween('note', [10, 11.9])->count(),
                'faible' => $notes->where('note', '<', 10)->count(),
            ],
            'moyenne_by_matiere' => $notes->groupBy('evaluation.matiere.nom')->map->avg('note'),
            'moyenne_by_classe' => $notes->groupBy('evaluation.classe.nom')->map->avg('note'),
        ];

        $matieres = Matiere::all();
        $classes = Classe::all();
        $annees = AnneeScolaire::all();

        return view('notes.statistics', compact('stats', 'matieres', 'classes', 'annees'));
    }
}