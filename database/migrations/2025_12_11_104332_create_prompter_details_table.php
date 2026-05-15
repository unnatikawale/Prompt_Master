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
        Schema::create('prompter_details', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('mobile_number', 10)->index();
            $table->string('password'); // hashed password
            $table->text('prompt_experience');
            $table->text('prompt_content');
            $table->string('card_last4', 4)->nullable(); // store only last 4 digits
            $table->string('expiry_month', 2)->nullable(); // '01' .. '12'
            $table->string('expiry_year', 2)->nullable();  // two-digit year e.g. '25'
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prompter_details');
    }
};
