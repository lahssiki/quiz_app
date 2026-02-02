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
        Schema::create('test_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('test_id')->constrained()->cascadeOnDelete();
            $table->foreignId('candidate_id')->constrained()->cascadeOnDelete();
            $table->string('token', 64)->unique();                   // Access
            $table->timestamp('scheduled_at')->nullable();           // Add this
            $table->timestamp('started_at')->nullable();                       // Timing
            $table->timestamp('finished_at')->nullable();
            $table->enum('status', ['pending', 'started', 'finished'])->default('pending'); // Flags
            $table->boolean('confirmation_sent')->default(false);
            $table->boolean('reminder_sent')->default(false);
            $table->float('score')->nullable();
            $table->timestamp('completed_at')->nullable();                       
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('test_assignments');
    }
};
