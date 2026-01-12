<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('evaluations', function (Blueprint $table) {
            if (!Schema::hasColumn('evaluations', 'professeur_id')) {
                $table->foreignId('professeur_id')->nullable()->after('classe_id');
                $table->foreign('professeur_id')->references('id')->on('professeurs')->onDelete('set null');
            }
        });
    }

    public function down(): void
    {
        Schema::table('evaluations', function (Blueprint $table) {
            if (Schema::hasColumn('evaluations', 'professeur_id')) {
                $table->dropForeign(['professeur_id']);
                $table->dropColumn('professeur_id');
            }
        });
    }
};
