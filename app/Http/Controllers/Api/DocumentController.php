<?php

namespace App\Http\Controllers\Api;

use App\Models\Document;
use App\Models\Classe;
use App\Models\Matiere;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class DocumentController extends BaseApiController
{
    public function index()
    {
        $documents = Document::with(['categorie', 'matiere', 'classe', 'professeur.user', 'eleve'])
            ->when(request('categorie'), fn($q) => $q->where('categorie', request('categorie')))
            ->when(request('matiere_id'), fn($q) => $q->where('matiere_id', request('matiere_id')))
            ->when(request('classe_id'), fn($q) => $q->where('classe_id', request('classe_id')))
            ->when(request('professeur_id'), fn($q) => $q->where('professeur_id', request('professeur_id')))
            ->orderByDesc('created_at')
            ->paginate(20);
        
        return $this->sendResponse($documents, 'Liste des documents récupérée avec succès.');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'categorie' => 'required|in:cours,td,tp,examen,devoir,cours_extra,ressource,autre',
            'matiere_id' => 'nullable|exists:matieres,id',
            'classe_id' => 'nullable|exists:classes,id',
            'professeur_id' => 'nullable|exists:professeurs,id',
            'eleve_id' => 'nullable|exists:eleves,id',
            'fichier' => 'required|file|max:50000|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip,rar,7z,txt,jpg,jpeg,png,gif',
            'is_public' => 'nullable|boolean',
            'tags' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Erreur de validation', $validator->errors()->toArray(), 422);
        }

        // Upload du fichier
        $fichierPath = $request->file('fichier')->store('documents/' . date('Y/m'), 'private');

        $document = Document::create([
            ...$validator->validated(),
            'fichier_path' => $fichierPath,
            'fichier_nom' => $request->file('fichier')->getClientOriginalName(),
            'fichier_taille' => $request->file('fichier')->getSize(),
            'fichier_type' => $request->file('fichier')->getClientMimeType(),
            'professeur_id' => $request->user()->professeur?->id ?? $request->professeur_id,
        ]);

        return $this->sendResponse($document->load(['categorie', 'matiere', 'classe', 'professeur.user']), 'Document uploadé avec succès.', 201);
    }

    public function show($id)
    {
        $document = Document::with(['categorie', 'matiere', 'classe', 'professeur.user', 'eleve'])
            ->where('id', $id)
            ->orWhere('slug', $id)
            ->first();
        
        if (!$document) {
            return $this->sendError('Document non trouvé.', [], 404);
        }

        // Incrémenter le compteur de téléchargements
        $document->increment('nombre_telechargements');

        return $this->sendResponse($document, 'Document récupéré avec succès.');
    }

    public function update(Request $request, $id)
    {
        $document = Document::find($id);
        
        if (!$document) {
            return $this->sendError('Document non trouvé.', [], 404);
        }

        $validator = Validator::make($request->all(), [
            'titre' => 'sometimes|string|max:255',
            'description' => 'nullable|string|max:1000',
            'categorie' => 'sometimes|in:cours,td,tp,examen,devoir,cours_extra,ressource,autre',
            'matiere_id' => 'nullable|exists:matieres,id',
            'classe_id' => 'nullable|exists:classes,id',
            'is_public' => 'nullable|boolean',
            'tags' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Erreur de validation', $validator->errors()->toArray(), 422);
        }

        $document->update($validator->validated());

        return $this->sendResponse($document, 'Document mis à jour avec succès.');
    }

    public function destroy($id)
    {
        $document = Document::find($id);
        
        if (!$document) {
            return $this->sendError('Document non trouvé.', [], 404);
        }

        // Supprimer le fichier physique
        if (Storage::exists($document->fichier_path)) {
            Storage::delete($document->fichier_path);
        }

        $document->delete();

        return $this->sendResponse([], 'Document supprimé avec succès.');
    }

    public function download($id)
    {
        $document = Document::find($id);
        
        if (!$document) {
            return $this->sendError('Document non trouvé.', [], 404);
        }

        if (!Storage::exists($document->fichier_path)) {
            return $this->sendError('Fichier non trouvé sur le serveur.', [], 404);
        }

        // Incrémenter le compteur
        $document->increment('nombre_telechargements');

        return Storage::download($document->fichier_path, $document->fichier_nom);
    }

    public function getByClasse($classeId)
    {
        $documents = Document::with(['categorie', 'matiere', 'professeur.user'])
            ->where('classe_id', $classeId)
            ->orderByDesc('created_at')
            ->paginate(20);
        
        return $this->sendResponse($documents, 'Documents de la classe récupérés avec succès.');
    }

    public function getByMatiere($matiereId)
    {
        $documents = Document::with(['categorie', 'classe', 'professeur.user'])
            ->where('matiere_id', $matiereId)
            ->orderByDesc('created_at')
            ->paginate(20);
        
        return $this->sendResponse($documents, 'Documents de la matière récupérés avec succès.');
    }

    public function search(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'q' => 'required|string|min:2',
            'categorie' => 'nullable|in:cours,td,tp,examen,devoir,cours_extra,ressource,autre',
            'matiere_id' => 'nullable|exists:matieres,id',
            'classe_id' => 'nullable|exists:classes,id',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Erreur de validation', $validator->errors()->toArray(), 422);
        }

        $documents = Document::with(['categorie', 'matiere', 'classe', 'professeur.user'])
            ->where(function ($q) use ($request) {
                $q->where('titre', 'like', '%' . $request->q . '%')
                  ->orWhere('description', 'like', '%' . $request->q . '%')
                  ->orWhere('tags', 'like', '%' . $request->q . '%');
            })
            ->when($request->categorie, fn($q) => $q->where('categorie', $request->categorie))
            ->when($request->matiere_id, fn($q) => $q->where('matiere_id', $request->matiere_id))
            ->when($request->classe_id, fn($q) => $q->where('classe_id', $request->classe_id))
            ->orderByDesc('created_at')
            ->paginate(20);
        
        return $this->sendResponse($documents, 'Résultats de recherche récupérés avec succès.');
    }

    public function getCategories()
    {
        $categories = [
            ['value' => 'cours', 'label' => 'Cours'],
            ['value' => 'td', 'label' => 'TD'],
            ['value' => 'tp', 'label' => 'TP'],
            ['value' => 'examen', 'label' => 'Examen'],
            ['value' => 'devoir', 'label' => 'Devoir'],
            ['value' => 'cours_extra', 'label' => 'Cours Extra'],
            ['value' => 'ressource', 'label' => 'Ressource'],
            ['value' => 'autre', 'label' => 'Autre'],
        ];

        return $this->sendResponse($categories, 'Catégories récupérées avec succès.');
    }
}
