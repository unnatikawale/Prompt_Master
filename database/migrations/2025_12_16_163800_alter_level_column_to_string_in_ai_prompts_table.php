<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ai_prompts', function (Blueprint $table) {
            DB::statement("ALTER TABLE `ai_prompts` MODIFY `level` VARCHAR(255) NOT NULL");
        });
    }

    public function down(): void
    {
        Schema::table('ai_prompts', function (Blueprint $table) {
            DB::statement("UPDATE `ai_prompts` SET `level` = 'beginner' WHERE `level` NOT IN ('beginner','intermediate','expert') OR `level` IS NULL");
            DB::statement("ALTER TABLE `ai_prompts` MODIFY `level` ENUM('beginner','intermediate','expert') NOT NULL DEFAULT 'beginner'");
        });
    }
};
