<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Absence extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'absences';

    protected $fillable = [
        'eleve_id',
        'seance_id',
        'date_absence',
        'heure_debut',
        'heure_fin',
        'duree_minutes',
        'type', // absence, retard
        'justifiee',
        'motif',
        'enregistre_par',
        'annee_scolaire_id',
    ];

    protected $casts = [
        'date_absence' => 'date',
        'heure_debut' => 'datetime',
        'heure_fin' => 'datetime',
        'duree_minutes' => 'integer',
        'justifiee' => 'boolean',
    ];

    // Types d'absence
    const TYPE_ABSENCE = 'absence';
    const TYPE_RETARD = 'retard';

    // Relations
    public function eleve()
    {
        return $this->belongsTo(Eleve::class);
    }

    public function seance()
    {
        return $this->belongsTo(Seance::class);
    }

    public function justificatif()
    {
        return $this->hasOne(Justificatif::class);
    }

    public function enregistreur()
    {
        return $this->belongsTo(User::class, 'enregistre_par');
    }

    public function anneeScolaire()
    {
        return $this->belongsTo(AnneeScolaire::class);
    }

    // Accesseurs
    public function getEstJustifieeAttribute(): bool
    {
        return $this->justifiee || $this->justificatif()->exists();
    }

    public function getTypeLabelAttribute(): string
    {
        return $this->type === self::TYPE_RETARD ? 'Retard' : 'Absence';
    }

    public function getDureeFormateeAttribute(): string
    {
        if ($this->type === self::TYPE_RETARD) {
            return $this->duree_minutes . ' min';
        }
        
        $heures = floor($this->duree_minutes / 60);
        $minutes = $this->duree_minutes % 60;
        
        if ($heures > 0) {
            return $heures . 'h' . ($minutes > 0 ? $minutes : '');
        }
        return $minutes . ' min';
    }

    // Scopes
    public function scopeNonJustifiees($query)
    {
        return $query->where('justifiee', false)->doesntHave('justificatif');
    }

    public function scopeJustifiees($query)
    {
        return $query->where(function ($q) {
            $q->where('justifiee', true)->orWhereHas('justificatif');
        });
    }

    public function scopeRetards($query)
    {
        return $query->where('type', self::TYPE_RETARD);
    }

    public function scopeAbsences($query)
    {
        return $query->where('type', self::TYPE_ABSENCE);
    }

    public function scopeParEleve($query, int $eleveId)
    {
        return $query->where('eleve_id', $eleveId);
    }

    public function scopeParClasse($query, int $classeId)
    {
        return $query->whereHas('eleve', function ($q) use ($classeId) {
            $q->where('classe_id', $classeId);
        });
    }

    public function scopeParDate($query, $date)
    {
        return $query->whereDate('date', $date);
    }

    public function scopeParPeriode($query, $dateDebut, $dateFin)
    {
        return $query->whereBetween('date', [$dateDebut, $dateFin]);
    }

    public function scopeParAnneeScolaire($query, int $anneeScolaireId)
    {
        return $query->where('annee_scolaire_id', $anneeScolaireId);
    }

    // Méthodes statistiques
    public static function compterAbsencesEleve(int $eleveId, int $anneeScolaireId = null, bool $justifieesSeulement = false): int
    {
        $query = static::where('eleve_id', $eleveId)
            ->where('type', self::TYPE_ABSENCE);

        if ($anneeScolaireId) {
            $query->where('annee_scolaire_id', $anneeScolaireId);
        }

        if ($justifieesSeulement) {
            $query->justifiees();
        } else {
            $query->where('justifiee', false)->whereNull('justification_id');
        }

        return $query->count();
    }

    public static function compterRetardsEleve(int $eleveId, int $anneeScolaireId = null, bool $justifiesSeulement = false): int
    {
        $query = static::where('eleve_id', $eleveId)
            ->where('type', self::TYPE_RETARD);

        if ($anneeScolaireId) {
            $query->where('annee_scolaire_id', $anneeScolaireId);
        }

        if ($justifiesSeulement) {
            $query->justifiees();
        } else {
            $query->where('justifiee', false)->whereNull('justification_id');
        }

        return $query->count();
    }

    public static function getStatistiquesParClasse(int $classeId, int $anneeScolaireId = null): array
    {
        $query = static::whereHas('eleve', function ($q) use ($classeId) {
            $q->where('classe_id', $classeId);
        });

        if ($anneeScolaireId) {
            $query->where('annee_scolaire_id', $anneeScolaireId);
        }

        return [
            'total_absences' => (clone $query)->absences()->count(),
            'absences_justifiees' => (clone $query)->absences()->justifiees()->count(),
            'absences_non_justifiees' => (clone $query)->absences()->nonJustifiees()->count(),
            'total_retards' => (clone $query)->retards()->count(),
            'retards_justifies' => (clone $query)->retards()->justifiees()->count(),
            'retards_non_justifies' => (clone $query)->retards()->nonJustifiees()->count(),
        ];
    }
}
