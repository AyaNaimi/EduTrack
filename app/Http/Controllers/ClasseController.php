<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use App\Models\Specialite;
use Illuminate\Http\Request;

class ClasseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $classes = Classe::with('specialite')->paginate(10);
        return view('classes.index', compact('classes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $specialites = Specialite::all();
        return view('classes.create', compact('specialites'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'libelle' => 'required|string|max:50|unique:classes',
            'nom' => 'required|string|max:100',
            'specialite_id' => 'required|exists:specialites,id',
            'capacite' => 'required|integer|min:1',
            'salle' => 'nullable|string|max:50',
        ]);

        Classe::create($request->all());

        return redirect()->route('classes.index')->with('success', 'Classe ajoutée avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(Classe $classe)
    {
        $classe->load('specialite', 'eleves');
        return view('classes.show', compact('classe'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Classe $classe)
    {
        $specialites = Specialite::all();
        return view('classes.edit', compact('classe', 'specialites'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Classe $classe)
    {
        $request->validate([
            'libelle' => 'required|string|max:50|unique:classes,libelle,' . $classe->id,
            'nom' => 'required|string|max:100',
            'specialite_id' => 'required|exists:specialites,id',
            'capacite' => 'required|integer|min:1',
            'salle' => 'nullable|string|max:50',
        ]);

        $classe->update($request->all());

        return redirect()->route('classes.index')->with('success', 'Classe modifiée avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Classe $classe)
    {
        $classe->delete();

        return redirect()->route('classes.index')->with('success', 'Classe supprimée avec succès');
    }
}