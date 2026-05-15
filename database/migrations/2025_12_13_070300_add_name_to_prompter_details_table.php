<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('prompter_details', function (Blueprint $table) {
            // Add name as nullable to avoid breaking existing rows
            if (!Schema::hasColumn('prompter_details', 'name')) {
                $table->string('name')->nullable()->after('id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prompter_details', function (Blueprint $table) {
            if (Schema::hasColumn('prompter_details', 'name')) {
                $table->dropColumn('name');
            }
        });
    }
};
