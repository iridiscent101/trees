<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Add the trivia shown on a public tree profile.
 *
 * These describe the kind of tree rather than one planting, so they live on
 * species: the name elders use for a narra is the same for every narra on
 * campus. The existing local_name column holds the current vernacular name,
 * while traditional_name records the older term the note asked for.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('species', function (Blueprint $table) {
            $table->string('traditional_name')->nullable()->after('local_name');
            $table->text('wildlife_supported')->nullable()->after('educational_value');
            $table->text('environmental_benefits')->nullable()->after('wildlife_supported');
        });
    }

    public function down(): void
    {
        Schema::table('species', function (Blueprint $table) {
            $table->dropColumn(['traditional_name', 'wildlife_supported', 'environmental_benefits']);
        });
    }
};
