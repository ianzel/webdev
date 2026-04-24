<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
   public function up(): void
{
    if (Schema::hasTable('volunteer_certificates')) {
        return;
    }

    Schema::create('volunteer_certificates', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('volunteer_id');
        $table->string('certificate_no');
        $table->string('title')->default('Certificate of Volunteer Service');
        $table->unsignedInteger('completed_tasks')->default(0);
        $table->decimal('hours_total', 8, 2)->default(0);
        $table->timestamp('issued_at')->nullable();
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('volunteer_certificates');
    }
};
