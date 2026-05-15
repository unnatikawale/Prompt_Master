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
        Schema::table('userdetails', function (Blueprint $table) {
            $table->timestamp('last_activity')->nullable();
            $table->bigInteger('total_active_seconds')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('userdetails', function (Blueprint $table) {
            $table->dropColumn(['last_activity', 'total_active_seconds']);
        });
    }
};
