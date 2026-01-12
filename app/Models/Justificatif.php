<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Justificatif extends Model
{
    protected $fillable = ['absence_id', 'type', 'fichier_path', 'description', 'valide'];

    protected $casts = [
        'valide' => 'boolean',
    ];

    public function absence(): BelongsTo
    {
        return $this->belongsTo(Absence::class);
    }
}
