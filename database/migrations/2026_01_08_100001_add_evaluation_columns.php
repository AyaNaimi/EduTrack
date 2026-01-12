<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('evaluations', function (Blueprint $table) {
            // Add missing columns
            if (!Schema::hasColumn('evaluations', 'professeur_id')) {
                $table->foreignId('professeur_id')->nullable()->constrained('professeurs')->onDelete('cascade');
            }
            
            if (!Schema::hasColumn('evaluations', 'periode')) {
                $table->enum('periode', ['semestre1', 'semestre2', 'trimestre1', 'trimestre2', 'trimestre3', 'annuel'])->nullable();
            }
            
            if (!Schema::hasColumn('evaluations', 'max_note')) {
                $table->decimal('max_note', 5, 2)->default(20);
            }

            // Rename libelle to titre if needed
            if (Schema::hasColumn('evaluations', 'libelle') && !Schema::hasColumn('evaluations', 'titre')) {
                $table->renameColumn('libelle', 'titre');
            }
        });
    }

    public function down(): void
    {
        Schema::table('evaluations', function (Blueprint $table) {
            if (Schema::hasColumn('evaluations', 'titre') && Schema::hasColumn('evaluations', 'libelle')) {
                $table->renameColumn('titre', 'libelle');
            }
            
            $table->dropColumn(['periode', 'max_note']);
            
            $table->dropForeign(['professeur_id']);
            $table->dropColumn('professeur_id');
        });
    }
};
