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
            // Drop legacy card-related columns
            if (Schema::hasColumn('prompter_details', 'card_last4')) {
                $table->dropColumn('card_last4');
            }
            if (Schema::hasColumn('prompter_details', 'expiry_month')) {
                $table->dropColumn('expiry_month');
            }
            if (Schema::hasColumn('prompter_details', 'expiry_year')) {
                $table->dropColumn('expiry_year');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prompter_details', function (Blueprint $table) {
            // Recreate the dropped columns (nullable as originally created)
            if (!Schema::hasColumn('prompter_details', 'card_last4')) {
                $table->string('card_last4', 4)->nullable()->after('prompt_content');
            }
            if (!Schema::hasColumn('prompter_details', 'expiry_month')) {
                $table->string('expiry_month', 2)->nullable()->after('card_last4');
            }
            if (!Schema::hasColumn('prompter_details', 'expiry_year')) {
                $table->string('expiry_year', 2)->nullable()->after('expiry_month');
            }
        });
    }
};
