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
        // First, remove any duplicate mobile numbers if they exist
        $duplicates = \DB::table('admindetails')
            ->select('mobile_number', \DB::raw('COUNT(*) as count'))
            ->groupBy('mobile_number')
            ->having('count', '>', 1)
            ->get();

        foreach ($duplicates as $duplicate) {
            // Keep the first record and delete the rest
            $records = \DB::table('admindetails')
                ->where('mobile_number', $duplicate->mobile_number)
                ->orderBy('id')
                ->skip(1) // Skip the first record
                ->take(PHP_INT_MAX) // Take all remaining records
                ->pluck('id');

            \DB::table('admindetails')->whereIn('id', $records)->delete();
        }

        // Add unique constraint
        Schema::table('admindetails', function (Blueprint $table) {
            $table->unique('mobile_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admindetails', function (Blueprint $table) {
            $table->dropUnique(['mobile_number']);
        });
    }
};
