<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function index()
    {
        $documents = Document::with(['matiere', 'professeur.user'])->paginate(10);
        return view('documents.index', compact('documents'));
    }

    public function create()
    {
        $matieres = \App\Models\Matiere::all();
        $professeurs = \App\Models\Professeur::with('user')->get();
        return view('documents.create', compact('matieres', 'professeurs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'fichier' => 'required|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx|max:10240',
            'matiere_id' => 'required|exists:matieres,id',
            'professeur_id' => 'required|exists:professeurs,id',
            'type' => 'required|in:cours,exercice,correction,autre',
        ]);

        $path = $request->file('fichier')->store('documents', 'public');

        Document::create([
            'titre' => $request->titre,
            'description' => $request->description,
            'fichier' => $path,
            'matiere_id' => $request->matiere_id,
            'professeur_id' => $request->professeur_id,
            'type' => $request->type,
        ]);

        return redirect()->route('documents.index')->with('success', 'Document ajouté avec succès');
    }

    public function show(Document $document)
    {
        return view('documents.show', compact('document'));
    }

    public function edit(Document $document)
    {
        $matieres = \App\Models\Matiere::all();
        $professeurs = \App\Models\Professeur::with('user')->get();
        return view('documents.edit', compact('document', 'matieres', 'professeurs'));
    }

    public function update(Request $request, Document $document)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'fichier' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx|max:10240',
            'matiere_id' => 'required|exists:matieres,id',
            'professeur_id' => 'required|exists:professeurs,id',
            'type' => 'required|in:cours,exercice,correction,autre',
        ]);

        $data = [
            'titre' => $request->titre,
            'description' => $request->description,
            'matiere_id' => $request->matiere_id,
            'professeur_id' => $request->professeur_id,
            'type' => $request->type,
        ];

        if ($request->hasFile('fichier')) {
            // Delete old file if exists
            if ($document->fichier_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($document->fichier_path)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($document->fichier_path);
            }
            
            $file = $request->file('fichier');
            $path = $file->store('documents', 'public');
            $data['fichier_path'] = $path;
            $data['taille_fichier'] = $file->getSize();
        }

        $document->update($data);

        return redirect()->route('documents.index')->with('success', 'Document modifié avec succès');
    }

    public function destroy(Document $document)
    {
        $document->delete();

        return redirect()->route('documents.index')->with('success', 'Document supprimé avec succès');
    }
}