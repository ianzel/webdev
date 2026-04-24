<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('availabilities', function (Blueprint $table) {
            if (!Schema::hasColumn('availabilities', 'days')) {
                $table->string('days', 255)->nullable()->after('volunteer_id');
            }

            if (!Schema::hasColumn('availabilities', 'time_range')) {
                $table->string('time_range', 255)->nullable()->after('days');
            }

            // notes column might already exist; add only if missing
            if (!Schema::hasColumn('availabilities', 'notes')) {
                $table->text('notes')->nullable()->after('time_range');
            }
        });
    }

    public function down(): void
    {
        Schema::table('availabilities', function (Blueprint $table) {
            if (Schema::hasColumn('availabilities', 'days')) {
                $table->dropColumn('days');
            }
            if (Schema::hasColumn('availabilities', 'time_range')) {
                $table->dropColumn('time_range');
            }
            // We won't drop notes in down() to avoid deleting existing data unexpectedly
        });
    }
};
