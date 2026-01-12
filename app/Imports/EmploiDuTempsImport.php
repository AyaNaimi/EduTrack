<?php

namespace App\Imports;

use App\Models\EmploiDuTemps;
use App\Models\Classe;
use App\Models\Matiere;
use App\Models\Professeur;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Support\Facades\Log;

class EmploiDuTempsImport implements ToModel, WithHeadingRow, WithValidation
{
    protected $anneeId;

    public function __construct($anneeId)
    {
        $this->anneeId = $anneeId;
    }

    public function model(array $row)
    {
        // Map French column names to database values
        $jourMap = [
            'lundi' => 'lundi',
            'mardi' => 'mardi',
            'mercredi' => 'mercredi',
            'jeudi' => 'jeudi',
            'vendredi' => 'vendredi',
            'samedi' => 'samedi',
            'dimanche' => 'dimanche',
        ];

        $jour = strtolower(trim($row['jour'] ?? ''));
        $jour = $jourMap[$jour] ?? $jour;

        // Find classe by name
        $classe = Classe::where('nom', trim($row['classe'] ?? ''))->first();
        if (!$classe) {
            Log::warning("Classe not found: " . ($row['classe'] ?? 'unknown'));
            return null;
        }

        // Find matiere by libelle
        $matiere = Matiere::where('libelle', trim($row['matiere'] ?? ''))->first();
        if (!$matiere) {
            Log::warning("Matiere not found: " . ($row['matiere'] ?? 'unknown'));
            return null;
        }

        // Find professeur by name (from user relationship)
        $professeur = Professeur::whereHas('user', function ($query) use ($row) {
            $query->where('name', trim($row['professeur'] ?? ''));
        })->first();

        if (!$professeur) {
            Log::warning("Professeur not found: " . ($row['professeur'] ?? 'unknown'));
            return null;
        }

        // Parse time
        $heureDebut = $row['heure_debut'] ?? $row['heure_debut'];
        $heureFin = $row['heure_fin'] ?? $row['heure_fin'];

        // Handle different time formats
        if (is_numeric($heureDebut)) {
            // Excel time serial number
            $heureDebut = \Carbon\Carbon::createFromTimeString((string) $heureDebut)->format('H:i');
        }
        if (is_numeric($heureFin)) {
            $heureFin = \Carbon\Carbon::createFromTimeString((string) $heureFin)->format('H:i');
        }

        // Extract session number from "Séance 1" or just use the number
        $numeroSeance = 1;
        if (!empty($row['seance']) || !empty($row['séance'])) {
            $seanceValue = $row['seance'] ?? $row['séance'] ?? '';
            $numeroSeance = (int) filter_var($seanceValue, FILTER_SANITIZE_NUMBER_INT);
            if ($numeroSeance < 1 || $numeroSeance > 8) {
                $numeroSeance = 1;
            }
        }

        return new EmploiDuTemps([
            'classe_id' => $classe->id,
            'annee_scolaire_id' => $this->anneeId,
            'jour' => $jour,
            'numero_seance' => $numeroSeance,
            'heure_debut' => $heureDebut,
            'heure_fin' => $heureFin,
            'matiere_id' => $matiere->id,
            'professeur_id' => $professeur->id,
            'salle' => trim($row['salle'] ?? ''),
        ]);
    }

    public function rules(): array
    {
        return [
            'jour' => 'required|string',
            'seance' => 'nullable|string',
            'heure_debut' => 'required',
            'heure_fin' => 'required|after:heure_debut',
            'matiere' => 'required|string',
            'professeur' => 'required|string',
            'classe' => 'required|string',
            'salle' => 'nullable|string',
        ];
    }
}
