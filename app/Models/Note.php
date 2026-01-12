<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    use HasFactory;

    protected $table = 'notes';

    protected $fillable = [
        'eleve_id',
        'evaluation_id',
        'valeur',
        'observation',
        'annee_scolaire_id',
    ];

    protected $casts = [
        'valeur' => 'decimal:2',
    ];

    // Relations
    public function eleve()
    {
        return $this->belongsTo(Eleve::class);
    }

    public function evaluation()
    {
        return $this->belongsTo(Evaluation::class);
    }

    public function anneeScolaire()
    {
        return $this->belongsTo(AnneeScolaire::class);
    }

    // Accesseurs
    public function getMentionAttribute(): string
    {
        $note = $this->valeur;
        $maxNote = 20;
        
        if (is_null($note)) {
            return '-';
        }

        $pourcentage = ($note / $maxNote) * 100;

        return match(true) {
            $pourcentage >= 90 => 'Excellent',
            $pourcentage >= 80 => 'Très Bien',
            $pourcentage >= 70 => 'Bien',
            $pourcentage >= 60 => 'Assez Bien',
            $pourcentage >= 50 => 'Passable',
            $pourcentage >= 40 => 'Insuffisant',
            default => 'Très Insuffisant',
        };
    }

    public function getEstAbsentAttribute(): bool
    {
        return is_null($this->valeur) && $this->observation === 'Absent';
    }

    public function getEstDispenseAttribute(): bool
    {
        return is_null($this->valeur) && $this->observation === 'Dispense';
    }

    // Méthodes de calcul de moyenne
    public static function calculerMoyenneEleve(int $eleveId, int $matiereId = null, string $periode = null): ?float
    {
        $query = static::where('eleve_id', $eleveId)
            ->whereNotNull('note');

        if ($matiereId) {
            $query->whereHas('evaluation', function ($q) use ($matiereId) {
                $q->where('matiere_id', $matiereId);
            });
        }

        if ($periode) {
            $query->whereHas('evaluation', function ($q) use ($periode) {
                $q->where('periode', $periode);
            });
        }

        $notes = $query->with('evaluation.matiere')->get();
        
        if ($notes->isEmpty()) {
            return null;
        }

        // Calcul pondéré par coefficient de la matière
        $totalPondere = 0;
        $totalCoefficients = 0;

        foreach ($notes as $noteObj) {
            $coefficient = $noteObj->evaluation->matiere->coefficient ?? 1;
            $totalPondere += ($noteObj->note ?? 0) * $coefficient;
            $totalCoefficients += $coefficient;
        }

        return $totalCoefficients > 0 ? round($totalPondere / $totalCoefficients, 2) : null;
    }

    public static function calculerMoyenneClasse(int $classeId, int $matiereId = null, string $periode = null): ?float
    {
        $eleves = Eleve::where('classe_id', $classeId)->pluck('id');
        
        if ($eleves->isEmpty()) {
            return null;
        }

        $moyennes = [];

        foreach ($eleves as $eleveId) {
            $moyenne = static::calculerMoyenneEleve($eleveId, $matiereId, $periode);
            if (!is_null($moyenne)) {
                $moyennes[] = $moyenne;
            }
        }

        return !empty($moyennes) ? round(array_sum($moyennes) / count($moyennes), 2) : null;
    }
}
