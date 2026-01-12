<?php

namespace App\Exports;

use App\Models\EmploiDuTemps;
use App\Models\Classe;
use App\Models\Matiere;
use App\Models\Professeur;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class EmploiDuTempsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $anneeId;
    protected $classeId;

    public function __construct($anneeId = null, $classeId = null)
    {
        $this->anneeId = $anneeId;
        $this->classeId = $classeId;
    }

    public function collection()
    {
        $query = EmploiDuTemps::with(['matiere', 'professeur.user', 'classe', 'anneeScolaire']);

        if ($this->anneeId) {
            $query->where('annee_scolaire_id', $this->anneeId);
        }
        if ($this->classeId) {
            $query->where('classe_id', $this->classeId);
        }

        return $query->orderBy('jour')->orderBy('numero_seance')->get();
    }

    public function headings(): array
    {
        return [
            'Jour',
            'Séance',
            'Heure Début',
            'Heure Fin',
            'Matière',
            'Professeur',
            'Classe',
            'Spécialité',
            'Salle',
            'Année Scolaire',
        ];
    }

    public function map($emploi): array
    {
        return [
            ucfirst($emploi->jour),
            'Séance ' . $emploi->numero_seance,
            $emploi->heure_debut->format('H:i'),
            $emploi->heure_fin->format('H:i'),
            $emploi->matiere->libelle ?? '',
            $emploi->professeur->user->name ?? '',
            $emploi->classe->nom ?? '',
            $emploi->classe->specialite->libelle ?? '',
            $emploi->salle ?? '',
            $emploi->anneeScolaire->intitule ?? '',
        ];
    }
}
