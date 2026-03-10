<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Fix: the original migration had a unique constraint on ['user_id', 'course_id']
        // but course_id column doesn't exist in enrollments. Fix to use course_offering_id.
        if (Schema::hasTable('enrollments')) {
            return; // Table already exists, skip
        }

        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('course_offering_id')->constrained('course_offerings')->cascadeOnDelete();
            $table->enum('status', ['enrolled', 'withdrawn', 'passed', 'failed'])->default('enrolled');

            $table->timestamp('enrolled_at')->nullable();
            $table->timestamp('withdrawn_at')->nullable();

            $table->unique(['user_id', 'course_offering_id']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
