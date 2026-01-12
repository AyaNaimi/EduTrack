<?php

namespace App\Http\Controllers;

use App\Models\Bulletin;
use App\Models\Eleve;
use App\Models\AnneeScolaire;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BulletinsExport;

class BulletinController extends Controller
{
    public function index(Request $request)
    {
        $eleveId = $request->get('eleve_id');
        $anneeId = $request->get('annee_scolaire_id');
        $periode = $request->get('periode');
        
        $query = Bulletin::with(['eleve.classe', 'anneeScolaire']);
        
        // Filtrage selon le rôle
        if (auth()->user()->hasRole('Eleve')) {
            $eleve = Eleve::where('user_id', auth()->id())->first();
            if ($eleve) {
                $query->where('eleve_id', $eleve->id);
            }
        } elseif (auth()->user()->hasRole('Parent')) {
            $eleves = Eleve::where('parent_id', auth()->user()->parent->id)->pluck('id');
            $query->whereIn('eleve_id', $eleves);
        } else {
            // Admin, Directeur, etc. peuvent voir tous ou filtrer
            if ($eleveId) {
                $query->where('eleve_id', $eleveId);
            }
        }
        
        // Ensure only bulletins with valid student associations are displayed
        $query->whereHas('eleve', function($q) {
            $q->whereNotNull('id');
        });
        
        if ($anneeId) {
            $query->where('annee_scolaire_id', $anneeId);
        }
        if ($periode) {
            $query->where('periode', $periode);
        }
        
        $bulletins = $query->paginate(10);
        
        $eleves = Eleve::with('classe')->get();
        $annees = AnneeScolaire::orderBy('date_debut', 'desc')->get();
        
        return view('bulletins.index', compact('bulletins', 'eleves', 'annees', 'eleveId', 'anneeId', 'periode'));
    }

    public function create()
    {
        $this->authorize('create', Bulletin::class);
        
        $eleves = Eleve::with('classe')->get();
        $anneeScolaires = AnneeScolaire::orderBy('date_debut', 'desc')->get();
        return view('bulletins.create', compact('eleves', 'anneeScolaires'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'eleve_id' => 'required|exists:eleves,id',
            'annee_scolaire_id' => 'required|exists:annee_scolaires,id',
            'periode' => 'required|in:semestre1,semestre2,trimestre1,trimestre2,trimestre3,annuel',
            'moyenne_generale' => 'required|numeric|min:0|max:20',
            'rang' => 'nullable|integer|min:1',
            'total_eleves' => 'nullable|integer|min:1',
            'total_absences' => 'nullable|integer|min:0',
            'total_retards' => 'nullable|integer|min:0',
            'appreciation' => 'nullable|string|max:500',
            'decision' => 'nullable|string|max:100',
        ]);

        Bulletin::create($request->all());

        return redirect()->route('bulletins.index')->with('success', 'Bulletin ajouté avec succès');
    }

    public function show(Bulletin $bulletin)
    {
        // Vérifier les droits d'accès
        if (auth()->user()->hasRole('Eleve')) {
            $eleve = \App\Models\Eleve::where('user_id', auth()->id())->first();
            if (!$eleve || $bulletin->eleve_id !== $eleve->id) {
                abort(403, 'Accès non autorisé');
            }
        }

        if (auth()->user()->hasRole('Parent')) {
            $eleves = \App\Models\Eleve::where('parent_id', auth()->user()->parent->id)->pluck('id');
            if (!in_array($bulletin->eleve_id, $eleves->toArray())) {
                abort(403, 'Accès non autorisé');
            }
        }

        $bulletin->load(['eleve.classe', 'anneeScolaire']);

        $notes = \App\Models\Note::where('eleve_id', $bulletin->eleve_id)
            ->whereHas('evaluation', function($q) use ($bulletin) {
                $q->where('annee_scolaire_id', $bulletin->annee_scolaire_id)
                  ->where('periode', $bulletin->periode);
            })
            ->with(['evaluation.matiere'])
            ->get();

        $matieres = $notes->groupBy('evaluation.matiere_id')->map(function($matiereNotes) {
            $matiere = $matiereNotes->first()->evaluation->matiere;
            $totalCoef = 0;
            $totalPoints = 0;

            foreach ($matiereNotes as $note) {
                $coef = $note->evaluation->coefficient;
                $totalCoef += $coef;
                $totalPoints += ($note->note / $note->evaluation->max_note * 20) * $coef;
            }

            return [
                'matiere' => $matiere,
                'moyenne' => $totalCoef > 0 ? $totalPoints / $totalCoef : 0,
                'coef' => $totalCoef,
                'notes' => $matiereNotes
            ];
        });

        return view('bulletins.show', compact('bulletin', 'matieres'));
    }

