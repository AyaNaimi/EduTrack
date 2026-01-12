<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('libelle')->comment('Ex: DD-101, RI-201');
            $table->string('nom')->comment('Ex: Classe de DD 1ère année');
            $table->foreignId('specialite_id')->constrained('specialites')->onDelete('cascade');
            $table->unsignedInteger('capacite')->default(30);
            $table->string('salle')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};
