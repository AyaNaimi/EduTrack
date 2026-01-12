<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matieres', function (Blueprint $table) {
            $table->id();
            $table->string('libelle')->comment('Ex: Programmation Web, Base de données');
            $table->string('code')->unique();
            $table->text('description')->nullable();
            $table->decimal('coefficient', 5, 2)->default(1);
            $table->unsignedInteger('horaire_hebdomadaire')->default(0);
            $table->timestamps();
        });

        Schema::create('matiere_specialite', function (Blueprint $table) {
            $table->foreignId('matiere_id')->constrained('matieres')->onDelete('cascade');
            $table->foreignId('specialite_id')->constrained('specialites')->onDelete('cascade');
            $table->primary(['matiere_id', 'specialite_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matiere_specialite');
        Schema::dropIfExists('matieres');
    }
};
