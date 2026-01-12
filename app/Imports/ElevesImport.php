<?php

namespace App\Imports;

use App\Models\Eleve;
use App\Models\Classe;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Support\Facades\Log;

class ElevesImport implements ToModel, WithHeadingRow, WithValidation
{
    protected $anneeId;
    protected $classeId;

    public function __construct($anneeId, $classeId)
    {
        $this->anneeId = $anneeId;
        $this->classeId = $classeId;
    }

    public function model(array $row)
    {
        // Generate matricule if not provided
        $matricule = $row['matricule'] ?? 'ELV' . date('Y') . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);

        // Check if eleve already exists
        $existing = Eleve::where('matricule', $matricule)->first();
        if ($existing) {
            Log::info("Eleve already exists: $matricule");
            return null;
        }

        // Parse date
        $dateNaissance = $row['date_de_naissance'] ?? $row['date_naissance'] ?? now();
        if (is_numeric($dateNaissance)) {
            $dateNaissance = \Carbon\Carbon::createFromTimestamp($dateNaissance * 86400 + 25569)->format('Y-m-d');
        }

        // Parse date inscription
        $dateInscription = $row['date_inscription'] ?? now()->format('Y-m-d');
        if (is_numeric($dateInscription)) {
            $dateInscription = \Carbon\Carbon::createFromTimestamp($dateInscription * 86400 + 25569)->format('Y-m-d');
        }

        return new Eleve([
            'matricule' => $matricule,
            'nom' => trim($row['nom'] ?? 'Inconnu'),
            'prenom' => trim($row['prenom'] ?? ''),
            'sexe' => strtoupper(substr($row['sexe'] ?? 'M', 0, 1)) == 'F' ? 'F' : 'M',
            'date_naissance' => $dateNaissance,
            'lieu_naissance' => trim($row['lieu_de_naissance'] ?? $row['lieu_naissance'] ?? ''),
            'adresse' => trim($row['adresse'] ?? ''),
            'telephone' => trim($row['telephone'] ?? ''),
            'email' => trim($row['email'] ?? ''),
            'classe_id' => $this->classeId,
            'annee_scolaire_id' => $this->anneeId,
            'statut' => $row['statut'] ?? 'actif',
            'date_inscription' => $dateInscription,
        ]);
    }

    public function rules(): array
    {
        return [
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'sexe' => 'nullable|string|in:M,F,H,Femme,Homme',
            'date_de_naissance' => 'nullable',
            'date_naissance' => 'nullable',
        ];
    }
}
