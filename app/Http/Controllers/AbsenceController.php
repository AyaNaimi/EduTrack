<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use Illuminate\Http\Request;

class AbsenceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $absences = Absence::with(['eleve', 'seance.matiere'])->paginate(10);
        return view('absences.index', compact('absences'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $eleves = \App\Models\Eleve::where('active', true)->get();
        $seances = \App\Models\Seance::with('matiere', 'classe')->where('date_debut', '>=', now()->subDays(30))->get();
        return view('absences.create', compact('eleves', 'seances'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'eleve_id' => 'required|exists:eleves,id',
            'seance_id' => 'required|exists:seances,id',
            'date' => 'required|date',
            'type' => 'required|in:absence,retard',
            'duree_minutes' => 'required|integer|min:1',
            'justifiee' => 'boolean',
            'commentaire' => 'nullable|string|max:255',
        ]);

        $data = $request->all();
        $data['enregistre_par'] = auth()->id();
        // Assuming current active school year is available or we pick the latest
        $anneeScolaire = \App\Models\AnneeScolaire::where('active', true)->first();
        if ($anneeScolaire) {
            $data['annee_scolaire_id'] = $anneeScolaire->id;
        }

        Absence::create($data);

        return redirect()->route('absences.index')->with('success', 'Absence ajoutée avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(Absence $absence)
    {
        return view('absences.show', compact('absence'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Absence $absence)
    {
        $eleves = \App\Models\Eleve::all();
        $seances = \App\Models\Seance::with('matiere', 'classe')->get();
        return view('absences.edit', compact('absence', 'eleves', 'seances'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Absence $absence)
    {
        $request->validate([
            'eleve_id' => 'required|exists:eleves,id',
            'seance_id' => 'required|exists:seances,id',
            'date_absence' => 'required|date',
            'type' => 'required|in:absence,retard',
            'duree_minutes' => 'required|integer|min:1',
            'justifiee' => 'boolean',
            'commentaire' => 'nullable|string|max:255',
        ]);

        $absence->update($request->all());

        return redirect()->route('absences.index')->with('success', 'Absence modifiée avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Absence $absence)
    {
        $absence->delete();

        return redirect()->route('absences.index')->with('success', 'Absence supprimée avec succès');
    }
}