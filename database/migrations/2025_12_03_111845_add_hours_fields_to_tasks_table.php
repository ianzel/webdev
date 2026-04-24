<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->decimal('hours_worked', 6, 2)->nullable()->after('proof_notes');
            $table->boolean('hours_approved')->default(false)->after('hours_worked');
            $table->timestamp('hours_approved_at')->nullable()->after('hours_approved');
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn(['hours_worked', 'hours_approved', 'hours_approved_at']);
        });
    }
};
