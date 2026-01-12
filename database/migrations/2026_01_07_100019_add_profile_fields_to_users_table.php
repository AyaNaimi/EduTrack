<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'telephone')) {
                $table->string('telephone')->nullable()->after('password');
            }
            if (!Schema::hasColumn('users', 'adresse')) {
                $table->string('adresse')->nullable()->after('telephone');
            }
            if (!Schema::hasColumn('users', 'sexe')) {
                $table->string('sexe')->nullable()->after('adresse');
            }
            if (!Schema::hasColumn('users', 'date_naissance')) {
                $table->date('date_naissance')->nullable()->after('sexe');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'date_naissance')) {
                $table->dropColumn('date_naissance');
            }
            if (Schema::hasColumn('users', 'sexe')) {
                $table->dropColumn('sexe');
            }
            if (Schema::hasColumn('users', 'adresse')) {
                $table->dropColumn('adresse');
            }
            if (Schema::hasColumn('users', 'telephone')) {
                $table->dropColumn('telephone');
            }
        });
    }
};

