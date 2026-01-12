<?php

namespace Database\Seeders;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Evaluation;
use App\Models\Matiere;
use App\Models\Note;
use App\Models\Professeur;
use App\Models\Specialite;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SampleDataSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get or create the school year
        $annee = AnneeScolaire::firstOrCreate(
            ['libelle' => '2024-2025'],
            [
                'date_debut' => '2024-09-01',
                'date_fin' => '2025-06-30',
                'is_active' => true,
            ]
        );

        // Get or create specialties
        $dd = Specialite::firstOrCreate(
            ['code' => 'DD'],
            [
                'libelle' => 'Développement Digital',
                'description' => 'Filière Développement Digital',
            ]
        );

        $ri = Specialite::firstOrCreate(
            ['code' => 'RI'],
            [
                'libelle' => 'Réseaux Informatiques',
                'description' => 'Filière Réseaux Informatiques',
            ]
        );

        // Get or create subjects
        $prog = Matiere::firstOrCreate(
            ['code' => 'PW'],
            [
                'libelle' => 'Programmation Web',
                'coefficient' => 3,
                'horaire_hebdomadaire' => 6,
            ]
        );

        $bd = Matiere::firstOrCreate(
            ['code' => 'BD'],
            [
                'libelle' => 'Base de Données',
                'coefficient' => 2,
                'horaire_hebdomadaire' => 4,
            ]
        );

        $reseaux = Matiere::firstOrCreate(
            ['code' => 'RES'],
            [
                'libelle' => 'Réseaux',
                'coefficient' => 2,
                'horaire_hebdomadaire' => 4,
            ]
        );

        $maths = Matiere::firstOrCreate(
            ['code' => 'MATH'],
            [
                'libelle' => 'Mathématiques',
                'coefficient' => 2,
                'horaire_hebdomadaire' => 3,
            ]
        );

        // Get or create classes
        $dd1 = Classe::firstOrCreate(
            ['libelle' => 'DD-101'],
            [
                'nom' => 'Développement Digital 1ère Année',
                'specialite_id' => $dd->id,
                'capacite' => 30,
                'salle' => 'Salle A1',
            ]
        );

        $dd2 = Classe::firstOrCreate(
            ['libelle' => 'DD-201'],
            [
                'nom' => 'Développement Digital 2ème Année',
                'specialite_id' => $dd->id,
                'capacite' => 25,
                'salle' => 'Salle A2',
            ]
        );

        $ri1 = Classe::firstOrCreate(
            ['libelle' => 'RI-101'],
            [
                'nom' => 'Réseaux Informatiques 1ère Année',
                'specialite_id' => $ri->id,
                'capacite' => 25,
                'salle' => 'Salle B1',
            ]
        );

        // Get or create professor
        $profUser = User::firstOrCreate(
            ['email' => 'professeur@educTrack.com'],
            [
                'name' => 'Mohammed Alaoui',
                'password' => bcrypt('password123'),
                'telephone' => '0612345680',
            ]
        );
        $profUser->assignRole('Professeur');

        $prof = Professeur::firstOrCreate(
            ['user_id' => $profUser->id],
            [
                'matiere_principale' => 'Programmation Web',
                'grade' => 'Professeur',
            ]
        );

        // Attach professor to subjects and classes
        $prog->professeurs()->syncWithoutDetaching([$prof->id]);
        $bd->professeurs()->syncWithoutDetaching([$prof->id]);
        $dd1->professeurs()->syncWithoutDetaching([$prof->id]);
        $dd2->professeurs()->syncWithoutDetaching([$prof->id]);
        $ri1->professeurs()->syncWithoutDetaching([$prof->id]);

        // Create additional students
        $students = [
            ['Ahmed Benali', 'DD2024001', 'M', 'eleve@educTrack.com'],
            ['Fatima Zahra', 'DD2024002', 'F', 'fatima@educTrack.com'],
            ['Youssef El Amrani', 'DD2024003', 'M', 'youssef@educTrack.com'],
            ['Sara Idrissi', 'DD2024004', 'F', 'sara@educTrack.com'],
            ['Karim El Hassani', 'DD2024005', 'M', 'karim@educTrack.com'],
        ];

        foreach ($students as $student) {
            $name = $student[0];
            $matricule = $student[1];
            $sexe = $student[2];
            $email = $student[3];

            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => bcrypt('password123'),
                    'telephone' => '06' . str_pad(rand(0, 99999999), 8, '0', STR_PAD_LEFT),
                    'date_naissance' => '2005-05-15',
                ]
            );
            $user->assignRole('Eleve');

            $eleve = Eleve::firstOrCreate(
                ['matricule' => $matricule],
                [
                    'user_id' => $user->id,
                    'classe_id' => $dd1->id,
                    'date_naissance' => '2005-05-15',
                    'sexe' => $sexe,
                ]
            );
        }

        // Create evaluations for the subjects
        $evaluations = [
            ['DS1 - Programmation Web', 'devoir', $prog->id, $dd1->id, $annee->id, 'trimestre1'],
            ['DS2 - Programmation Web', 'devoir', $prog->id, $dd1->id, $annee->id, 'trimestre1'],
            ['DS1 - Base de Données', 'devoir', $bd->id, $dd1->id, $annee->id, 'trimestre1'],
            ['DS2 - Base de Données', 'devoir', $bd->id, $dd1->id, $annee->id, 'trimestre1'],
            ['DS1 - Mathématiques', 'devoir', $maths->id, $dd1->id, $annee->id, 'trimestre1'],
            ['DS2 - Mathématiques', 'devoir', $maths->id, $dd1->id, $annee->id, 'trimestre1'],
        ];

        foreach ($evaluations as $eval) {
            $libelle = $eval[0];
            $type = $eval[1];
            $matiereId = $eval[2];
            $classeId = $eval[3];
            $anneeScolaireId = $eval[4];
            $periode = $eval[5];

            Evaluation::firstOrCreate(
                ['libelle' => $libelle, 'matiere_id' => $matiereId, 'classe_id' => $classeId, 'periode' => $periode],
                [
                    'type' => $type,
                    'date_evaluation' => '2024-10-15',
                    'duree_minutes' => 120,
                    'coefficient' => 1,
                    'description' => 'Devoir surveillé',
                    'valide' => true,
                    'annee_scolaire_id' => $anneeScolaireId,
                ]
            );
        }

        // Create notes for the evaluations
        $eleves = Eleve::where('classe_id', $dd1->id)->get();
        $evaluations = Evaluation::where('classe_id', $dd1->id)->get();

        foreach ($eleves as $eleve) {
            foreach ($evaluations as $evaluation) {
                Note::firstOrCreate(
                    ['eleve_id' => $eleve->id, 'evaluation_id' => $evaluation->id],
                    [
                        'note' => rand(8, 20),
                        'appreciation' => 'Bon travail',
                    ]
                );
            }
        }

        $this->command->info('Sample data added successfully!');
    }
}