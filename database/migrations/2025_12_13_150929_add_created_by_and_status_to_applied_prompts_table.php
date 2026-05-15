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
        Schema::table('applied_prompts', function (Blueprint $table) {
            $table->string('created_by')->nullable()->after('price');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->after('created_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('applied_prompts', function (Blueprint $table) {
            $table->dropColumn(['created_by', 'stajtus']);
        });
    }
};
