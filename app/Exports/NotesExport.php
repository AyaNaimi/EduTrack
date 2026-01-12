<?php

namespace App\Exports;

use App\Models\Note;
use App\Models\Matiere;
use App\Models\Classe;
use App\Models\AnneeScolaire;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class NotesExport implements FromCollection, WithHeadings, WithMapping, WithTitle, ShouldAutoSize
{
    protected $matiereId;
    protected $classeId;
    protected $anneeId;
    protected $periode;

    public function __construct($matiereId = null, $classeId = null, $anneeId = null, $periode = null)
    {
        $this->matiereId = $matiereId;
        $this->classeId = $classeId;
        $this->anneeId = $anneeId;
        $this->periode = $periode;
    }

    public function collection()
    {
        $query = Note::with(['eleve', 'evaluation.matiere', 'evaluation.classe'])
            ->orderBy('evaluation_id')
            ->orderBy('eleve_id');

        if ($this->matiereId) {
            $query->whereHas('evaluation', function($q) {
                $q->where('matiere_id', $this->matiereId);
            });
        }

        if ($this->classeId) {
            $query->whereHas('evaluation', function($q) {
                $q->where('classe_id', $this->classeId);
            });
        }

        if ($this->anneeId) {
            $query->whereHas('evaluation', function($q) {
                $q->where('annee_scolaire_id', $this->anneeId);
            });
        }

        if ($this->periode) {
            $query->whereHas('evaluation', function($q) {
                $q->where('periode', $this->periode);
            });
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nom Élève',
            'Prénom Élève',
            'Matricule',
            'Matière',
            'Classe',
            'Type Évaluation',
            'Date Évaluation',
            'Note',
            'Max Note',
            'Coefficient',
            'Période',
            'Année Scolaire',
        ];
    }

    public function map($note): array
    {
        return [
            $note->id,
            $note->eleve->nom ?? '',
            $note->eleve->prenom ?? '',
            $note->eleve->matricule ?? '',
            $note->evaluation->matiere->nom ?? '',
            $note->evaluation->classe->nom ?? '',
            $note->evaluation->type ?? '',
            $note->evaluation->date_evaluation ? $note->evaluation->date_evaluation->format('d/m/Y') : '',
            $note->note ?? '',
            $note->evaluation->max_note ?? '',
            $note->evaluation->coefficient ?? '',
            $note->evaluation->periode ?? '',
            $note->evaluation->anneeScolaire->libelle ?? '',
        ];
    }

    public function title(): string
    {
        $titleParts = ['Notes_Export'];
        
        if ($this->matiereId) {
            $matiere = Matiere::find($this->matiereId);
            $titleParts[] = $matiere ? $matiere->nom : 'Matiere';
        }
        
        if ($this->classeId) {
            $classe = Classe::find($this->classeId);
            $titleParts[] = $classe ? $classe->nom : 'Classe';
        }
        
        return implode('_', $titleParts);
    }
}