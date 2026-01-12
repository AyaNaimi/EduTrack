<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Eleve extends Model
{
    use HasFactory;

    protected $table = 'eleves';

    protected $fillable = [
        'user_id',
        'matricule',
        'nom',
        'prenom',
        'date_naissance',
        'lieu_naissance',
        'sexe',
        'adresse',
        'telephone',
        'email',
        'photo',
        'classe_id',
        'annee_scolaire_id',
        'parent_id',
        'statut',
        'date_inscription',
    ];

    protected $casts = [
        'date_naissance' => 'date',
        'date_inscription' => 'date',
    ];

    // Constantes
    public const STATUT_ACTIF = 'actif';
    public const STATUT_INACTIF = 'inactif';
    public const STATUT_SORTI = 'sorti';
    public const STATUT_EXCLU = 'exclu';

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function classe()
    {
        return $this->belongsTo(Classe::class);
    }

    public function anneeScolaire()
    {
        return $this->belongsTo(AnneeScolaire::class);
    }

    public function parents()
    {
        return $this->belongsToMany(ParentModel::class, 'eleve_parent', 'eleve_id', 'parent_id')
            ->withPivot('lien');
    }

    public function absences()
    {
        return $this->hasMany(Absence::class);
    }

    public function notes()
    {
        return $this->hasMany(Note::class);
    }

    public function evaluations()
    {
        return $this->belongsToMany(Evaluation::class, 'notes')
                    ->withPivot('note', 'commentaire')
                    ->withTimestamps();
    }

    // Accesseurs
    public function getNomCompletAttribute(): string
    {
        return $this->nom . ' ' . $this->prenom;
    }

    public function getAgeAttribute(): int
    {
        return $this->date_naissance->age;
    }

    public function getSexeDisplayAttribute(): string
    {
        return $this->sexe === 'M' ? 'Masculin' : 'Féminin';
    }

    public function getStatutDisplayAttribute(): string
    {
        return match($this->statut) {
            self::STATUT_ACTIF => 'Actif',
            self::STATUT_INACTIF => 'Inactif',
            self::STATUT_SORTI => 'Sorti',
            self::STATUT_EXCLU => 'Exclu',
            default => 'Inconnu',
        };
    }

    public function getTotalAbsencesAttribute(): int
    {
        return $this->absences()->sum('nombre_seances');
    }

    public function getTotalRetardsAttribute(): int
    {
        return $this->absences()->where('type', 'retard')->count();
    }

    // Méthodes
    public function calculerMoyenneGenerale(): ?float
    {
        $notes = $this->notes()->with('evaluation.matiere')->get();
        
        if ($notes->isEmpty()) {
            return null;
        }

        $totalPoints = 0;
        $totalCoefficients = 0;

        foreach ($notes as $note) {
            $coef = $note->evaluation->matiere->coefficient ?? 1;
            $totalPoints += $note->note * $coef;
            $totalCoefficients += $coef;
        }

        return $totalCoefficients > 0 ? round($totalPoints / $totalCoefficients, 2) : null;
    }

    public function getMoyenneParMatiere(Matiere $matiere): ?float
    {
        $notes = $this->notes()->whereHas('evaluation', function ($query) use ($matiere) {
            $query->where('matiere_id', $matiere->id);
        })->get();

        if ($notes->isEmpty()) {
            return null;
        }

        return round($notes->avg('note'), 2);
    }
}
