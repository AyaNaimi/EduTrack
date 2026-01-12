<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classe extends Model
{
    use HasFactory;

    protected $table = 'classes';

    protected $fillable = [
        'libelle',
        'nom',
        'specialite_id',
        'capacite',
        'salle',
    ];

    // Relations
    public function specialite()
    {
        return $this->belongsTo(Specialite::class);
    }

    public function professeurs()
    {
        return $this->belongsToMany(Professeur::class, 'classe_professeur');
    }

    public function eleves()
    {
        return $this->hasMany(Eleve::class);
    }

    // Note: No direct matiere_classe pivot exists in current migrations.

    public function emploisDuTemps()
    {
        return $this->hasMany(EmploiDuTemps::class);
    }

    // Accesseurs
    public function getEffectifAttribute(): int
    {
        return $this->eleves()->count();
    }

    public function getTauxRemplissageAttribute(): float
    {
        if (($this->capacite ?? 0) == 0) return 0;
        return round(($this->effectif / $this->capacite) * 100, 2);
    }
}
