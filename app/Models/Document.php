<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    protected $fillable = ['professeur_id', 'matiere_id', 'classe_id', 'titre', 'description', 'type', 'fichier_path', 'taille_fichier', 'publie'];

    protected $casts = [
        'taille_fichier' => 'integer',
        'publie' => 'boolean',
    ];

    public function professeur(): BelongsTo
    {
        return $this->belongsTo(Professeur::class);
    }

    public function matiere(): BelongsTo
    {
        return $this->belongsTo(Matiere::class);
    }

    public function classe(): BelongsTo
    {
        return $this->belongsTo(Classe::class);
    }
}
