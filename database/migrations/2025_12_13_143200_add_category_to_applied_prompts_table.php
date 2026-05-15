<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('applied_prompts', 'category')) {
            Schema::table('applied_prompts', function (Blueprint $table) {
                $table->string('category')->nullable()->after('images');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('applied_prompts', 'category')) {
            Schema::table('applied_prompts', function (Blueprint $table) {
                $table->dropColumn('category');
            });
        }
    }
};
