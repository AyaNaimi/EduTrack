<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Matiere extends Model
{
    use HasFactory;

    protected $table = 'matieres';

    protected $fillable = [
        'libelle',
        'code',
        'description',
        'coefficient',
        'horaire_hebdomadaire',
    ];

    // Relations
    public function specialites()
    {
        return $this->belongsToMany(Specialite::class, 'matiere_specialite');
    }

    public function evaluations()
    {
        return $this->hasMany(Evaluation::class);
    }

    public function professeurs()
    {
        return $this->belongsToMany(Professeur::class, 'matiere_professeur');
    }

    // Note: No direct matiere_classe pivot exists in current migrations.

    // Accesseurs
    public function getCoefficientDisplayAttribute(): string
    {
        return 'Coefficient: ' . $this->coefficient;
    }
}