    public function edit(Bulletin $bulletin)
    {
        $this->authorize('update', $bulletin);
        
        $eleves = Eleve::with('classe')->get();
        $anneeScolaires = AnneeScolaire::orderBy('date_debut', 'desc')->get();
        return view('bulletins.edit', compact('bulletin', 'eleves', 'anneeScolaires'));
    }

    public function update(Request $request, Bulletin $bulletin)
    {
        $request->validate([
            'eleve_id' => 'required|exists:eleves,id',
            'annee_scolaire_id' => 'required|exists:annee_scolaires,id',
            'periode' => 'required|in:semestre1,semestre2,trimestre1,trimestre2,trimestre3,annuel',
            'moyenne_generale' => 'required|numeric|min:0|max:20',
            'rang' => 'nullable|integer|min:1',
            'total_eleves' => 'nullable|integer|min:1',
            'total_absences' => 'nullable|integer|min:0',
            'total_retards' => 'nullable|integer|min:0',
            'appreciation' => 'nullable|string|max:500',
            'decision' => 'nullable|string|max:100',
        ]);

        $bulletin->update($request->all());

        return redirect()->route('bulletins.index')->with('success', 'Bulletin modifié avec succès');
    }

    public function destroy(Bulletin $bulletin)
    {
        $this->authorize('delete', $bulletin);
        
        $bulletin->delete();

        return redirect()->route('bulletins.index')->with('success', 'Bulletin supprimé avec succès');
    }

    /**
     * Export bulletins to Excel
     */
    public function export(Request $request)
    {
        $this->authorize('export', Bulletin::class);
        
        $eleveId = $request->get('eleve_id');
        $anneeId = $request->get('annee_scolaire_id');
        $periode = $request->get('periode');
         
        $filename = 'bulletins';
        if ($periode) {
            $filename .= '-' . $periode;
        }
        $filename .= '.xlsx';
         
        return Excel::download(new BulletinsExport($anneeId, $eleveId, $periode), $filename);
    }

    /**
     * Show form to generate bulletins
     */
    public function generateForm()
    {
        // Professors can only see their own classes
        if (auth()->user()->hasRole('Professeur')) {
            $professeur = \App\Models\Professeur::where('user_id', auth()->id())->first();
            if ($professeur) {
                $classes = $professeur->classes()->with('eleves')->get();
            } else {
                $classes = collect();
            }
        } else {
            $classes = \App\Models\Classe::with('eleves')->get();
        }
        
        $annees = AnneeScolaire::orderBy('date_debut', 'desc')->get();
        $periodes = [
            'semestre1' => 'Semestre 1',
            'semestre2' => 'Semestre 2',
            'trimestre1' => 'Trimestre 1',
            'trimestre2' => 'Trimestre 2',
            'trimestre3' => 'Trimestre 3',
            'annuel' => 'Annuel',
        ];
        
        return view('bulletins.generate', compact('classes', 'annees', 'periodes'));
    }

    /**
     * Generate bulletins for students
     */
    public function generate(Request $request)
    {
        $this->authorize('generate', Bulletin::class);
        
        $request->validate([
            'annee_scolaire_id' => 'required|exists:annee_scolaires,id',
            'classe_id' => 'nullable|exists:classes,id',
            'periode' => 'required|in:semestre1,semestre2,trimestre1,trimestre2,trimestre3,annuel',
            'replace_existing' => 'nullable|boolean',
        ]);
         
        $anneeScolaireId = $request->annee_scolaire_id;
        $classeId = $request->classe_id;
        $periode = $request->periode;
        $replaceExisting = $request->boolean('replace_existing');
        
        // Professors can only generate bulletins for their own classes
        if (auth()->user()->hasRole('Professeur')) {
            $professeur = \App\Models\Professeur::where('user_id', auth()->id())->first();
            if ($professeur) {
                $professeurClasseIds = $professeur->classes->pluck('id');
                
                // If a specific class is requested, check if professor teaches that class
                if ($classeId && !$professeurClasseIds->contains($classeId)) {
                    abort(403, 'Vous n\'êtes pas autorisé à générer des bulletins pour cette classe.');
                }
                
                // If no specific class is requested, restrict to professor's classes
                if (!$classeId) {
                    $classeId = $professeurClasseIds->first(); // Default to first class
                }
            }
        }
         
        // Get students to generate bulletins for
        $eleveQuery = Eleve::where('annee_scolaire_id', $anneeScolaireId);
        if ($classeId) {
            $eleveQuery->where('classe_id', $classeId);
        }
        $eleves = $eleveQuery->pluck('id');
         
        if ($eleves->isEmpty()) {
            return back()->with('error', 'Aucun élève trouvé pour les critères sélectionnés');
        }
         
        // Dispatch batch job
        \App\Jobs\GenerateAllBulletinsJob::dispatch($anneeScolaireId, $classeId, $replaceExisting);
         
        return redirect()->route('bulletins.index')
            ->with('success', "Génération des bulletins lancée pour {$eleves->count()} élève(s). Les bulletins seront disponibles sous peu.");
    }
}
