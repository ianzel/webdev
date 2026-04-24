<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('volunteers', function (Blueprint $table) {
            // All optional (nullable) so no errors on existing records
            if (!Schema::hasColumn('volunteers', 'photo')) {
                $table->string('photo')->nullable()->after('contact');
            }

            if (!Schema::hasColumn('volunteers', 'address')) {
                $table->string('address')->nullable()->after('photo');
            }

            if (!Schema::hasColumn('volunteers', 'bio')) {
                $table->text('bio')->nullable()->after('address');
            }

            if (!Schema::hasColumn('volunteers', 'emergency_name')) {
                $table->string('emergency_name')->nullable()->after('bio');
            }

            if (!Schema::hasColumn('volunteers', 'emergency_phone')) {
                $table->string('emergency_phone')->nullable()->after('emergency_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('volunteers', function (Blueprint $table) {
            if (Schema::hasColumn('volunteers', 'emergency_phone')) {
                $table->dropColumn('emergency_phone');
            }
            if (Schema::hasColumn('volunteers', 'emergency_name')) {
                $table->dropColumn('emergency_name');
            }
            if (Schema::hasColumn('volunteers', 'bio')) {
                $table->dropColumn('bio');
            }
            if (Schema::hasColumn('volunteers', 'address')) {
                $table->dropColumn('address');
            }
            if (Schema::hasColumn('volunteers', 'photo')) {
                $table->dropColumn('photo');
            }
        });
    }
};
