<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Seance extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'seances';

    protected $fillable = [
        'jour',
        'heure_debut',
        'heure_fin',
        'classe_id',
        'matiere_id',
        'professeur_id',
        'salle',
        'type_seance', // cours, td, tp, examen
        'statut', // planifiee, validee, annulee
        'date',
        'annee_scolaire_id',
        'created_by',
    ];

    protected $casts = [
        'jour' => 'integer',
        'date' => 'date',
        'heure_debut' => 'datetime:H:i',
        'heure_fin' => 'datetime:H:i',
    ];

    // Types de séance
    const TYPE_COURS = 'cours';
    const TYPE_TD = 'td';
    const TYPE_TP = 'tp';
    const TYPE_EXAMEN = 'examen';

    // Statuts
    const STATUT_PLANIFIEE = 'planifiee';
    const STATUT_VALIDEE = 'validee';
    const STATUT_ANNULEE = 'annulee';

    // Jours de la semaine
    const JOUR_LUNDI = 1;
    const JOUR_MARDI = 2;
    const JOUR_MERCREDI = 3;
    const JOUR_JEUDI = 4;
    const JOUR_VENDREDI = 5;
    const JOUR_SAMEDI = 6;
    const JOUR_DIMANCHE = 7;

    // Relations
    public function classe()
    {
        return $this->belongsTo(Classe::class);
    }

    public function matiere()
    {
        return $this->belongsTo(Matiere::class);
    }

    public function professeur()
    {
        return $this->belongsTo(Professeur::class);
    }

    public function createur()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function anneeScolaire()
    {
        return $this->belongsTo(AnneeScolaire::class);
    }

    public function absences()
    {
        return $this->hasMany(Absence::class);
    }

    public function evaluations()
    {
        return $this->hasMany(Evaluation::class);
    }

    // Accesseurs
    public function getDureeAttribute(): int
    {
        return $this->heure_debut->diffInMinutes($this->heure_fin);
    }

    public function getJourNomAttribute(): string
    {
        $jours = [
            self::JOUR_LUNDI => 'Lundi',
            self::JOUR_MARDI => 'Mardi',
            self::JOUR_MERCREDI => 'Mercredi',
            self::JOUR_JEUDI => 'Jeudi',
            self::JOUR_VENDREDI => 'Vendredi',
            self::JOUR_SAMEDI => 'Samedi',
            self::JOUR_DIMANCHE => 'Dimanche',
        ];
        
        return $jours[$this->jour] ?? 'Inconnu';
    }

    public function getTypeSeanceLabelAttribute(): string
    {
        $types = [
            self::TYPE_COURS => 'Cours',
            self::TYPE_TD => 'TD',
            self::TYPE_TP => 'TP',
            self::TYPE_EXAMEN => 'Examen',
        ];
        
        return $types[$this->type_seance] ?? $this->type_seance;
    }

    public function getStatutLabelAttribute(): string
    {
        $statuts = [
            self::STATUT_PLANIFIEE => 'Planifiée',
            self::STATUT_VALIDEE => 'Validée',
            self::STATUT_ANNULEE => 'Annulée',
        ];
        
        return $statuts[$this->statut] ?? $this->statut;
    }

    public function getStatutBadgeAttribute(): string
    {
        $badges = [
            self::STATUT_PLANIFIEE => 'badge-info',
            self::STATUT_VALIDEE => 'badge-success',
            self::STATUT_ANNULEE => 'badge-danger',
        ];
        
        return $badges[$this->statut] ?? 'badge-secondary';
    }

    public function getHeureDebutFormateeAttribute(): string
    {
        return $this->heure_debut->format('H:i');
    }

    public function getHeureFinFormateeAttribute(): string
    {
        return $this->heure_fin->format('H:i');
    }

    public function getPlageHoraireAttribute(): string
    {
        return $this->heure_debut_formatee . ' - ' . $this->heure_fin_formatee;
    }

    // Scopes
    public function scopeParJour($query, int $jour)
    {
        return $query->where('jour', $jour);
    }

    public function scopeParClasse($query, int $classeId)
    {
        return $query->where('classe_id', $classeId);
    }

    public function scopeParProfesseur($query, int $professeurId)
    {
        return $query->where('professeur_id', $professeurId);
    }

    public function scopeParMatiere($query, int $matiereId)
    {
        return $query->where('matiere_id', $matiereId);
    }

    public function scopeParDate($query, $date)
    {
        return $query->whereDate('date', $date);
    }

    public function scopeParPeriode($query, $dateDebut, $dateFin)
    {
        return $query->whereBetween('date', [$dateDebut, $dateFin]);
    }

    public function scopeParAnneeScolaire($query, int $anneeScolaireId)
    {
        return $query->where('annee_scolaire_id', $anneeScolaireId);
    }

    public function scopeValidees($query)
    {
        return $query->where('statut', self::STATUT_VALIDEE);
    }

    public function scopePlanifiees($query)
    {
        return $query->where('statut', self::STATUT_PLANIFIEE);
    }

    public function scopeNonAnnulees($query)
    {
        return $query->where('statut', '!=', self::STATUT_ANNULEE);
    }

    public function scopeAujourdhui($query)
    {
        return $query->whereDate('date', today());
    }

    public function scopeCetteSemaine($query)
    {
        return $query->whereBetween('date', [now()->startOfWeek(), now()->endOfWeek()]);
    }

    // Méthodes
    public function annuler(string $raison = null): bool
    {
        $this->statut = self::STATUT_ANNULEE;
        return $this->save();
    }

    public function valider(): bool
    {
        $this->statut = self::STATUT_VALIDEE;
        return $this->save();
    }

    public function getElevesPresents(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->classe->eleves()
            ->whereDoesntHave('absences', function ($query) {
                $query->where('seance_id', $this->id);
            })
            ->get();
    }

    public function getElevesAbsents(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->classe->eleves()
            ->whereHas('absences', function ($query) {
                $query->where('seance_id', $this->id);
            })
            ->get();
    }

    public function getNombreAbsences(): int
    {
        return $this->absences()->count();
    }

    public function estAnnulee(): bool
    {
        return $this->statut === self::STATUT_ANNULEE;
    }

    public function estValidee(): bool
    {
        return $this->statut === self::STATUT_VALIDEE;
    }

    // Méthodes statiques pour l'emploi du temps
    public static function getEmploiDuTempsProfesseur(int $professeurId, int $anneeScolaireId = null, int $semaineDebut = null, int $semaineFin = null): \Illuminate\Database\Eloquent\Collection
    {
        $query = static::where('professeur_id', $professeurId)
            ->nonAnnulees()
            ->with(['classe', 'matiere']);

        if ($anneeScolaireId) {
            $query->where('annee_scolaire_id', $anneeScolaireId);
        }

        if ($semaineDebut && $semaineFin) {
            $query->whereBetween('date', [
                now()->setWeek($semaineDebut)->startOfWeek(),
                now()->setWeek($semaineFin)->endOfWeek()
            ]);
        }

        return $query->orderBy('jour')->orderBy('heure_debut')->get();
    }

    public static function getEmploiDuTempsClasse(int $classeId, int $anneeScolaireId = null): \Illuminate\Database\Eloquent\Collection
    {
        $query = static::where('classe_id', $classeId)
            ->nonAnnulees()
            ->with(['matiere', 'professeur']);

        if ($anneeScolaireId) {
            $query->where('annee_scolaire_id', $anneeScolaireId);
        }

        return $query->orderBy('jour')->orderBy('heure_debut')->get();
    }
}
