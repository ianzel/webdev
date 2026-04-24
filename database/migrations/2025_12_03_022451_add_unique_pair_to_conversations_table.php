<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            // protects against duplicate conversations for the same pair
            try {
                $table->unique(['volunteer_id', 'volunteer2_id', 'is_admin_chat'], 'conversations_pair_unique');
            } catch (\Throwable $e) {
                // ignore if index already exists
            }
        });
    }

    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            try {
                $table->dropUnique('conversations_pair_unique');
            } catch (\Throwable $e) {
                // ignore
            }
        });
    }
};
