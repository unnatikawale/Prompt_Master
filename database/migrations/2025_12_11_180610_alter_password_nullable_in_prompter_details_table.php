<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Make password column nullable
        DB::statement("ALTER TABLE prompter_details MODIFY password VARCHAR(255) NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to NOT NULL (may fail if NULLs exist)
        DB::statement("ALTER TABLE prompter_details MODIFY password VARCHAR(255) NOT NULL");
    }
};
