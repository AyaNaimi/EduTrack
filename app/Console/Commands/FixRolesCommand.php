<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Spatie\Permission\Models\Role;

class FixRolesCommand extends Command
{
    protected $signature = 'roles:fix';
    protected $description = 'Corrige les noms de rôles pour utiliser la bonne casse (Majuscule)';

    public function handle()
    {
        $this->info('Correction des rôles...');

        // Mapping des rôles incorrects vers les corrects
        $roleMappings = [
            'admin' => 'Administrateur',
            'administrateur' => 'Administrateur',
            'eleve' => 'Eleve',
            'etudiant' => 'Eleve',
            'professeur' => 'Professeur',
            'prof' => 'Professeur',
            'directeur' => 'Directeur',
            'secretaire' => 'Secretaire',
            'parent' => 'Parent',
        ];

        foreach ($roleMappings as $oldName => $newName) {
            $role = Role::where('name', $oldName)->first();
            if ($role) {
                $this->info("Rôle '$oldName' trouvé, vérification de '$newName'...");
                
                // Vérifier si le rôle correct existe déjà
                $correctRole = Role::where('name', $newName)->first();
                
                if ($correctRole) {
                    // Fusionner les permissions et supprimer l'ancien rôle
                    $this->info("Fusion des rôles '$oldName' vers '$newName'...");
                    
                    // Assigner le nouveau rôle aux utilisateurs qui ont l'ancien
                    $users = $role->users;
                    foreach ($users as $user) {
                        $user->removeRole($oldName);
                        $user->assignRole($newName);
                        $this->info("  - Utilisateur {$user->name} mis à jour");
                    }
                    
                    // Supprimer l'ancien rôle
                    $role->delete();
                    $this->info("Rôle '$oldName' supprimé.");
                } else {
                    // Renommer simplement le rôle
                    $role->name = $newName;
                    $role->save();
                    $this->info("Rôle '$oldName' renommé en '$newName'.");
                }
            }
        }

        // Rafraîchir les permissions cache
        app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        $this->info('Correction des rôles terminée avec succès !');
        
        // Afficher les rôles actuels
        $this->info('');
        $this->info('Rôles actuels dans la base de données:');
        foreach (Role::all() as $role) {
            $this->info("  - {$role->name} ({$role->users->count()} utilisateurs)");
        }

        return Command::SUCCESS;
    }
}