<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // For SQLite, we need to recreate the table since it doesn't support MODIFY COLUMN
        Schema::table('evaluations', function (Blueprint $table) {
            // Add a temporary column
            $table->string('type_temp')->default('controle')->after('type');
        });

        // Copy data from old column to new column
        DB::statement("UPDATE evaluations SET type_temp = type");

        // Drop the old column
        Schema::table('evaluations', function (Blueprint $table) {
            $table->dropColumn('type');
        });

        // Rename the temporary column to the original name
        Schema::table('evaluations', function (Blueprint $table) {
            $table->renameColumn('type_temp', 'type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // For SQLite, we need to recreate the table since it doesn't support MODIFY COLUMN
        Schema::table('evaluations', function (Blueprint $table) {
            // Add a temporary column
            $table->string('type_temp')->default('controle')->after('type');
        });

        // Copy data from old column to new column
        DB::statement("UPDATE evaluations SET type_temp = type");

        // Drop the old column
        Schema::table('evaluations', function (Blueprint $table) {
            $table->dropColumn('type');
        });

        // Rename the temporary column to the original name
        Schema::table('evaluations', function (Blueprint $table) {
            $table->renameColumn('type_temp', 'type');
        });
    }
};
