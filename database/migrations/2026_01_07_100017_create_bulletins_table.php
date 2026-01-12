<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bulletins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('eleve_id')->constrained('eleves')->onDelete('cascade');
            $table->foreignId('annee_scolaire_id')->constrained('annee_scolaires')->onDelete('cascade');
            $table->enum('periode', ['semestre1', 'semestre2', 'annuel']);
            $table->decimal('moyenne_generale', 5, 2)->nullable();
            $table->unsignedInteger('rang')->nullable();
            $table->unsignedInteger('total_eleves')->nullable();
            $table->unsignedInteger('total_absences')->nullable();
            $table->unsignedInteger('total_retards')->nullable();
            $table->text('appreciation')->nullable();
            $table->string('fichier_path')->nullable();
            $table->boolean('signe')->default(false);
            $table->timestamps();

            $table->unique(['eleve_id', 'annee_scolaire_id', 'periode'], 'unique_bulletin_eleve_periode');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bulletins');
    }
};
