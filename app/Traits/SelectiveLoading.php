<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

trait SelectiveLoading
{
    /**
     * Load specific columns from relationships to reduce memory usage.
     */
    public function scopeWithSelective(Model $query, array $relationships): Model
    {
        foreach ($relationships as $relation => $columns) {
            if (is_string($columns)) {
                $relation = $columns;
                $columns = $this->getDefaultColumns($relation);
            }

            if (!empty($columns)) {
                $query->with("{$relation}:{$columns}");
            }
        }

        return $query;
    }

    /**
     * Get default columns for a relationship.
     */
    protected function getDefaultColumns(string $relationship): array
    {
        $defaults = [
            'user' => ['id', 'nom', 'prenom', 'email', 'photo'],
            'classe' => ['id', 'nom', 'niveau'],
            'matiere' => ['id', 'nom', 'code', 'coefficient'],
            'professeur' => ['id', 'nom', 'prenom'],
            'anneeScolaire' => ['id', 'libelle', 'annee_debut', 'annee_fin'],
            'eleve' => ['id', 'nom', 'prenom', 'matricule'],
            'eleves' => ['id', 'nom', 'prenom', 'matricule'],
            'evaluations' => ['id', 'titre', 'date_evaluation', 'type', 'coefficient'],
            'notes' => ['id', 'note', 'evaluation_id'],
            'absences' => ['id', 'date', 'nombre_seances', 'type'],
            'bulletins' => ['id', 'periode', 'moyenne_generale', 'ranking'],
            'parents' => ['id', 'nom', 'prenom', 'telephone'],
        ];

        return $defaults[$relationship] ?? ['id'];
    }

    /**
     * Eager load with counts to avoid N+1 queries.
     */
    public function scopeWithCounts(Model $query, array $relationships): Model
    {
        foreach ($relationships as $relation => $column) {
            $column = is_string($column) ? $column : 'id';
            $query->withCount("{$relation} as {$relation}_count");
        }

        return $query;
    }

    /**
     * Get relationship data with minimal columns using raw query for performance.
     */
    public function getRelationshipData(string $relation, array $columns = ['*']): array
    {
        $relationMethod = $this->$relation();
        $relatedModel = $relationMethod->getRelated();
        $foreignKey = $relationMethod->getForeignKey();
        $ownerKey = $relationMethod->getOwnerKey() ?? $relatedModel->getKeyName();

        return DB::table($relatedModel->getTable())
            ->whereIn($ownerKey, [$this->$foreignKey])
            ->select($columns)
            ->get()
            ->toArray();
    }

    /**
     * Chunk through large relationship data efficiently.
     */
    public function chunkRelationship(string $relation, int $chunkSize, callable $callback): bool
    {
        $relationMethod = $this->$relation();
        $relatedModel = $relationMethod->getRelated();
        $foreignKey = $relationMethod->getForeignKey();
        $ownerKey = $relationMethod->getOwnerKey() ?? $relatedModel->getKeyName();

        return DB::table($relatedModel->getTable())
            ->where($ownerKey, $this->$foreignKey)
            ->orderBy($ownerKey)
            ->chunkById($chunkSize, $callback);
    }
}
