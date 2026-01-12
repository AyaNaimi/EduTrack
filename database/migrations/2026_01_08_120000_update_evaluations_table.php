<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('evaluations', function (Blueprint $table) {
            // Check if we need to rename libelle to titre
            if (Schema::hasColumn('evaluations', 'libelle') && !Schema::hasColumn('evaluations', 'titre')) {
                $table->renameColumn('libelle', 'titre');
            }

            // Add titre column if it doesn't exist (for fresh databases)
            if (!Schema::hasColumn('evaluations', 'libelle') && !Schema::hasColumn('evaluations', 'titre')) {
                $table->string('titre')->nullable()->comment('Titre de l\'évaluation');
            }

            // Add missing columns only if they don't exist
            if (!Schema::hasColumn('evaluations', 'professeur_id')) {
                $table->foreignId('professeur_id')->nullable()->constrained('professeurs')->onDelete('set null');
            }

            if (!Schema::hasColumn('evaluations', 'periode')) {
                $table->string('periode')->nullable()->comment('semestre1, semestre2, trimestre1, trimestre2, trimestre3, annuel');
            }

            if (!Schema::hasColumn('evaluations', 'max_note')) {
                $table->decimal('max_note', 5, 2)->default(20)->comment('Note maximale de l\'évaluation');
            }
        });

        // Update enum to include additional types (MySQL specific)
        try {
            DB::statement("ALTER TABLE evaluations MODIFY COLUMN type ENUM('devoir', 'examen', 'tp', 'composition', 'interrogation', 'controle', 'projet', 'oral') NOT NULL");
        } catch (\Exception $e) {
            // If it fails, the enum might already be updated
        }
    }

    public function down(): void
    {
        Schema::table('evaluations', function (Blueprint $table) {
            // Only revert if we added the columns
            if (Schema::hasColumn('evaluations', 'titre') && Schema::hasColumn('evaluations', 'libelle')) {
                // Both exist, don't rename
            } elseif (Schema::hasColumn('evaluations', 'titre') && !Schema::hasColumn('evaluations', 'libelle')) {
                $table->renameColumn('titre', 'libelle');
            }

            $table->dropForeign(['professeur_id']);
            $table->dropColumn(['professeur_id', 'periode', 'max_note']);
        });

        try {
            DB::statement("ALTER TABLE evaluations MODIFY COLUMN type ENUM('devoir', 'examen', 'tp', 'composition', 'interrogation', 'controle') NOT NULL");
        } catch (\Exception $e) {
            // Ignore
        }
    }
};
