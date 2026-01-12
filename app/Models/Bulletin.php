<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bulletin extends Model
{
    protected $fillable = ['eleve_id', 'annee_scolaire_id', 'periode', 'moyenne_generale', 'rang', 'total_eleves', 'total_absences', 'total_retards', 'appreciation', 'decision', 'fichier_path', 'signe'];

    protected $casts = [
        'moyenne_generale' => 'decimal:2',
        'signe' => 'boolean',
    ];

    public function eleve(): BelongsTo
    {
        return $this->belongsTo(Eleve::class);
    }

    public function anneeScolaire(): BelongsTo
    {
        return $this->belongsTo(AnneeScolaire::class);
    }
}
