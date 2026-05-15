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
        Schema::table('ai_prompts', function (Blueprint $table) {
            // Drop the foreign key constraint first
            $table->dropForeign(['created_by']);
            
            // Change the column type to string
            $table->string('created_by')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ai_prompts', function (Blueprint $table) {
            // Change the column back to unsignedBigInteger
            $table->unsignedBigInteger('created_by')->change();
            
            // Re-add the foreign key constraint
            $table->foreign('created_by')->references('id')->on('admindetails')->onDelete('cascade');
        });
    }
};
