<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('prompter_details', function (Blueprint $table) {
            $table->text('criteria')->nullable()->after('prompt_content');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prompter_details', function (Blueprint $table) {
            $table->dropColumn('criteria');
        });
    }
};
