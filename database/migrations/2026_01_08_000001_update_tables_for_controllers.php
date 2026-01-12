<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update evaluations table
        Schema::table('evaluations', function (Blueprint $table) {
            // Rename libelle to titre
            $table->renameColumn('libelle', 'titre');
            
            // Add missing columns
            if (!Schema::hasColumn('evaluations', 'professeur_id')) {
                $table->foreignId('professeur_id')->constrained('professeurs')->onDelete('cascade');
            }
            if (!Schema::hasColumn('evaluations', 'max_note')) {
                $table->decimal('max_note', 5, 2)->default(20);
            }
            if (!Schema::hasColumn('evaluations', 'periode')) {
                $table->enum('periode', ['semestre1', 'semestre2', 'trimestre1', 'trimestre2', 'trimestre3', 'annuel'])->nullable();
            }
            if (!Schema::hasColumn('evaluations', 'est_publie')) {
                $table->boolean('est_publie')->default(false);
            }
            if (!Schema::hasColumn('evaluations', 'date_publication')) {
                $table->date('date_publication')->nullable();
            }
            
            // Drop valid column if exists (assuming replaced by est_publie or just unused)
            if (Schema::hasColumn('evaluations', 'valide')) {
                $table->dropColumn('valide');
            }
        });

        // Update notes table
        Schema::table('notes', function (Blueprint $table) {
            // Rename note to valeur
            $table->renameColumn('note', 'valeur');
            // Rename commentaire to observation
            $table->renameColumn('commentaire', 'observation');
            
            // Add missing columns
            if (!Schema::hasColumn('notes', 'annee_scolaire_id')) {
                $table->foreignId('annee_scolaire_id')->nullable()->constrained('annee_scolaires')->onDelete('cascade');
            }
            
            // Make valeur nullable
            $table->decimal('valeur', 5, 2)->nullable()->change();
        });

        // Update absences table
        Schema::table('absences', function (Blueprint $table) {
            if (!Schema::hasColumn('absences', 'enregistre_par')) {
                $table->foreignId('enregistre_par')->nullable()->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('absences', 'annee_scolaire_id')) {
                $table->foreignId('annee_scolaire_id')->nullable()->constrained('annee_scolaires')->onDelete('cascade');
            }
            if (!Schema::hasColumn('absences', 'heure_debut')) {
                $table->time('heure_debut')->nullable();
            }
            if (!Schema::hasColumn('absences', 'heure_fin')) {
                $table->time('heure_fin')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert evaluations table
        Schema::table('evaluations', function (Blueprint $table) {
            $table->renameColumn('titre', 'libelle');
            $table->dropForeign(['professeur_id']);
            $table->dropColumn(['professeur_id', 'max_note', 'periode', 'est_publie', 'date_publication']);
            $table->boolean('valide')->default(false);
        });

        // Revert notes table
        Schema::table('notes', function (Blueprint $table) {
            $table->renameColumn('valeur', 'note');
            $table->renameColumn('observation', 'commentaire');
            $table->dropForeign(['annee_scolaire_id']);
            $table->dropColumn('annee_scolaire_id');
            $table->decimal('note', 5, 2)->nullable(false)->change();
        });

        // Revert absences table
        Schema::table('absences', function (Blueprint $table) {
            $table->dropForeign(['enregistre_par']);
            $table->dropForeign(['annee_scolaire_id']);
            $table->dropColumn(['enregistre_par', 'annee_scolaire_id', 'heure_debut', 'heure_fin']);
        });
    }
};
