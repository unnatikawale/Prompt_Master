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
        Schema::create('prompt_used', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('prompt_id');
            $table->text('input_text');
            $table->text('output_text')->nullable();
            $table->string('output_image')->nullable();
            $table->string('category');
            $table->string('level')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->timestamp('used_at')->useCurrent();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('prompt_id')->references('id')->on('ai_prompts')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prompt_used');
    }
};
