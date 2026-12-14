<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('risk_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('semester_id')->constrained()->cascadeOnDelete();
            $table->decimal('attendance_rate', 5, 2)->default(100.00);
            $table->decimal('average_score', 5, 2)->default(100.00);
            $table->decimal('risk_score', 5, 2)->default(0.00);
            $table->enum('risk_level', ['aman', 'perlu_perhatian', 'kritis'])->default('aman')->index();
            $table->text('ai_summary')->nullable();
            $table->text('ai_recommendation')->nullable();
            $table->timestamp('ai_generated_at')->nullable();
            $table->timestamp('calculated_at')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'semester_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('risk_assessments');
    }
};
