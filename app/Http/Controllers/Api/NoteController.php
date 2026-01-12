<?php

namespace App\Http\Controllers\Api;

use App\Models\Note;
use App\Models\Evaluation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class NoteController extends BaseApiController
{
    public function index()
    {
        $notes = Note::with(['eleve.user', 'evaluation.matiere', 'evaluation.classe'])
            ->when(request('eleve_id'), fn($q) => $q->where('eleve_id', request('eleve_id')))
            ->when(request('evaluation_id'), fn($q) => $q->where('evaluation_id', request('evaluation_id')))
            ->get();
        
        return $this->sendResponse($notes, 'Liste des notes récupérée avec succès.');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'eleve_id' => 'required|exists:eleves,id',
            'evaluation_id' => 'required|exists:evaluations,id',
            'note' => 'required|numeric|min:0|max:20',
            'observation' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Erreur de validation', $validator->errors()->toArray(), 422);
        }

        $evaluation = Evaluation::findOrFail($request->evaluation_id);
        if ($evaluation->verrouille) {
            return $this->sendError('Impossible d\'ajouter une note à une évaluation verrouillée.', [], 422);
        }

        $note = Note::updateOrCreate(
            ['eleve_id' => $request->eleve_id, 'evaluation_id' => $request->evaluation_id],
            ['note' => $request->note, 'commentaire' => $request->commentaire]
        );

        return $this->sendResponse($note->load(['eleve.user', 'evaluation.matiere']), 'Note enregistrée avec succès.', 201);
    }

    public function storeBulk(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'evaluation_id' => 'required|exists:evaluations,id',
            'notes' => 'required|array',
            'notes.*.eleve_id' => 'required|exists:eleves,id',
            'notes.*.valeur' => 'required|numeric|min:0|max:20',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Erreur de validation', $validator->errors()->toArray(), 422);
        }

        $evaluation = Evaluation::findOrFail($request->evaluation_id);
        if ($evaluation->verrouille) {
            return $this->sendError('Impossible d\'ajouter des notes à une évaluation verrouillée.', [], 422);
        }

        $created = $updated = 0;

        DB::transaction(function () use ($request, &$created, &$updated) {
            foreach ($request->notes as $noteData) {
                $note = Note::updateOrCreate(
                    ['eleve_id' => $noteData['eleve_id'], 'evaluation_id' => $request->evaluation_id],
                    ['note' => $noteData['note'], 'commentaire' => $noteData['commentaire'] ?? null]
                );
                $note->wasRecentlyCreated ? $created++ : $updated++;
            }
        });

        return $this->sendResponse([
            'created' => $created,
            'updated' => $updated,
            'notes' => Note::where('evaluation_id', $request->evaluation_id)->with(['eleve.user'])->get()
        ], 'Notes en masse enregistrées avec succès.');
    }

    public function show($id)
    {
        $note = Note::with(['eleve.user', 'evaluation.matiere', 'evaluation.classe'])->find($id);
        
        if (!$note) {
            return $this->sendError('Note non trouvée.', [], 404);
        }

        return $this->sendResponse($note, 'Note récupérée avec succès.');
    }

    public function update(Request $request, $id)
    {
        $note = Note::find($id);
        
        if (!$note) {
            return $this->sendError('Note non trouvée.', [], 404);
        }

        if ($note->evaluation->verrouille) {
            return $this->sendError('Impossible de modifier une note d\'une évaluation verrouillée.', [], 422);
        }

        $validator = Validator::make($request->all(), [
            'note' => 'sometimes|numeric|min:0|max:20',
            'observation' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Erreur de validation', $validator->errors()->toArray(), 422);
        }

        $note->update($validator->validated());

        return $this->sendResponse($note->fresh()->load(['eleve.user', 'evaluation.matiere']), 'Note mise à jour avec succès.');
    }

    public function destroy($id)
    {
        $note = Note::find($id);
        
        if (!$note) {
            return $this->sendError('Note non trouvée.', [], 404);
        }

        if ($note->evaluation->verrouille) {
            return $this->sendError('Impossible de supprimer une note d\'une évaluation verrouillée.', [], 422);
        }

        $note->delete();

        return $this->sendResponse([], 'Note supprimée avec succès.');
    }

    /**
     * Get notes for a specific student (for teachers/admins)
     */
    public function getEleveNotes($eleveId)
    {
        $user = auth()->user();
        
        // Check if user has permission to view this student's notes
        if (!$user->hasAnyRole(['Administrateur', 'Directeur', 'Professeur'])) {
            // If user is an eleve, they can only view their own notes
            if ($user->hasRole('Eleve')) {
                if ($user->eleve && $user->eleve->id != $eleveId) {
                    return $this->sendError('Accès non autorisé.', [], 403);
                }
            } else {
                return $this->sendError('Accès non autorisé.', [], 403);
            }
        }
        
        $notes = Note::where('eleve_id', $eleveId)
            ->with(['evaluation.matiere', 'evaluation.classe', 'evaluation.professeur.user'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        return $this->sendResponse($notes, 'Notes de l\'élève récupérées avec succès.');
    }

    /**
     * Get authenticated eleve's own notes
     */
    public function getMesNotes()
    {
        $user = auth()->user();
        
        if (!$user->eleve) {
            return $this->sendError('Utilisateur non associé à un élève.', [], 404);
        }
        
        $notes = Note::where('eleve_id', $user->eleve->id)
            ->with(['evaluation.matiere', 'evaluation.classe', 'evaluation.professeur.user'])
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Calculer les moyennes par matière
        $moyennesParMatiere = $notes->groupBy('evaluation.matiere_id')->map(function ($notesMatiere) {
            $totalPondere = 0;
            $totalCoefficient = 0;
            
            foreach ($notesMatiere as $note) {
                if ($note->note !== null) {
                    $coefficient = $note->evaluation->coefficient ?? 1;
                    $totalPondere += $note->note * $coefficient;
                    $totalCoefficient += $coefficient;
                }
            }
            
            return [
                'matiere' => $notesMatiere->first()->evaluation->matiere->nom ?? 'N/A',
                'moyenne' => $totalCoefficient > 0 ? round($totalPondere / $totalCoefficient, 2) : null,
                'nombre_notes' => $notesMatiere->whereNotNull('note')->count(),
            ];
        });
        
        return $this->sendResponse([
            'notes' => $notes,
            'moyennes_par_matiere' => $moyennesParMatiere,
            'nombre_total_notes' => $notes->count(),
        ], 'Vos notes ont été récupérées avec succès.');
    }

    public function getByEleve($eleveId)
    {
        $notes = Note::where('eleve_id', $eleveId)
            ->with(['evaluation.matiere', 'evaluation.classe'])
            ->get();
        
        return $this->sendResponse($notes, 'Notes de l\'élève récupérées avec succès.');
    }

    public function getByEvaluation($evaluationId)
    {
        $notes = Note::where('evaluation_id', $evaluationId)
            ->with(['eleve.user'])
            ->get();
        
        return $this->sendResponse($notes, 'Notes de l\'évaluation récupérées avec succès.');
    }

    public function calculateMoyenneEleve($eleveId, $matiereId = null)
    {
        $notes = Note::where('eleve_id', $eleveId)->whereHas('evaluation', fn($q) => $q->where('classe_id', request('classe_id')))->get();

        if ($matiereId) {
            $notes = $notes->filter(fn($n) => $n->evaluation->matiere_id == $matiereId);
        }

        if ($notes->isEmpty()) {
            return $this->sendResponse(['moyenne' => 0, 'total_coefficient' => 0], 'Aucune note trouvée.');
        }

        $totalCoeff = $notes->sum(fn($n) => $n->evaluation->coefficient);
        $totalPoints = $notes->sum(fn($n) => $n->valeur * $n->evaluation->coefficient);
        $moyenne = $totalCoeff > 0 ? round($totalPoints / $totalCoeff, 2) : 0;

        return $this->sendResponse(['moyenne' => $moyenne, 'total_coefficient' => $totalCoeff], 'Moyenne calculée avec succès.');
    }
}
