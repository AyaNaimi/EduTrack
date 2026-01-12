<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use App\Models\Note;
use App\Models\Matiere;
use App\Models\Professeur;
use App\Models\Classe;
use App\Models\AnneeScolaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\EvaluationsExport;

class EvaluationController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        if ($user->hasRole('Eleve')) {
            // Pour les élèves, afficher seulement les évaluations de leur classe
            $eleve = \App\Models\Eleve::where('user_id', $user->id)->first();
            if (!$eleve) {
                abort(404, 'Profil élève non trouvé.');
            }
            $query = Evaluation::where('classe_id', $eleve->classe_id)
                ->with(['matiere', 'professeur.user', 'classe']);
        } else {
            $user = auth()->user();
            
            // Use policy for authorization
            $this->authorize('viewAny', Evaluation::class);

            $matiereId = $request->get('matiere_id');
            $classeId = $request->get('classe_id');
            $anneeId = $request->get('annee_scolaire_id');
            $periode = $request->get('periode');

            $query = Evaluation::with(['matiere', 'professeur.user', 'classe']);

            // Teachers can only see their own evaluations
            if ($user->hasRole('Professeur')) {
                $professeur = Professeur::where('user_id', $user->id)->first();
                $query->where('professeur_id', $professeur->id);
            }

            if ($matiereId) {
                $query->where('matiere_id', $matiereId);
            }
            if ($classeId) {
                $query->where('classe_id', $classeId);
            }
            if ($anneeId) {
                $query->where('annee_scolaire_id', $anneeId);
            }
            if ($periode) {
                $query->where('periode', $periode);
            }
        }

        $evaluations = $query->orderBy('date_evaluation', 'desc')->paginate(10);

        $matieres = Matiere::all();
        $classes = Classe::all();
        $annees = AnneeScolaire::all();

        return view('evaluations.index', compact('evaluations', 'matieres', 'classes', 'annees', 'matiereId', 'classeId', 'anneeId', 'periode'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = auth()->user();
        
        // Use policy for authorization
        $this->authorize('create', Evaluation::class);
        
        if ($user->hasRole('Professeur')) {
            $professeur = Professeur::where('user_id', $user->id)->first();
            
            // Teachers can only create evaluations for their assigned subjects
            $matieres = $professeur->matieres()->orderBy('nom')->get();
            
            if ($matieres->isEmpty()) {
                return back()->with('error', 'Aucune matière assignée à ce professeur.');
            }
            
            // Teachers can only create evaluations for their assigned classes
            $classes = $professeur->classes()->orderBy('nom')->get();
            
            if ($classes->isEmpty()) {
                return back()->with('error', 'Aucune classe assignée à ce professeur.');
            }
            
            // Teachers can only assign themselves
            $professeurs = collect([$professeur]);
        } else {
            // Admin/director can see all
            $matieres = Matiere::all();
            $professeurs = Professeur::with('user')->get();
            $classes = Classe::all();
        }
        
        $annees = AnneeScolaire::all();
        return view('evaluations.create', compact('matieres', 'professeurs', 'classes', 'annees'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = auth()->user();
        
        // Use policy for authorization
        $this->authorize('create', Evaluation::class);
        
        $request->validate([
            'titre' => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
            'matiere_id' => 'required|exists:matieres,id',
            'classe_id' => 'required|exists:classes,id',
            'annee_scolaire_id' => 'required|exists:annee_scolaires,id',
            'professeur_id' => 'nullable|exists:professeurs,id',
            'type' => 'required|in:controle,examen,tp,projet,oral,devoir,composition,interrogation',
            'date_evaluation' => 'required|date',
            'coefficient' => 'required|numeric|min:0',
            'max_note' => 'nullable|numeric|min:0',
            'periode' => 'nullable|in:semestre1,semestre2,trimestre1,trimestre2,trimestre3,annuel',
        ]);

        // Teachers can only create evaluations for themselves
        if ($user->hasRole('Professeur')) {
            $professeur = Professeur::where('user_id', $user->id)->first();
            $request->merge(['professeur_id' => $professeur->id]);
        }

        Evaluation::create($request->all());

        return redirect()->route('evaluations.index')->with('success', 'Évaluation ajoutée avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(Evaluation $evaluation)
    {
        $user = auth()->user();

        if ($user->hasRole('Eleve')) {
            // Vérifier que l'évaluation est pour la classe de l'élève
            $eleve = \App\Models\Eleve::where('user_id', $user->id)->first();
            if (!$eleve || $evaluation->classe_id !== $eleve->classe_id) {
                abort(403, 'Accès non autorisé');
            }
        } else {
            // Use policy for authorization
            $this->authorize('view', $evaluation);
            
            // Teachers can only view their own evaluations
            if ($user->hasRole('Professeur')) {
                $professeur = Professeur::where('user_id', $user->id)->first();
                
                if ($evaluation->professeur_id !== $professeur->id) {
                    abort(403, 'Vous n\'êtes pas autorisé à voir cette évaluation.');
                }
            }
        }

        $evaluation->load(['matiere', 'classe.eleves', 'professeur.user', 'notes.eleve']);
        return view('evaluations.show', compact('evaluation'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Evaluation $evaluation)
    {
        $user = auth()->user();
        
        // Use policy for authorization
        $this->authorize('update', $evaluation);
        
        if ($user->hasRole('Professeur')) {
            $professeur = Professeur::where('user_id', $user->id)->first();
            
            // Teachers can only edit their own evaluations
            if ($evaluation->professeur_id !== $professeur->id) {
                abort(403, 'Vous n\'êtes pas autorisé à modifier cette évaluation.');
            }
            
            // Teachers can only see their assigned subjects
            $matieres = $professeur->matieres()->orderBy('nom')->get();
            
            // Teachers can only see their assigned classes
            $classes = $professeur->classes()->orderBy('nom')->get();
            
            // Teachers can only assign themselves
            $professeurs = collect([$professeur]);
        } else {
            // Admin/director can see all
            $matieres = Matiere::all();
            $professeurs = Professeur::with('user')->get();
            $classes = Classe::all();
        }
        
        $annees = AnneeScolaire::all();
        return view('evaluations.edit', compact('evaluation', 'matieres', 'professeurs', 'classes', 'annees'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Evaluation $evaluation)
    {
        $user = auth()->user();
        
        // Use policy for authorization
        $this->authorize('update', $evaluation);
        
        $request->validate([
            'titre' => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
            'matiere_id' => 'required|exists:matieres,id',
            'professeur_id' => 'required|exists:professeurs,id',
            'classe_id' => 'required|exists:classes,id',
            'annee_scolaire_id' => 'required|exists:annee_scolaires,id',
            'type' => 'required|in:controle,examen,tp,projet,oral,devoir',
            'date_evaluation' => 'required|date',
            'coefficient' => 'required|numeric|min:0',
            'max_note' => 'required|numeric|min:0',
            'periode' => 'required|in:semestre1,semestre2,trimestre1,trimestre2,trimestre3,annuel',
        ]);

        // Teachers can only update their own evaluations
        if ($user->hasRole('Professeur')) {
            $professeur = Professeur::where('user_id', $user->id)->first();
            
            // Ensure teacher can't change the professeur_id to someone else
            $request->merge(['professeur_id' => $professeur->id]);
            
            if ($evaluation->professeur_id !== $professeur->id) {
                abort(403, 'Vous n\'êtes pas autorisé à modifier cette évaluation.');
            }
        }

        $evaluation->update($request->all());

        return redirect()->route('evaluations.index')->with('success', 'Évaluation modifiée avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Evaluation $evaluation)
    {
        $user = auth()->user();
        
        // Use policy for authorization
        $this->authorize('delete', $evaluation);
        
        // Teachers can only delete their own evaluations
        if ($user->hasRole('Professeur')) {
            $professeur = Professeur::where('user_id', $user->id)->first();
            
            if ($evaluation->professeur_id !== $professeur->id) {
                abort(403, 'Vous n\'êtes pas autorisé à supprimer cette évaluation.');
            }
        }

        $evaluation->delete();

        return redirect()->route('evaluations.index')->with('success', 'Évaluation supprimée avec succès');
    }

    /**
     * Show the form for entering notes.
     */
    public function saisirNotes(Evaluation $evaluation)
    {
        $user = auth()->user();
        
        // Use policy for authorization
        $this->authorize('saisirNotes', $evaluation);
        
        // Teachers can only enter notes for their own evaluations
        if ($user->hasRole('Professeur')) {
            $professeur = Professeur::where('user_id', $user->id)->first();
            
            if ($evaluation->professeur_id !== $professeur->id) {
                abort(403, 'Vous n\'êtes pas autorisé à saisir des notes pour cette évaluation.');
            }
        }

        $evaluation->load(['classe.eleves', 'notes']);
        return view('evaluations.saisir_notes', compact('evaluation'));
    }

    /**
     * Store notes for an evaluation.
     */
    public function storeNotes(Request $request, Evaluation $evaluation)
    {
        $user = auth()->user();
        
        // Use policy for authorization
        $this->authorize('saisirNotes', $evaluation);
        
        // Teachers can only enter notes for their own evaluations
        if ($user->hasRole('Professeur')) {
            $professeur = Professeur::where('user_id', $user->id)->first();
            
            if ($evaluation->professeur_id !== $professeur->id) {
                abort(403, 'Vous n\'êtes pas autorisé à saisir des notes pour cette évaluation.');
            }
        }

        $request->validate([
            'notes' => 'array',
            'notes.*' => 'nullable|numeric|min:0|max:' . $evaluation->max_note,
            'commentaires' => 'array',
            'commentaires.*' => 'nullable|string|max:255',
        ]);

        $notesData = $request->input('notes', []);
        $commentairesData = $request->input('commentaires', []);

        foreach ($evaluation->classe->eleves as $eleve) {
            $noteVal = $notesData[$eleve->id] ?? null;
            $commentaireVal = $commentairesData[$eleve->id] ?? null;

            Note::updateOrCreate(
                [
                    'evaluation_id' => $evaluation->id,
                    'eleve_id' => $eleve->id,
                ],
                [
                    'valeur' => $noteVal,
                    'observation' => $commentaireVal,
                ]
            );
        }

        return redirect()->route('evaluations.show', $evaluation)->with('success', 'Notes enregistrées avec succès');
    }

    /**
     * Export evaluations to Excel
     */
    public function export(Request $request)
    {
        $user = auth()->user();
        
        // Use policy for authorization
        $this->authorize('viewAny', Evaluation::class);
        
        $matiereId = $request->get('matiere_id');
        $classeId = $request->get('classe_id');
        $anneeId = $request->get('annee_scolaire_id');
        
        // Teachers can only export their own evaluations
        if ($user->hasRole('Professeur')) {
            $professeur = Professeur::where('user_id', $user->id)->first();
            
            // Check if the teacher is authorized for this subject and class
            if ($matiereId) {
                $matiere = Matiere::find($matiereId);
                $hasMatiere = $professeur->matieres()->where('matiere_id', $matiere->id)->exists();
                
                if (!$hasMatiere) {
                    abort(403, 'Vous n\'êtes pas autorisé à exporter des évaluations pour cette matière.');
                }
            }
            
            if ($classeId) {
                $classe = Classe::find($classeId);
                $hasClasse = $professeur->classes()->where('classe_id', $classe->id)->exists();
                
                if (!$hasClasse) {
                    abort(403, 'Vous n\'êtes pas autorisé à exporter des évaluations pour cette classe.');
                }
            }
        }
        
        $filename = 'evaluations';
        if ($classeId) {
            $classe = Classe::find($classeId);
            $filename .= '-' . ($classe ? $classe->nom : 'classe');
        }
        $filename .= '.xlsx';
        
        return Excel::download(new EvaluationsExport($anneeId, $matiereId, $classeId), $filename);
    }
}
