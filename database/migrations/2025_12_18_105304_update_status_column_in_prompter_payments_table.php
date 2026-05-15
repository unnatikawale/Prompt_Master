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
        Schema::table('prompterpayments', function (Blueprint $table) {
            $table->string('status', 20)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prompterpayments', function (Blueprint $table) {
            // Since we can't determine the original type, we'll set it back to integer
            // You may need to adjust this if you need to rollback
            $table->integer('status')->change();
        });
    }
};
