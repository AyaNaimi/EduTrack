<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('eleve_id')->constrained('eleves')->onDelete('cascade');
            $table->foreignId('seance_id')->constrained('emploi_du_temps')->onDelete('cascade');
            $table->date('date_absence');
            $table->unsignedInteger('duree_minutes')->default(60);
            $table->enum('type', ['absence', 'retard']);
            $table->integer('minutes_retard')->nullable()->comment('Pour les retards uniquement');
            $table->boolean('justifiee')->default(false);
            $table->text('motif')->nullable();
            $table->foreignId('professeur_id')->nullable()->constrained('professeurs')->nullOnDelete();
            $table->timestamps();

            $table->unique(['eleve_id', 'seance_id'], 'unique_absence_eleve_seance');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absences');
    }
};
