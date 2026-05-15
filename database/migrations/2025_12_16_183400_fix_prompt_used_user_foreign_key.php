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
        Schema::table('prompt_used', function (Blueprint $table) {
            // Drop the incorrect foreign key
            // The name is typically prompt_used_user_id_foreign
            $table->dropForeign(['user_id']);

            // Add the correct foreign key referencing userdetails
            $table->foreign('user_id')
                ->references('id')
                ->on('userdetails')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prompt_used', function (Blueprint $table) {
            $table->dropForeign(['user_id']);

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
        });
    }
};
