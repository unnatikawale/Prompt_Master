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
        Schema::create('applied_prompts', function (Blueprint $table) {
            $table->id();
            $table->text('input_text');
            $table->text('output_text')->nullable();
            $table->json('images')->nullable();
            $table->string('category')->nullable();
            $table->enum('pricing_type', ['free', 'paid'])->default('free');
            $table->decimal('price', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applied_prompts');
    }
};
