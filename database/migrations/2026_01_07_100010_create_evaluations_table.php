<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('matiere_id')->constrained('matieres')->onDelete('cascade');
            $table->foreignId('classe_id')->constrained('classes')->onDelete('cascade');
            $table->foreignId('annee_scolaire_id')->constrained('annee_scolaires')->onDelete('cascade');
            $table->string('libelle')->comment('Ex: Devoir 1, Examen Semester 1');
            $table->enum('type', ['devoir', 'examen', 'tp', 'composition', 'interrogation', 'controle']);
            $table->decimal('coefficient', 5, 2)->default(1);
            $table->date('date_evaluation');
            $table->unsignedInteger('duree_minutes')->nullable();
            $table->text('description')->nullable();
            $table->boolean('valide')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
