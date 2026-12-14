<?php

namespace Database\Seeders;

use App\Models\RiskThreshold;
use App\Models\Semester;
use App\Models\User;
use Illuminate\Database\Seeder;

class RiskThresholdSeeder extends Seeder
{
    public function run(): void
    {
        $activeSemester = Semester::where('code', '20261')->first();
        $admin = User::where('email', 'admin@upi.edu')->first();

        if (! $activeSemester) {
            return;
        }

        RiskThreshold::updateOrCreate(
            ['semester_id' => $activeSemester->id],
            [
                'min_attendance_safe' => 80.00,
                'min_attendance_warning' => 65.00,
                'min_score_safe' => 70.00,
                'min_score_warning' => 55.00,
                'attendance_weight' => 40,
                'score_weight' => 60,
                'updated_by' => $admin?->id,
            ]
        );
    }
}
