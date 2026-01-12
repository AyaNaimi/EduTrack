<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class FilterService
{
    /**
     * Apply filters to a query builder based on request parameters.
     */
    public function apply(Builder $query, Request $request): Builder
    {
        // Text search across multiple fields
        if ($search = $request->get('search')) {
            $query = $this->applySearch($query, $search);
        }

        // Filter by status
        if ($status = $request->get('status')) {
            $query->where('statut', $status);
        }

        // Filter by date range
        if ($fromDate = $request->get('from_date')) {
            $query->whereDate('created_at', '>=', $fromDate);
        }
        if ($toDate = $request->get('to_date')) {
            $query->whereDate('created_at', '<=', $toDate);
        }

        // Filter by class (for student-related models)
        if ($classeId = $request->get('classe_id')) {
            $query->where('classe_id', $classeId);
        }

        // Filter by academic year
        if ($anneeScolaireId = $request->get('annee_scolaire_id')) {
            $query->where('annee_scolaire_id', $anneeScolaireId);
        }

        // Filter by subject (for evaluations, notes)
        if ($matiereId = $request->get('matiere_id')) {
            $query->where('matiere_id', $matiereId);
        }

        // Filter by period
        if ($periode = $request->get('periode')) {
            $query->where('periode', $periode);
        }

        // Filter by student
        if ($eleveId = $request->get('eleve_id')) {
            $query->where('eleve_id', $eleveId);
        }

        // Filter by professor
        if ($professeurId = $request->get('professeur_id')) {
            $query->where('professeur_id', $professeurId);
        }

        // Filter by type
        if ($type = $request->get('type')) {
            $query->where('type', $type);
        }

        // Filter by gender
        if ($sexe = $request->get('sexe')) {
            $query->where('sexe', $sexe);
        }

        // Filter active records only
        if ($request->boolean('active_only')) {
            $query->where('statut', 'actif');
        }

        return $query;
    }

    /**
     * Apply text search across multiple fields.
     */
    protected function applySearch(Builder $query, string $search): Builder
    {
        $searchTerm = trim($search);
        $model = $query->getModel();
        $table = $model->getTable();
        $searchableFields = $this->getSearchableFields($model);

        if (empty($searchableFields)) {
            return $query;
        }

        return $query->where(function ($q) use ($table, $searchableFields, $searchTerm) {
            foreach ($searchableFields as $index => $field) {
                $fullField = "{$table}.{$field}";
                if ($index === 0) {
                    $q->where($fullField, 'LIKE', "%{$searchTerm}%");
                } else {
                    $q->orWhere($fullField, 'LIKE', "%{$searchTerm}%");
                }
            }
        });
    }

    /**
     * Get searchable fields for a model.
     */
    protected function getSearchableFields($model): array
    {
        $table = $model->getTable();

        $commonFields = ['nom', 'prenom', 'email', 'telephone', 'adresse', 'matricule'];

        $modelSpecificFields = [
            'eleves' => ['nom', 'prenom', 'matricule'],
            'professeurs' => ['nom', 'prenom', 'email', 'specialite'],
            'classes' => ['nom', 'niveau'],
            'matieres' => ['nom', 'code'],
            'evaluations' => ['titre', 'description'],
            'notes' => [],
            'bulletins' => [],
            'absences' => [],
        ];

        return $modelSpecificFields[$table] ?? $commonFields;
    }

    /**
     * Build filter summary for the response.
     */
    public function buildFilterSummary(Request $request): array
    {
        $filters = [];

        if ($search = $request->get('search')) {
            $filters['search'] = $search;
        }
        if ($status = $request->get('status')) {
            $filters['status'] = $status;
        }
        if ($fromDate = $request->get('from_date')) {
            $filters['from_date'] = $fromDate;
        }
        if ($toDate = $request->get('to_date')) {
            $filters['to_date'] = $toDate;
        }
        if ($classeId = $request->get('classe_id')) {
            $filters['classe_id'] = $classeId;
        }
        if ($anneeScolaireId = $request->get('annee_scolaire_id')) {
            $filters['annee_scolaire_id'] = $anneeScolaireId;
        }
        if ($matiereId = $request->get('matiere_id')) {
            $filters['matiere_id'] = $matiereId;
        }
        if ($periode = $request->get('periode')) {
            $filters['periode'] = $periode;
        }

        return $filters;
    }
}
