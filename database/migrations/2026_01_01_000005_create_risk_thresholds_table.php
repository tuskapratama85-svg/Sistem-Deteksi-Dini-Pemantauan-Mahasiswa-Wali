<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('risk_thresholds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('semester_id')->unique()->constrained()->cascadeOnDelete();
            $table->decimal('min_attendance_safe', 5, 2)->default(80.00);
            $table->decimal('min_attendance_warning', 5, 2)->default(65.00);
            $table->decimal('min_score_safe', 5, 2)->default(70.00);
            $table->decimal('min_score_warning', 5, 2)->default(55.00);
            $table->unsignedTinyInteger('attendance_weight')->default(40);
            $table->unsignedTinyInteger('score_weight')->default(60);
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('risk_thresholds');
    }
};
