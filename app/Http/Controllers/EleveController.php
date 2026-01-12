<?php

namespace App\Http\Controllers;

use App\Models\Eleve;
use App\Models\Classe;
use App\Models\AnneeScolaire;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ElevesExport;
use App\Imports\ElevesImport;

class EleveController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $classeId = $request->get('classe_id');
        $anneeId = $request->get('annee_scolaire_id');
        $statut = $request->get('statut');
        
        $query = Eleve::with(['classe', 'anneeScolaire']);
        
        if ($classeId) {
            $query->where('classe_id', $classeId);
        }
        if ($anneeId) {
            $query->where('annee_scolaire_id', $anneeId);
        }
        if ($statut) {
            $query->where('statut', $statut);
        }
        
        $eleves = $query->paginate(15);
        $classes = Classe::all();
        $annees = AnneeScolaire::all();
        
        return view('eleves.index', compact('eleves', 'classes', 'annees', 'classeId', 'anneeId', 'statut'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $classes = Classe::all();
        $annees = AnneeScolaire::all();
        return view('eleves.create', compact('classes', 'annees'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'matricule' => 'required|unique:eleves',
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'nullable|string|max:100',
            'sexe' => 'required|in:M,F',
            'adresse' => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255|unique:eleves',
            'classe_id' => 'required|exists:classes,id',
            'annee_scolaire_id' => 'required|exists:annee_scolaires,id',
            'statut' => 'required|in:actif,inactif,sorti,exclu',
            'date_inscription' => 'required|date',
        ]);

        Eleve::create($request->all());

        return redirect()->route('eleves.index')->with('success', 'Élève ajouté avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(Eleve $eleve)
    {
        $eleve->load(['classe', 'anneeScolaire', 'absences', 'notes.evaluation.matiere']);
        return view('eleves.show', compact('eleve'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Eleve $eleve)
    {
        $classes = Classe::all();
        $annees = AnneeScolaire::all();
        return view('eleves.edit', compact('eleve', 'classes', 'annees'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Eleve $eleve)
    {
        $request->validate([
            'matricule' => 'required|unique:eleves,matricule,' . $eleve->id,
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'nullable|string|max:100',
            'sexe' => 'required|in:M,F',
            'adresse' => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255|unique:eleves,email,' . $eleve->id,
            'classe_id' => 'required|exists:classes,id',
            'annee_scolaire_id' => 'required|exists:annee_scolaires,id',
            'statut' => 'required|in:actif,inactif,sorti,exclu',
            'date_inscription' => 'required|date',
        ]);

        $eleve->update($request->all());

        return redirect()->route('eleves.index')->with('success', 'Élève modifié avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Eleve $eleve)
    {
        $eleve->delete();

        return redirect()->route('eleves.index')->with('success', 'Élève supprimé avec succès');
    }

    /**
     * Export eleves to Excel
     */
    public function export(Request $request)
    {
        $classeId = $request->get('classe_id');
        $anneeId = $request->get('annee_scolaire_id');
        
        $filename = 'eleves';
        if ($classeId) {
            $classe = Classe::find($classeId);
            $filename .= '-' . ($classe ? $classe->nom : 'classe');
        }
        $filename .= '.xlsx';
        
        return Excel::download(new ElevesExport($anneeId, $classeId), $filename);
    }

    /**
     * Show import form
     */
    public function importForm()
    {
        $classes = Classe::with('specialite')->get();
        $annees = AnneeScolaire::all();
        return view('eleves.import', compact('classes', 'annees'));
    }

    /**
     * Import eleves from Excel
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv',
            'annee_scolaire_id' => 'required|exists:annee_scolaires,id',
            'classe_id' => 'required|exists:classes,id',
        ]);

        try {
            Excel::import(new ElevesImport($request->annee_scolaire_id, $request->classe_id), $request->file('file'));
            
            return redirect()->route('eleves.index')->with('success', 'Élèves importés avec succès');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Erreur lors de l\'importation: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Bulk delete for selected eleves
     */
    public function bulkDelete(Request $request)
    {
        $ids = $request->get('ids', []);
        if (empty($ids)) {
            return back()->with('error', 'Aucun élève sélectionné');
        }
        
        $count = Eleve::whereIn('id', $ids)->delete();
        
        return back()->with('success', "$count élèves supprimés avec succès");
    }

    /**
     * Change status for selected eleves
     */
    public function bulkStatus(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'statut' => 'required|in:actif,inactif,sorti,exclu',
        ]);
        
        $count = Eleve::whereIn('id', $request->ids)->update(['statut' => $request->statut]);
        
        return back()->with('success', "Statut modifié pour $count élèves");
    }
}
