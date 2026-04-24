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
    Schema::table('communication_messages', function (Blueprint $table) {
        $table->boolean('edited')->default(false);
        $table->timestamp('deleted_at')->nullable(); // simple soft delete (manual)
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::table('communication_messages', function (Blueprint $table) {
        $table->dropColumn(['edited', 'deleted_at']);
    });
}
};
