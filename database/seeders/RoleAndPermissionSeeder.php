<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleAndPermissionSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles/permissions
        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        // Create roles
        $roles = [
            'Administrateur' => 'Super administrateur avec tous les droits',
            'Directeur' => 'Directeur de l\'établissement',
            'Secretaire' => 'Secrétaire administratif',
            'Professeur' => 'Enseignant',
            'Eleve' => 'Élève de l\'établissement',
            'Parent' => 'Parent d\'élève',
        ];

        foreach ($roles as $roleName => $description) {
            Role::firstOrCreate(['name' => $roleName], [
                'guard_name' => 'web',
                'description' => $description,
            ]);
        }

        // Define modules
        $modules = [
            'users' => 'Utilisateurs',
            'annee_scolaires' => 'Années scolaires',
            'specialites' => 'Spécialités',
            'classes' => 'Classes',
            'matieres' => 'Matières',
            'eleves' => 'Élèves',
            'parents' => 'Parents',
            'professeurs' => 'Professeurs',
            'emploi_du_temps' => 'Emploi du temps',
            'evaluations' => 'Évaluations',
            'notes' => 'Notes',
            'absences' => 'Absences',
            'justificatifs' => 'Justificatifs',
            'documents' => 'Documents',
            'messages' => 'Messages',
            'notifications' => 'Notifications',
            'bulletins' => 'Bulletins',
            'seances' => 'Séances',
        ];

        // Create permissions for each module
        $permissionTypes = [
            'view' => 'Voir',
            'create' => 'Créer',
            'edit' => 'Modifier',
            'delete' => 'Supprimer',
        ];

        $permissions = [];
        foreach ($modules as $module => $moduleLabel) {
            foreach ($permissionTypes as $type => $typeLabel) {
                $permName = "{$type}-{$module}";
                Permission::firstOrCreate(['name' => $permName, 'guard_name' => 'web'], [
                    'name' => $permName,
                    'guard_name' => 'web',
                ]);
                $permissions[] = $permName;
            }
        }

        // Assign permissions to roles
        
        // Administrateur: all permissions
        Role::findByName('Administrateur')->syncPermissions($permissions);

        // Directeur: all except user management
        $directeurPermissions = array_filter($permissions, function($perm) {
            return !str_contains($perm, 'users');
        });
        Role::findByName('Directeur')->syncPermissions($directeurPermissions);

        // Secretaire: administrative permissions
        $secretairePermissions = [
            'view-users', 'edit-users',
            'view-annee_scolaires', 'create-annee_scolaires', 'edit-annee_scolaires',
            'view-specialites', 'create-specialites', 'edit-specialites',
            'view-classes', 'create-classes', 'edit-classes',
            'view-matieres', 'create-matieres', 'edit-matieres',
            'view-eleves', 'create-eleves', 'edit-eleves',
            'view-parents', 'create-parents', 'edit-parents',
            'view-professeurs', 'create-professeurs', 'edit-professeurs',
            'view-evaluations', 'create-evaluations', 'edit-evaluations',
            'view-notes', 'create-notes', 'edit-notes',
            'view-absences', 'create-absences', 'edit-absences',
            'view-justificatifs', 'create-justificatifs', 'edit-justificatifs',
            'view-documents', 'create-documents', 'edit-documents',
            'view-bulletins', 'create-bulletins', 'edit-bulletins',
            'view-seances', 'create-seances', 'edit-seances',
        ];
        Role::findByName('Secretaire')->syncPermissions($secretairePermissions);

        // Professeur: teaching-related permissions
        $professeurPermissions = [
            'view-classes', 'view-matieres', 'view-eleves', 'view-emploi_du_temps',
            'view-bulletins', 'create-bulletins', 'edit-bulletins', 'delete-bulletins',
            'view-evaluations', 'create-evaluations', 'edit-evaluations', 'delete-evaluations',
            'view-notes', 'create-notes', 'edit-notes', 'delete-notes',
            'view-absences', 'create-absences', 'edit-absences', 'delete-absences',
            'view-justificatifs', 'create-justificatifs', 'edit-justificatifs',
            'view-documents', 'create-documents', 'edit-documents', 'delete-documents',
            'view-messages', 'create-messages', 'edit-messages', 'delete-messages',
            'view-notifications',
            'view-seances', 'create-seances', 'edit-seances',
        ];
        Role::findByName('Professeur')->syncPermissions($professeurPermissions);

        // Eleve: view own data
        $elevePermissions = [
            'view-notes', 'view-absences', 'view-documents', 'view-bulletins', 'view-emploi_du_temps', 'view-notifications',
            'create-messages', 'view-messages',
        ];
        Role::findByName('Eleve')->syncPermissions($elevePermissions);

        // Parent: view child's data
        $parentPermissions = [
            'view-eleves', 'view-notes', 'view-absences', 'view-documents', 'view-bulletins', 'view-emploi_du_temps', 'view-notifications', 'create-messages',
            'view-justificatifs', 'create-justificatifs',
        ];
        Role::findByName('Parent')->syncPermissions($parentPermissions);
    }
}
