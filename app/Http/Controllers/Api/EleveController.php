<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseApiController;
use App\Models\Eleve;
use App\Models\Classe;
use App\Models\AnneeScolaire;
use App\Models\Parent as ParentModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class EleveController extends BaseApiController
{
    public function index(Request $request)
    {
        $query = Eleve::with(['classe', 'anneeScolaire', 'parent']);

        // Filtrage par classe
        if ($request->has('classe_id')) {
            $query->where('classe_id', $request->classe_id);
        }

        // Filtrage par année scolaire
        if ($request->has('annee_scolaire_id')) {
            $query->where('annee_scolaire_id', $request->annee_scolaire_id);
        }

        // Filtrage par statut
        if ($request->has('statut')) {
            $query->where('statut', $request->statut);
        }

        // Recherche par nom ou prénom
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%")
                  ->orWhere('matricule', 'like', "%{$search}%");
            });
        }

        $eleves = $query->orderBy('nom')->orderBy('prenom')->paginate($request->per_page ?? 15);

        return $this->successResponse($eleves);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'matricule' => 'required|string|max:50|unique:eleves',
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'nullable|string|max:100',
            'sexe' => 'required|in:M,F',
            'adresse' => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255|unique:eleves',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'classe_id' => 'required|exists:classes,id',
            'annee_scolaire_id' => 'required|exists:annee_scolaires,id',
            'parent_id' => 'nullable|exists:parents,id',
            'statut' => 'required|in:actif,inactif,sorti,exclu',
            'date_inscription' => 'required|date',
        ]);

        try {
            DB::beginTransaction();

            // Gestion de la photo
            if ($request->hasFile('photo')) {
                $path = $request->file('photo')->store('eleves/photos', 'public');
                $validated['photo'] = $path;
            }

            $eleve = Eleve::create($validated);

            DB::commit();

            return $this->successResponse($eleve->load(['classe', 'anneeScolaire', 'parent']), 'Élève créé avec succès', 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->errorResponse('Erreur lors de la création de l\'élève: ' . $e->getMessage(), 500);
        }
    }

    public function show(Eleve $eleve)
    {
        $eleve->load(['classe', 'anneeScolaire', 'parent', 'absences', 'notes.evaluation.matiere']);
        
        // Calculer les statistiques
        $eleve->moyenne_generale = $eleve->calculerMoyenneGenerale();
        $eleve->total_absences = $eleve->total_absences;
        $eleve->total_retards = $eleve->total_retards;

        return $this->successResponse($eleve);
    }

    public function update(Request $request, Eleve $eleve)
    {
        $validated = $request->validate([
            'matricule' => 'required|string|max:50|unique:eleves,matricule,' . $eleve->id,
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'nullable|string|max:100',
            'sexe' => 'required|in:M,F',
            'adresse' => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255|unique:eleves,email,' . $eleve->id,
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'classe_id' => 'required|exists:classes,id',
            'annee_scolaire_id' => 'required|exists:annee_scolaires,id',
            'parent_id' => 'nullable|exists:parents,id',
            'statut' => 'required|in:actif,inactif,sorti,exclu',
            'date_inscription' => 'required|date',
        ]);

        try {
            DB::beginTransaction();

            // Gestion de la photo
            if ($request->hasFile('photo')) {
                // Supprimer l'ancienne photo si elle existe
                if ($eleve->photo) {
                    Storage::disk('public')->delete($eleve->photo);
                }
                $path = $request->file('photo')->store('eleves/photos', 'public');
                $validated['photo'] = $path;
            }

            $eleve->update($validated);

            DB::commit();

            return $this->successResponse($eleve->load(['classe', 'anneeScolaire', 'parent']), 'Élève mis à jour avec succès');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->errorResponse('Erreur lors de la mise à jour de l\'élève: ' . $e->getMessage(), 500);
        }
    }

    public function destroy(Eleve $eleve)
    {
        try {
            DB::beginTransaction();

            // Supprimer la photo si elle existe
            if ($eleve->photo) {
                Storage::disk('public')->delete($eleve->photo);
            }

            $eleve->delete();

            DB::commit();

            return $this->successResponse(null, 'Élève supprimé avec succès');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->errorResponse('Erreur lors de la suppression de l\'élève: ' . $e->getMessage(), 500);
        }
    }

    public function getByClasse(Classe $classe)
    {
        $eleves = $classe->eleves()->with(['parent', 'anneeScolaire'])->get();
        
        return $this->successResponse($eleves);
    }

    public function getByParent(\App\Models\ParentModel $parent)
    {
        $eleves = $parent->enfants()->with(['classe', 'anneeScolaire'])->get();
        
        return $this->successResponse($eleves);
    }

    public function getNotes(Eleve $eleve)
    {
        $notes = $eleve->notes()->with(['evaluation.matiere', 'evaluation.type'])->get();
        
        // Grouper par matière
        $notesParMatiere = [];
        foreach ($notes as $note) {
            $matiereId = $note->evaluation->matiere->id;
            $matiereNom = $note->evaluation->matiere->nom;
            
            if (!isset($notesParMatiere[$matiereId])) {
                $notesParMatiere[$matiereId] = [
                    'matiere' => $matiereNom,
                    'coefficient' => $note->evaluation->matiere->coefficient,
                    'notes' => [],
                    'moyenne' => 0
                ];
            }
            
            $notesParMatiere[$matiereId]['notes'][] = $note;
        }

        // Calculer les moyennes par matière
        foreach ($notesParMatiere as $matiereId => &$matiere) {
            $totalNotes = collect($matiere['notes'])->sum('note');
            $nombreNotes = count($matiere['notes']);
            $matiere['moyenne'] = $nombreNotes > 0 ? round($totalNotes / $nombreNotes, 2) : 0;
        }

        return $this->successResponse([
            'eleve' => $eleve,
            'notes_par_matiere' => array_values($notesParMatiere),
            'moyenne_generale' => $eleve->calculerMoyenneGenerale()
        ]);
    }

    public function getAbsences(Eleve $eleve)
    {
        $absences = $eleve->absences()->with(['seance.matiere', 'seance.classe', 'justification'])->get();
        
        $statistiques = [
            'total_absences' => $eleve->total_absences,
            'total_retards' => $eleve->total_retards,
            'absences_non_justifiees' => $absences->where('justifiee', false)->count(),
            'absences_justifiees' => $absences->where('justifiee', true)->count(),
        ];

        return $this->successResponse([
            'eleve' => $eleve,
            'absences' => $absences,
            'statistiques' => $statistiques
        ]);
    }

    public function getEmploiDuTemps(Eleve $eleve)
    {
        if (!$eleve->classe) {
            return $this->errorResponse('L\'élève n\'est pas affecté à une classe', 404);
        }

        $seances = $eleve->classe->seances()
            ->with(['matiere', 'professeur', 'salle'])
            ->orderBy('jour')
            ->orderBy('heure_debut')
            ->get()
            ->groupBy('jour');

        return $this->successResponse([
            'eleve' => $eleve,
            'classe' => $eleve->classe,
            'emploi_du_temps' => $seances
        ]);
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:10240',
            'classe_id' => 'required|exists:classes,id',
            'annee_scolaire_id' => 'required|exists:annee_scolaires,id',
        ]);

        try {
            // Implémentation de l'importation Excel
            // Ceci est un exemple de base, vous pouvez utiliser un package comme maatwebsite/excel
            
            return $this->successResponse(null, 'Importation Excel non encore implémentée');
        } catch (\Exception $e) {
            return $this->errorResponse('Erreur lors de l\'importation: ' . $e->getMessage(), 500);
        }
    }

    public function exportExcel(Request $request)
    {
        try {
            // Implémentation de l'exportation Excel
            // Ceci est un exemple de base, vous pouvez utiliser un package comme maatwebsite/excel
            
            return $this->successResponse(null, 'Exportation Excel non encore implémentée');
        } catch (\Exception $e) {
            return $this->errorResponse('Erreur lors de l\'exportation: ' . $e->getMessage(), 500);
        }
    }
}
