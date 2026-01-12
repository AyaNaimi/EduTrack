<?php

namespace App\Exports;

use App\Models\Bulletin;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BulletinsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $anneeId;
    protected $eleveId;
    protected $periode;

    public function __construct($anneeId = null, $eleveId = null, $periode = null)
    {
        $this->anneeId = $anneeId;
        $this->eleveId = $eleveId;
        $this->periode = $periode;
    }

    public function collection()
    {
        $query = Bulletin::with(['eleve.classe', 'anneeScolaire']);

        if ($this->anneeId) {
            $query->where('annee_scolaire_id', $this->anneeId);
        }
        if ($this->eleveId) {
            $query->where('eleve_id', $this->eleveId);
        }
        if ($this->periode) {
            $query->where('periode', $this->periode);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'Élève',
            'Classe',
            'Année Scolaire',
            'Période',
            'Moyenne Générale',
            'Rang',
            'Total Élèves',
            'Total Absences',
            'Total Retards',
            'Décision',
            'Date Création',
        ];
    }

    public function map($bulletin): array
    {
        return [
            $bulletin->eleve->nom . ' ' . $bulletin->eleve->prenom,
            $bulletin->eleve->classe->nom ?? '',
            $bulletin->anneeScolaire->intitule ?? '',
            $bulletin->periode,
            number_format($bulletin->moyenne_generale, 2),
            $bulletin->rang ? '#' . $bulletin->rang : '',
            $bulletin->total_eleves,
            $bulletin->total_absences,
            $bulletin->total_retards,
            $bulletin->decision ?? '',
            $bulletin->created_at->format('d/m/Y'),
        ];
    }
}
