<?php

namespace App\Exports;

use App\Models\Eleve;
use Illuminate\Database\Eloquent\Builder;

class ElevesExport extends BaseExport
{
    protected array $filters = [];
    protected array $columns;

    public function __construct(array $filters = [], array $columns = ['*'])
    {
        $this->filters = $filters;
        $this->columns = $columns;
    }

    /**
     * Get the query for export with filters.
     */
    public function query(): Builder
    {
        $query = Eleve::query();

        // Apply filters
        if (isset($this->filters['classe_id'])) {
            $query->where('classe_id', $this->filters['classe_id']);
        }
        if (isset($this->filters['annee_scolaire_id'])) {
            $query->where('annee_scolaire_id', $this->filters['annee_scolaire_id']);
        }
        if (isset($this->filters['statut'])) {
            $query->where('statut', $this->filters['statut']);
        }
        if (isset($this->filters['sexe'])) {
            $query->where('sexe', $this->filters['sexe']);
        }
        if (isset($this->filters['search'])) {
            $search = $this->filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'LIKE', "%{$search}%")
                  ->orWhere('prenom', 'LIKE', "%{$search}%")
                  ->orWhere('matricule', 'LIKE', "%{$search}%");
            });
        }

        return $query->with(['classe', 'anneeScolaire'])->orderBy('nom');
    }

    /**
     * Set custom headings for the export.
     */
    public function headings(): array
    {
        return [
            'Matricule',
            'Nom',
            'Prénom',
            'Date de naissance',
            'Sexe',
            'Téléphone',
            'Email',
            'Adresse',
            'Classe',
            'Année scolaire',
            'Statut',
            'Date inscription',
        ];
    }

    /**
     * Map each row of data.
     */
    public function map($row): array
    {
        return [
            $row->matricule,
            $row->nom,
            $row->prenom,
            $row->date_naissance?->format('d/m/Y'),
            $row->sexe,
            $row->telephone,
            $row->email,
            $row->adresse,
            $row->classe?->nom,
            $row->anneeScolaire?->libelle,
            $row->statut,
            $row->date_inscription?->format('d/m/Y'),
        ];
    }
}
