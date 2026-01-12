<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('professeurs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('matiere_principale')->nullable();
            $table->string('grade')->nullable();
            $table->string('telephone_bureau')->nullable();
            $table->timestamps();
        });

        Schema::create('matiere_professeur', function (Blueprint $table) {
            $table->foreignId('matiere_id')->constrained('matieres')->onDelete('cascade');
            $table->foreignId('professeur_id')->constrained('professeurs')->onDelete('cascade');
            $table->primary(['matiere_id', 'professeur_id']);
        });

        Schema::create('classe_professeur', function (Blueprint $table) {
            $table->foreignId('classe_id')->constrained('classes')->onDelete('cascade');
            $table->foreignId('professeur_id')->constrained('professeurs')->onDelete('cascade');
            $table->primary(['classe_id', 'professeur_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classe_professeur');
        Schema::dropIfExists('matiere_professeur');
        Schema::dropIfExists('professeurs');
    }
};
