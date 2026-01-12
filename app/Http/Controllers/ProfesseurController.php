<?php

namespace App\Http\Controllers;

use App\Models\Professeur;
use App\Models\Specialite;
use App\Models\Matiere;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfesseurController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $professeurs = Professeur::with(['matieres', 'user'])->paginate(15);
        $specialites = Specialite::all();
        $matieres = Matiere::all();
        return view('professeurs.index', compact('professeurs', 'specialites', 'matieres'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $specialites = Specialite::all();
        $matieres = Matiere::all();
        return view('professeurs.create', compact('specialites', 'matieres'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users',
            'telephone' => 'nullable|string|max:20',
            'date_naissance' => 'nullable|date',
            'adresse' => 'nullable|string|max:255',
            'matiere_principale' => 'nullable|string|max:100',
            'grade' => 'nullable|string|max:100',
            'telephone_bureau' => 'nullable|string|max:20',
            'matieres' => 'array',
            'matieres.*' => 'exists:matieres,id',
        ]);

        // Create user first
        $user = User::create([
            'name' => $request->prenom . ' ' . $request->nom,
            'email' => $request->email,
            'password' => Hash::make('password123'), // Default password
            'telephone' => $request->telephone,
            'date_naissance' => $request->date_naissance,
            'adresse' => $request->adresse,
        ]);

        // Assign role
        $user->assignRole('Professeur');

        // Create professeur
        $professeur = Professeur::create([
            'user_id' => $user->id,
            'matiere_principale' => $request->matiere_principale,
            'grade' => $request->grade,
            'telephone_bureau' => $request->telephone_bureau,
        ]);

        $professeur->matieres()->sync($request->matieres ?? []);

        return redirect()->route('professeurs.index')->with('success', 'Professeur ajouté avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(Professeur $professeur)
    {
        $professeur->load(['matieres', 'classes', 'evaluations', 'user']);
        return view('professeurs.show', compact('professeur'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Professeur $professeur)
    {
        $specialites = Specialite::all();
        $matieres = Matiere::all();
        return view('professeurs.edit', compact('professeur', 'specialites', 'matieres'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Professeur $professeur)
    {
        $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'required|email|max:255|unique:users,email,' . $professeur->user_id,
            'telephone' => 'nullable|string|max:20',
            'date_naissance' => 'nullable|date',
            'adresse' => 'nullable|string|max:255',
            'matiere_principale' => 'nullable|string|max:100',
            'grade' => 'nullable|string|max:100',
            'telephone_bureau' => 'nullable|string|max:20',
            'matieres' => 'array',
            'matieres.*' => 'exists:matieres,id',
        ]);

        // Update user
        $professeur->user->update([
            'name' => $request->prenom . ' ' . $request->nom,
            'email' => $request->email,
            'telephone' => $request->telephone,
            'date_naissance' => $request->date_naissance,
            'adresse' => $request->adresse,
        ]);

        // Update professeur
        $professeur->update([
            'matiere_principale' => $request->matiere_principale,
            'grade' => $request->grade,
            'telephone_bureau' => $request->telephone_bureau,
        ]);

        $professeur->matieres()->sync($request->matieres ?? []);

        return redirect()->route('professeurs.index')->with('success', 'Professeur modifié avec succès');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Professeur $professeur)
    {
        // Delete associated user
        if ($professeur->user) {
            $professeur->user->delete();
        }
        
        $professeur->delete();

        return redirect()->route('professeurs.index')->with('success', 'Professeur supprimé avec succès');
    }
}
