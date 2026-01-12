<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Add indexes for eleves table - only if columns exist
        Schema::table('eleves', function (Blueprint $table) {
            // Add matricule index if column exists
            if (Schema::hasColumn('eleves', 'matricule')) {
                $table->index('matricule');
            }
            if (Schema::hasColumn('eleves', 'classe_id')) {
                $table->index('classe_id');
            }
            if (Schema::hasColumn('eleves', 'annee_scolaire_id')) {
                $table->index('annee_scolaire_id');
            }
            if (Schema::hasColumn('eleves', 'statut')) {
                $table->index('statut');
            }
            if (Schema::hasColumn('eleves', 'classe_id') && Schema::hasColumn('eleves', 'annee_scolaire_id')) {
                $table->index(['classe_id', 'annee_scolaire_id']);
            }
            if (Schema::hasColumn('eleves', 'statut') && Schema::hasColumn('eleves', 'classe_id')) {
                $table->index(['statut', 'classe_id']);
            }
        });

        // Add indexes for evaluations table - only if columns exist
        Schema::table('evaluations', function (Blueprint $table) {
            if (Schema::hasColumn('evaluations', 'matiere_id')) {
                $table->index('matiere_id');
            }
            if (Schema::hasColumn('evaluations', 'classe_id')) {
                $table->index('classe_id');
            }
            if (Schema::hasColumn('evaluations', 'annee_scolaire_id')) {
                $table->index('annee_scolaire_id');
            }
            if (Schema::hasColumn('evaluations', 'date_evaluation')) {
                $table->index('date_evaluation');
            }
            if (Schema::hasColumn('evaluations', 'periode')) {
                $table->index('periode');
            }
            if (Schema::hasColumn('evaluations', 'classe_id') && Schema::hasColumn('evaluations', 'periode') && Schema::hasColumn('evaluations', 'annee_scolaire_id')) {
                $table->index(['classe_id', 'periode', 'annee_scolaire_id']);
            }
        });

        // Add indexes for notes table
        Schema::table('notes', function (Blueprint $table) {
            if (Schema::hasColumn('notes', 'eleve_id')) {
                $table->index('eleve_id');
            }
            if (Schema::hasColumn('notes', 'evaluation_id')) {
                $table->index('evaluation_id');
            }
            if (Schema::hasColumn('notes', 'annee_scolaire_id')) {
                $table->index('annee_scolaire_id');
            }
            if (Schema::hasColumn('notes', 'eleve_id') && Schema::hasColumn('notes', 'evaluation_id')) {
                $table->index(['eleve_id', 'evaluation_id']);
            }
        });

        // Add indexes for bulletins table
        Schema::table('bulletins', function (Blueprint $table) {
            if (Schema::hasColumn('bulletins', 'eleve_id')) {
                $table->index('eleve_id');
            }
            if (Schema::hasColumn('bulletins', 'annee_scolaire_id')) {
                $table->index('annee_scolaire_id');
            }
            if (Schema::hasColumn('bulletins', 'periode')) {
                $table->index('periode');
            }
            if (Schema::hasColumn('bulletins', 'eleve_id') && Schema::hasColumn('bulletins', 'annee_scolaire_id') && Schema::hasColumn('bulletins', 'periode')) {
                $table->index(['eleve_id', 'annee_scolaire_id', 'periode']);
            }
        });

        // Add indexes for emploi_du_temps table
        Schema::table('emploi_du_temps', function (Blueprint $table) {
            if (Schema::hasColumn('emploi_du_temps', 'classe_id')) {
                $table->index('classe_id');
            }
            if (Schema::hasColumn('emploi_du_temps', 'annee_scolaire_id')) {
                $table->index('annee_scolaire_id');
            }
            if (Schema::hasColumn('emploi_du_temps', 'jour')) {
                $table->index('jour');
            }
            if (Schema::hasColumn('emploi_du_temps', 'numero_seance')) {
                $table->index('numero_seance');
            }
            if (Schema::hasColumn('emploi_du_temps', 'classe_id') && Schema::hasColumn('emploi_du_temps', 'jour') && Schema::hasColumn('emploi_du_temps', 'numero_seance')) {
                $table->index(['classe_id', 'jour', 'numero_seance']);
            }
        });

        // Add indexes for absences table
        Schema::table('absences', function (Blueprint $table) {
            if (Schema::hasColumn('absences', 'eleve_id')) {
                $table->index('eleve_id');
            }
            if (Schema::hasColumn('absences', 'annee_scolaire_id')) {
                $table->index('annee_scolaire_id');
            }
            if (Schema::hasColumn('absences', 'date')) {
                $table->index('date');
            }
            if (Schema::hasColumn('absences', 'eleve_id') && Schema::hasColumn('absences', 'date')) {
                $table->index(['eleve_id', 'date']);
            }
        });
    }

    public function down(): void
    {
        // Drop indexes
        Schema::table('eleves', function (Blueprint $table) {
            $table->dropIndex(['matricule']);
            $table->dropIndex(['classe_id']);
            $table->dropIndex(['annee_scolaire_id']);
            $table->dropIndex(['statut']);
            $table->dropIndex(['classe_id', 'annee_scolaire_id']);
            $table->dropIndex(['statut', 'classe_id']);
        });

        Schema::table('evaluations', function (Blueprint $table) {
            $table->dropIndex(['matiere_id']);
            $table->dropIndex(['classe_id']);
            $table->dropIndex(['annee_scolaire_id']);
            $table->dropIndex(['date_evaluation']);
            $table->dropIndex(['periode']);
            $table->dropIndex(['classe_id', 'periode', 'annee_scolaire_id']);
        });

        Schema::table('notes', function (Blueprint $table) {
            $table->dropIndex(['eleve_id']);
            $table->dropIndex(['evaluation_id']);
            $table->dropIndex(['annee_scolaire_id']);
            $table->dropIndex(['eleve_id', 'evaluation_id']);
        });

        Schema::table('bulletins', function (Blueprint $table) {
            $table->dropIndex(['eleve_id']);
            $table->dropIndex(['annee_scolaire_id']);
            $table->dropIndex(['periode']);
            $table->dropIndex(['eleve_id', 'annee_scolaire_id', 'periode']);
        });

        Schema::table('emploi_du_temps', function (Blueprint $table) {
            $table->dropIndex(['classe_id']);
            $table->dropIndex(['annee_scolaire_id']);
            $table->dropIndex(['jour']);
            $table->dropIndex(['numero_seance']);
            $table->dropIndex(['classe_id', 'jour', 'numero_seance']);
        });

        Schema::table('absences', function (Blueprint $table) {
            $table->dropIndex(['eleve_id']);
            $table->dropIndex(['annee_scolaire_id']);
            $table->dropIndex(['date']);
            $table->dropIndex(['eleve_id', 'date']);
        });
    }
};
