<?php

namespace App\Imports;

use App\Models\Note;
use App\Models\Eleve;
use App\Models\Evaluation;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithValidation;

class NotesImport implements ToModel, WithHeadingRow, WithBatchInserts, WithChunkReading, WithValidation
{
    protected $matiereId;
    protected $classeId;
    protected $anneeId;
    protected $professeurId;

    public function __construct($matiereId, $classeId, $anneeId, $professeurId)
    {
        $this->matiereId = $matiereId;
        $this->classeId = $classeId;
        $this->anneeId = $anneeId;
        $this->professeurId = $professeurId;
    }

    public function model(array $row)
    {
        // Find or create evaluation
        $evaluation = Evaluation::firstOrCreate(
            [
                'titre' => $row['titre_evaluation'] ?? 'Évaluation Importée',
                'matiere_id' => $this->matiereId,
                'classe_id' => $this->classeId,
                'annee_scolaire_id' => $this->anneeId,
                'professeur_id' => $this->professeurId,
            ],
            [
                'type' => $row['type_evaluation'] ?? 'controle',
                'date_evaluation' => $row['date_evaluation'] ?? now(),
                'coefficient' => $row['coefficient'] ?? 1,
                'max_note' => $row['max_note'] ?? 20,
                'periode' => $row['periode'] ?? 'semestre1',
                'description' => 'Évaluation importée depuis fichier',
            ]
        );

        // Find student by matricule or email
        $eleve = Eleve::where('matricule', $row['matricule'])
            ->orWhere('email', $row['email'] ?? '')
            ->first();

        if (!$eleve) {
            return null; // Skip if student not found
        }

        return new Note([
            'evaluation_id' => $evaluation->id,
            'eleve_id' => $eleve->id,
            'note' => $row['note'] ?? null,
            'commentaire' => $row['commentaire'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function batchSize(): int
    {
        return 1000; // Process 1000 rows at a time for better performance
    }

    public function chunkSize(): int
    {
        return 1000; // Read 1000 rows at a time
    }

    public function rules(): array
    {
        return [
            'matricule' => 'required',
            'note' => 'nullable|numeric|min:0|max:20',
            'titre_evaluation' => 'nullable|string|max:100',
            'type_evaluation' => 'nullable|in:controle,examen,tp,projet,oral,devoir,composition,interrogation',
            'date_evaluation' => 'nullable|date',
            'coefficient' => 'nullable|numeric|min:0',
            'max_note' => 'nullable|numeric|min:0',
            'periode' => 'nullable|in:semestre1,semestre2,trimestre1,trimestre2,trimestre3,annuel',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'matricule.required' => 'Le matricule de l\'élève est obligatoire',
            'note.numeric' => 'La note doit être un nombre',
            'note.min' => 'La note ne peut pas être négative',
            'note.max' => 'La note ne peut pas dépasser 20',
        ];
    }
}