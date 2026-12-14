<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guidance_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('advisorship_id')->constrained()->cascadeOnDelete();
            $table->foreignId('consultation_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('advisor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->date('guidance_date')->index();
            $table->text('problem_summary');
            $table->text('solution_notes');
            $table->text('follow_up_plan')->nullable();
            $table->enum('risk_level_snapshot', ['aman', 'perlu_perhatian', 'kritis'])->default('aman');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guidance_logs');
    }
};
