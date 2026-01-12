<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Specialite extends Model
{
    use HasFactory;

    protected $table = 'specialites';

    protected $fillable = [
        'libelle',
        'code',
        'description',
    ];

    // Relations
    public function classes()
    {
        return $this->hasMany(Classe::class);
    }

    public function matieres()
    {
        return $this->belongsToMany(Matiere::class, 'matiere_specialite');
    }

    // Accesseurs
    public function getNbClassesAttribute(): int
    {
        return $this->classes()->count();
    }

    public function getNbElevesAttribute(): int
    {
        return $this->classes()->withCount('eleves')->get()->sum('eleves_count');
    }
}
