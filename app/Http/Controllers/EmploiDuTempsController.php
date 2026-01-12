<?php

namespace App\Http\Controllers;

use App\Models\EmploiDuTemps;
use App\Models\Classe;
use App\Models\Matiere;
use App\Models\Professeur;
use App\Models\AnneeScolaire;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\EmploiDuTempsExport;
use App\Imports\EmploiDuTempsImport;

class EmploiDuTempsController extends Controller
{
    public function index(Request $request)
    {
        $view = $request->get('view', 'list');
        $anneeId = $request->get('annee_scolaire_id');
        $classeId = $request->get('classe_id');
        
        // Get default year if not specified
        if (!$anneeId) {
            // Use the first available year
            $firstYear = AnneeScolaire::first();
            if ($firstYear) {
                $anneeId = $firstYear->id;
            }
        }
        
        $query = EmploiDuTemps::with(['matiere', 'professeur.user', 'classe']);
        
        if ($anneeId) {
            $query->where('annee_scolaire_id', $anneeId);
        }
        if ($classeId) {
            $query->where('classe_id', $classeId);
        }
        
        if ($view === 'calendar') {
            $emplois = $query->orderBy('jour')->orderBy('numero_seance')->get();
            $seancesParJour = $emplois->groupBy('jour');
            return view('emploi-du-temps.calendar', compact('seancesParJour', 'anneeId', 'classeId'));
        }
        
        $emplois = $query->paginate(10);
        return view('emploi-du-temps.index', compact('emplois', 'anneeId', 'classeId'));
    }

    public function calendar(Request $request)
    {
        $anneeId = $request->get('annee_scolaire_id');
        $classeId = $request->get('classe_id');
        
        // Get default year if not specified
        if (!$anneeId) {
            // Use the first available year
            $firstYear = AnneeScolaire::first();
            if ($firstYear) {
                $anneeId = $firstYear->id;
            }
        }
        
        $query = EmploiDuTemps::with(['matiere', 'professeur.user', 'classe']);
        
        if ($anneeId) {
            $query->where('annee_scolaire_id', $anneeId);
        }
        if ($classeId) {
            $query->where('classe_id', $classeId);
        }
        
        $emplois = $query->orderBy('jour')->orderBy('numero_seance')->get();
        $seancesParJour = $emplois->groupBy('jour');
        
        return view('emploi-du-temps.calendar', compact('seancesParJour', 'anneeId', 'classeId'));
    }

    public function create()
    {
        $matieres = Matiere::all();
        $professeurs = Professeur::with('user')->get();
        $classes = Classe::with('specialite')->get();
        $annees = AnneeScolaire::all();
        return view('emploi-du-temps.create', compact('matieres', 'professeurs', 'classes', 'annees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jour' => 'required|in:lundi,mardi,mercredi,jeudi,vendredi,samedi,dimanche',
            'numero_seance' => 'required|integer|min:1|max:8',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i|after:heure_debut',
            'matiere_id' => 'required|exists:matieres,id',
            'professeur_id' => 'required|exists:professeurs,id',
            'classe_id' => 'required|exists:classes,id',
            'annee_scolaire_id' => 'required|exists:annee_scolaires,id',
            'salle' => 'nullable|string|max:50',
        ]);

        // Check for conflicts
        $conflict = EmploiDuTemps::where('classe_id', $request->classe_id)
            ->where('annee_scolaire_id', $request->annee_scolaire_id)
            ->where('jour', $request->jour)
            ->where('numero_seance', $request->numero_seance)
            ->exists();
            
        if ($conflict) {
            return back()->withErrors(['conflict' => 'Une séance existe déjà pour cette classe à ce créneau.'])->withInput();
        }

        EmploiDuTemps::create($request->all());

        return redirect()->route('emploi-du-temps.index')->with('success', 'Séance ajoutée avec succès');
    }

    public function show(EmploiDuTemps $emploiDuTemps)
    {
        return view('emploi-du-temps.show', compact('emploiDuTemps'));
    }

    public function edit(EmploiDuTemps $emploiDuTemps)
    {
        $matieres = Matiere::all();
        $professeurs = Professeur::with('user')->get();
        $classes = Classe::with('specialite')->get();
        $annees = AnneeScolaire::all();
        return view('emploi-du-temps.edit', compact('emploiDuTemps', 'matieres', 'professeurs', 'classes', 'annees'));
    }

    public function update(Request $request, EmploiDuTemps $emploiDuTemps)
    {
        $request->validate([
            'jour' => 'required|in:lundi,mardi,mercredi,jeudi,vendredi,samedi,dimanche',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i|after:heure_debut',
            'matiere_id' => 'required|exists:matieres,id',
            'professeur_id' => 'required|exists:professeurs,id',
            'classe_id' => 'required|exists:classes,id',
            'annee_scolaire_id' => 'required|exists:annee_scolaires,id',
            'salle' => 'nullable|string|max:50',
        ]);

        $emploiDuTemps->update($request->all());

        return redirect()->route('emploi-du-temps.index')->with('success', 'Séance modifiée avec succès');
    }

    public function destroy(EmploiDuTemps $emploiDuTemps)
    {
        $emploiDuTemps->delete();

        return redirect()->route('emploi-du-temps.index')->with('success', 'Séance supprimée avec succès');
    }

    /**
     * Export emploi du temps to Excel
     */
    public function export(Request $request)
    {
        $anneeId = $request->get('annee_scolaire_id');
        $classeId = $request->get('classe_id');
        
        $filename = 'emploi-du-temps';
        if ($classeId) {
            $classe = Classe::find($classeId);
            $filename .= '-' . ($classe ? $classe->nom : 'classe');
        }
        $filename .= '.xlsx';
        
        return Excel::download(new EmploiDuTempsExport($anneeId, $classeId), $filename);
    }

    /**
     * Show import form
     */
    public function importForm()
    {
        $annees = AnneeScolaire::all();
        $classes = Classe::with('specialite')->get();
        return view('emploi-du-temps.import', compact('annees', 'classes'));
    }

    /**
     * Import emploi du temps from Excel
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv',
            'annee_scolaire_id' => 'required|exists:annee_scolaires,id',
        ]);

        try {
            Excel::import(new EmploiDuTempsImport($request->annee_scolaire_id), $request->file('file'));
            
            return redirect()->route('emploi-du-temps.index')->with('success', 'Emploi du temps importé avec succès');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Erreur lors de l\'importation: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Bulk delete for selected seances
     */
    public function bulkDelete(Request $request)
    {
        $ids = $request->get('ids', []);
        if (empty($ids)) {
            return back()->with('error', 'Aucune séance sélectionnée');
        }
        
        $count = EmploiDuTemps::whereIn('id', $ids)->delete();
        
        return back()->with('success', "$count séances supprimées avec succès");
    }
}
