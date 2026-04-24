<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('tasks', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->text('desc')->nullable();
        $table->string('location')->nullable();
        $table->string('priority')->default('Normal');   // Low, Medium, High
        $table->date('due')->nullable();

        $table->unsignedBigInteger('volunteer_id')->nullable();
        $table->foreign('volunteer_id')->references('id')->on('volunteers')->onDelete('set null');

        $table->string('progress')->default('Pending');  // Pending, Not Started, In Progress, Completed
        $table->boolean('accepted')->nullable();         // null = pending
        $table->string('proof_file')->nullable();
        $table->text('proof_notes')->nullable();
        $table->timestamp('proof_submitted_at')->nullable();

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
