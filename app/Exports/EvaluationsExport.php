<?php

namespace App\Exports;

use App\Models\Evaluation;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class EvaluationsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $anneeId;
    protected $matiereId;
    protected $classeId;

    public function __construct($anneeId = null, $matiereId = null, $classeId = null)
    {
        $this->anneeId = $anneeId;
        $this->matiereId = $matiereId;
        $this->classeId = $classeId;
    }

    public function collection()
    {
        $query = Evaluation::with(['matiere', 'professeur.user', 'classe', 'anneeScolaire']);

        if ($this->anneeId) {
            $query->where('annee_scolaire_id', $this->anneeId);
        }
        if ($this->matiereId) {
            $query->where('matiere_id', $this->matiereId);
        }
        if ($this->classeId) {
            $query->where('classe_id', $this->classeId);
        }

        return $query->orderBy('date_evaluation', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'Titre',
            'Type',
            'Matière',
            'Professeur',
            'Classe',
            'Date',
            'Période',
            'Coefficient',
            'Note Max',
        ];
    }

    public function map($evaluation): array
    {
        return [
            $evaluation->titre,
            ucfirst($evaluation->type),
            $evaluation->matiere->libelle ?? '',
            $evaluation->professeur->user->name ?? '',
            $evaluation->classe->nom ?? '',
            $evaluation->date_evaluation,
            $evaluation->periode,
            $evaluation->coefficient,
            $evaluation->max_note,
        ];
    }
}
