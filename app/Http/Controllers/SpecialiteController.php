<?php

namespace App\Http\Controllers;

use App\Models\Specialite;
use Illuminate\Http\Request;

class SpecialiteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $specialites = Specialite::paginate(10);
        return view('specialites.index', compact('specialites'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('specialites.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'libelle' => 'required|string|max:100',
            'code' => 'required|string|max:10|unique:specialites',
            'description' => 'nullable|string|max:255',
        ]);

        Specialite::create($request->all());

        return redirect()->route('specialites.index')->with('success', 'Spécialité ajoutée avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(Specialite $specialite)
    {
        return view('specialites.show', compact('specialite'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Specialite $specialite)
    {
        return view('specialites.edit', compact('specialite'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Specialite $specialite)
    {
        $request->validate([
            'libelle' => 'required|string|max:100',
            'code' => 'required|string|max:10|unique:specialites,code,' . $specialite->id,
            'description' => 'nullable|string|max:255',
        ]);

        $specialite->update($request->all());

        return redirect()->route('specialites.index')->with('success', 'Spécialité modifiée avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Specialite $specialite)
    {
        $specialite->delete();

        return redirect()->route('specialites.index')->with('success', 'Spécialité supprimée avec succès');
    }
}
