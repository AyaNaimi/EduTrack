<?php

namespace App\Http\Controllers;

use App\Models\AnneeScolaire;
use Illuminate\Http\Request;

class AnneeScolaireController extends Controller
{
    public function index()
    {
        $annees = AnneeScolaire::paginate(10);
        return view('annees-scolaires.index', compact('annees'));
    }

    public function create()
    {
        return view('annees-scolaires.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'libelle' => 'required|string|max:20|unique:annee_scolaires',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'is_active' => 'boolean',
        ]);

        AnneeScolaire::create($request->all());

        return redirect()->route('annees-scolaires.index')->with('success', 'Année scolaire ajoutée avec succès');
    }

    public function show(AnneeScolaire $anneeScolaire)
    {
        return view('annees-scolaires.show', compact('anneeScolaire'));
    }

    public function edit(AnneeScolaire $anneeScolaire)
    {
        return view('annees-scolaires.edit', compact('anneeScolaire'));
    }

    public function update(Request $request, AnneeScolaire $anneeScolaire)
    {
        $request->validate([
            'libelle' => 'required|string|max:20|unique:annee_scolaires,libelle,' . $anneeScolaire->id,
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'is_active' => 'boolean',
        ]);

        $anneeScolaire->update($request->all());

        return redirect()->route('annees-scolaires.index')->with('success', 'Année scolaire modifiée avec succès');
    }

    public function destroy(AnneeScolaire $anneeScolaire)
    {
        $anneeScolaire->delete();

        return redirect()->route('annees-scolaires.index')->with('success', 'Année scolaire supprimée avec succès');
    }
}