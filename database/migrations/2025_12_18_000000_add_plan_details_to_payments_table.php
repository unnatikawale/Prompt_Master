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
        if (Schema::hasTable('payments')) {
            Schema::table('payments', function (Blueprint $table) {
                if (!Schema::hasColumn('payments', 'plan_name')) {
                    $table->string('plan_name')->nullable()->after('status');
                }
                if (!Schema::hasColumn('payments', 'plan_id')) {
                    $table->string('plan_id')->nullable()->after('status'); // approximate position
                }
                if (!Schema::hasColumn('payments', 'billing_cycle')) {
                    $table->string('billing_cycle')->nullable()->after('status');
                }
                if (!Schema::hasColumn('payments', 'billing_type')) {
                    $table->string('billing_type')->nullable()->after('status');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['plan_name', 'plan_id', 'billing_cycle', 'billing_type']);
        });
    }
};
