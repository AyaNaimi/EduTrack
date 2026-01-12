<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    use HasFactory;

    protected $table = 'evaluations';

    protected $fillable = [
        'titre',
        'description',
        'type',
        'coefficient',
        'date_evaluation',
        'matiere_id',
        'classe_id',
        'professeur_id',
        'annee_scolaire_id',
        'periode',
        'max_note',
        'est_publie',
        'date_publication',
    ];

    protected $casts = [
        'date_evaluation' => 'date',
        'date_publication' => 'date',
        'coefficient' => 'decimal:2',
        'max_note' => 'decimal:2',
        'est_publie' => 'boolean',
    ];

    // Constantes
    public const TYPE_CONTROLE = 'controle';
    public const TYPE_EXAMEN = 'examen';
    public const TYPE_TP = 'tp';
    public const TYPE_PROJET = 'projet';
    public const TYPE_ORAL = 'oral';
    public const TYPE_DEVOIR = 'devoir';

    public const PERIODE_SEMESTRE1 = 'semestre1';
    public const PERIODE_SEMESTRE2 = 'semestre2';
    public const PERIODE_TRIMESTRE1 = 'trimestre1';
    public const PERIODE_TRIMESTRE2 = 'trimestre2';
    public const PERIODE_TRIMESTRE3 = 'trimestre3';
    public const PERIODE_ANNUEL = 'annuel';

    // Relations
    public function matiere()
    {
        return $this->belongsTo(Matiere::class);
    }

    public function classe()
    {
        return $this->belongsTo(Classe::class);
    }

    public function professeur()
    {
        return $this->belongsTo(Professeur::class);
    }

    public function anneeScolaire()
    {
        return $this->belongsTo(AnneeScolaire::class);
    }

    public function notes()
    {
        return $this->hasMany(Note::class);
    }

    public function eleves()
    {
        return $this->belongsToMany(Eleve::class, 'notes')
                    ->withPivot('note', 'commentaire', 'created_at', 'updated_at')
                    ->withTimestamps();
    }

    // Accesseurs
    public function getTypeDisplayAttribute(): string
    {
        return match($this->type) {
            self::TYPE_CONTROLE => 'Contrôle',
            self::TYPE_EXAMEN => 'Examen',
            self::TYPE_TP => 'TP',
            self::TYPE_PROJET => 'Projet',
            self::TYPE_ORAL => 'Oral',
            self::TYPE_DEVOIR => 'Devoir',
            default => 'Inconnue',
        };
    }

    public function getPeriodeDisplayAttribute(): string
    {
        return match($this->periode) {
            self::PERIODE_SEMESTRE1 => 'Semestre 1',
            self::PERIODE_SEMESTRE2 => 'Semestre 2',
            self::PERIODE_TRIMESTRE1 => 'Trimestre 1',
            self::PERIODE_TRIMESTRE2 => 'Trimestre 2',
            self::PERIODE_TRIMESTRE3 => 'Trimestre 3',
            self::PERIODE_ANNUEL => 'Annuel',
            default => 'Inconnue',
        };
    }

    public function getMoyenneAttribute(): ?float
    {
        return $this->notes()->avg('note');
    }

    public function getNombreElevesAttribute(): int
    {
        return $this->notes()->count();
    }

    public function getTauxReussiteAttribute(): ?float
    {
        $moyenne = $this->moyenne;
        if (is_null($moyenne)) {
            return null;
        }
        return ($moyenne / $this->max_note) * 100;
    }

    // Méthodes
    public function publier(): void
    {
        $this->update([
            'est_publie' => true,
            'date_publication' => now(),
        ]);
    }

    public function depublier(): void
    {
        $this->update([
            'est_publie' => false,
            'date_publication' => null,
        ]);
    }

    public function calculerStatistiques(): array
    {
        $notes = $this->notes()->pluck('note');
        
        if ($notes->isEmpty()) {
            return [
                'moyenne' => null,
                'min' => null,
                'max' => null,
                'mediane' => null,
                'ecart_type' => null,
            ];
        }

        $sorted = $notes->sort();
        $count = $notes->count();
        
        return [
            'moyenne' => round($notes->avg(), 2),
            'min' => $sorted->first(),
            'max' => $sorted->last(),
            'mediane' => $count % 2 === 0 
                ? round(($sorted[$count/2 - 1] + $sorted[$count/2]) / 2, 2)
                : $sorted[floor($count/2)],
            'ecart_type' => round(sqrt($notes->map(fn($n) => pow($n - $notes->avg(), 2))->avg()), 2),
        ];
    }
}
