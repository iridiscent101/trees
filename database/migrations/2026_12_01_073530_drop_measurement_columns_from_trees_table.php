<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Drop the per-tree measurement columns.
 *
 * Whoever holds the inventory data cannot establish when an existing tree was
 * planted, nor measure its trunk and height reliably, so these were recorded as
 * guesses. Measurements still belong on tree_monitorings, where each value is
 * tied to the date it was observed. Date planted stays on the tree record for
 * newly planted trees.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('trees', function (Blueprint $table) {
            $table->dropColumn(['trunk_diameter_cm', 'estimated_height_m', 'estimated_age_years']);
        });
    }

    /**
     * Restore the columns. Any values they held are not recoverable.
     */
    public function down(): void
    {
        Schema::table('trees', function (Blueprint $table) {
            $table->decimal('trunk_diameter_cm', 7, 2)->nullable()->after('longitude');
            $table->decimal('estimated_height_m', 6, 2)->nullable()->after('trunk_diameter_cm');
            $table->unsignedSmallInteger('estimated_age_years')->nullable()->after('estimated_height_m');
        });
    }
};
