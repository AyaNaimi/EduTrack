<?php

namespace App\Http\Controllers\Api;

use App\Models\AnneeScolaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AnneeScolaireController extends BaseApiController
{
    public function index()
    {
        $annees = AnneeScolaire::withCount(['classes', 'eleves', 'professeurs'])
            ->orderBy('date_debut', 'desc')
            ->get();
        
        return $this->sendResponse($annees, 'Liste des années scolaires récupérée avec succès.');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'libelle' => 'required|string|max:255|unique:annee_scolaires',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after:date_debut',
            'statut' => 'sometimes|in:active,inactive,close',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Erreur de validation', $validator->errors()->toArray(), 422);
        }

        $annee = AnneeScolaire::create($validator->validated());

        return $this->sendResponse($annee, 'Année scolaire créée avec succès.', 201);
    }

    public function show($id)
    {
        $annee = AnneeScolaire::with(['classes.specialite', 'eleves.user', 'professeurs.user'])
            ->find($id);
        
        if (!$annee) {
            return $this->sendError('Année scolaire non trouvée.', [], 404);
        }

        return $this->sendResponse($annee, 'Année scolaire récupérée avec succès.');
    }

    public function update(Request $request, $id)
    {
        $annee = AnneeScolaire::find($id);
        
        if (!$annee) {
            return $this->sendError('Année scolaire non trouvée.', [], 404);
        }

        $validator = Validator::make($request->all(), [
            'libelle' => 'sometimes|string|max:255|unique:annee_scolaires,libelle,' . $id,
            'date_debut' => 'sometimes|date',
            'date_fin' => 'sometimes|date|after:date_debut',
            'statut' => 'sometimes|in:active,inactive,close',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Erreur de validation', $validator->errors()->toArray(), 422);
        }

        $annee->update($validator->validated());

        return $this->sendResponse($annee, 'Année scolaire mise à jour avec succès.');
    }

    public function destroy($id)
    {
        $annee = AnneeScolaire::find($id);
        
        if (!$annee) {
            return $this->sendError('Année scolaire non trouvée.', [], 404);
        }

        if ($annee->classes()->exists() || $annee->eleves()->exists()) {
            return $this->sendError('Impossible de supprimer cette année scolaire car elle contient des données.', [], 422);
        }

        $annee->delete();

        return $this->sendResponse([], 'Année scolaire supprimée avec succès.');
    }

    public function getActive()
    {
        $annee = AnneeScolaire::where('statut', 'active')->first();
        
        if (!$annee) {
            return $this->sendError('Aucune année scolaire active.', [], 404);
        }

        return $this->sendResponse($annee, 'Année scolaire active récupérée avec succès.');
    }

    public function activate($id)
    {
        $annee = AnneeScolaire::find($id);
        
        if (!$annee) {
            return $this->sendError('Année scolaire non trouvée.', [], 404);
        }

        // Désactiver toutes les autres années
        AnneeScolaire::where('id', '!=', $id)->update(['statut' => 'inactive']);
        
        $annee->update(['statut' => 'active']);

        return $this->sendResponse($annee, 'Année scolaire activée avec succès.');
    }

    public function close($id)
    {
        $annee = AnneeScolaire::find($id);
        
        if (!$annee) {
            return $this->sendError('Année scolaire non trouvée.', [], 404);
        }

        $annee->update(['statut' => 'close']);

        return $this->sendResponse($annee, 'Année scolaire clôturée avec succès.');
    }
}
