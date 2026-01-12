<?php

namespace Database\Seeders;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Matiere;
use App\Models\ParentModel;
use App\Models\Professeur;
use App\Models\Specialite;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Reset cached roles/permissions
        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        // Create roles if they don't exist
        $roles = ['Administrateur', 'Directeur', 'Professeur', 'Eleve', 'Parent'];
        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role], ['guard_name' => 'web']);
        }

        // Define modules
        $modules = [
            'users',
            'annee_scolaires',
            'specialites',
            'classes',
            'matieres',
            'eleves',
            'parents',
            'professeurs',
            'emploi_du_temps',
            'evaluations',
            'notes',
            'absences',
            'justificatifs',
            'documents',
            'messages',
            'notifications',
            'bulletins',
        ];

        // Create permissions for each module
        $permissions = [];
        foreach ($modules as $module) {
            $permissions[] = "view-{$module}";
            $permissions[] = "create-{$module}";
            $permissions[] = "edit-{$module}";
            $permissions[] = "delete-{$module}";
        }

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        // Assign permissions to roles
        // Administrateur: all permissions
        Role::findByName('Administrateur')->givePermissionTo($permissions);

        // Directeur: all except user management
        $directeurPermissions = array_filter($permissions, function($perm) {
            return !str_contains($perm, 'users');
        });
        Role::findByName('Directeur')->givePermissionTo($directeurPermissions);

        // Professeur: manage teaching-related modules
        $professeurPermissions = [
            'view-classes', 'view-matieres', 'view-eleves', 'view-emploi_du_temps', 'view-bulletins',
            'create-evaluations', 'edit-evaluations', 'delete-evaluations',
            'create-notes', 'edit-notes', 'delete-notes',
            'create-absences', 'edit-absences', 'delete-absences',
            'create-documents', 'edit-documents', 'delete-documents',
            'create-messages', 'edit-messages', 'delete-messages',
            'view-notifications',
        ];
        Role::findByName('Professeur')->givePermissionTo($professeurPermissions);

        // Eleve: view own data
        $elevePermissions = [
            'view-notes', 'view-absences', 'view-documents', 'view-bulletins', 'view-emploi_du_temps', 'view-notifications',
        ];
        Role::findByName('Eleve')->givePermissionTo($elevePermissions);

        // Parent: view child's data
        $parentPermissions = [
            'view-eleves', 'view-notes', 'view-absences', 'view-documents', 'view-bulletins', 'view-emploi_du_temps', 'view-notifications', 'create-messages',
        ];
        Role::findByName('Parent')->givePermissionTo($parentPermissions);

        // Create admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@educTrack.com'],
            [
                'name' => 'Administrateur',
                'password' => bcrypt('password123'),
                'telephone' => '0612345678',
            ]
        );
        $admin->assignRole('Administrateur');

        // Create director user
        $directeur = User::firstOrCreate(
            ['email' => 'directeur@educTrack.com'],
            [
                'name' => 'Directeur',
                'password' => bcrypt('password123'),
                'telephone' => '0612345679',
            ]
        );
        $directeur->assignRole('Directeur');

        // Create school year
        $annee = AnneeScolaire::firstOrCreate(
            ['libelle' => '2024-2025'],
            [
                'date_debut' => '2024-09-01',
                'date_fin' => '2025-06-30',
                'is_active' => true,
            ]
        );

        // Create specialties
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

        // Create subjects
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

        // Create classes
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

        // Create professor user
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
        $dd1->professeurs()->syncWithoutDetaching([$prof->id]);
        $dd2->professeurs()->syncWithoutDetaching([$prof->id]);

        // Create student user
        $eleveUser = User::firstOrCreate(
            ['email' => 'eleve@educTrack.com'],
            [
                'name' => 'Ahmed Benali',
                'password' => bcrypt('password123'),
                'telephone' => '0612345681',
                'date_naissance' => '2005-05-15',
            ]
        );
        $eleveUser->assignRole('Eleve');

        $eleve = \App\Models\Eleve::firstOrCreate(
            ['matricule' => 'DD2024001'],
            [
                'user_id' => $eleveUser->id,
                'classe_id' => $dd1->id,
                'date_naissance' => '2005-05-15',
                'sexe' => 'M',
            ]
        );

        // Create parent user
        $parentUser = User::firstOrCreate(
            ['email' => 'parent@educTrack.com'],
            [
                'name' => 'Ali Benali',
                'password' => bcrypt('password123'),
                'telephone' => '0612345682',
            ]
        );
        $parentUser->assignRole('Parent');

        $parent = ParentModel::firstOrCreate(
            ['user_id' => $parentUser->id],
            [
                'profession' => 'Ingénieur',
            ]
        );

        // Link parent to student
        $eleve->parents()->syncWithoutDetaching([
            $parent->id => ['lien' => 'père'],
        ]);
    }
}
