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
        if (Schema::hasTable('applied_prompts') && !Schema::hasColumn('applied_prompts', 'process')) {
            Schema::table('applied_prompts', function (Blueprint $table) {
                $table->text('process')->nullable()->after('output_text');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applied_prompts', function (Blueprint $table) {
            $table->dropColumn('process');
        });
    }
};
