<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Professeur extends Model
{
    use HasFactory;

    protected $table = 'professeurs';

    protected $fillable = [
        'user_id',
        'matiere_principale',
        'grade',
        'telephone_bureau',
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function matieres()
    {
        return $this->belongsToMany(Matiere::class, 'matiere_professeur');
    }

    public function classes()
    {
        return $this->belongsToMany(Classe::class, 'classe_professeur');
    }

    public function emploiDuTemps()
    {
        return $this->hasMany(EmploiDuTemps::class);
    }

    public function evaluations()
    {
        return $this->hasMany(Evaluation::class);
    }

    public function absences()
    {
        return $this->hasMany(Absence::class, 'professeur_id');
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    public function messagesEnvoyes()
    {
        return $this->hasMany(Message::class, 'expediteur_id');
    }

    public function messagesRecus()
    {
        return $this->hasMany(Message::class, 'destinataire_id');
    }

    // Accesseurs
    public function getFullNameAttribute(): string
    {
        return $this->user ? $this->user->full_name : '';
    }

    public function getNomCompletAttribute(): string
    {
        return $this->getFullNameAttribute();
    }
}
