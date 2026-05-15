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
        Schema::table('prompter_details', function (Blueprint $table) {
            // New bank fields
            $table->string('bank_name')->nullable();
            $table->string('bank_code_ifsc', 11)->nullable();
            $table->string('recipient_name')->nullable();
            // account numbers may contain leading zeros; store as string
            $table->string('account_number', 32)->nullable();
            $table->string('upi_id', 64)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prompter_details', function (Blueprint $table) {
            $table->dropColumn([
                'bank_name',
                'bank_code_ifsc',
                'recipient_name',
                'account_number',
                'upi_id',
            ]);
        });
    }
};
