<?php

namespace Database\Seeders;

use App\Models\Advisorship;
use App\Models\Semester;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdvisorshipSeeder extends Seeder
{
    public function run(): void
    {
        $semester = Semester::where('code', '20261')->first();
        $wali1 = User::where('email', 'dosenwali1@upi.edu')->first();
        $wali2 = User::where('email', 'dosenwali2@upi.edu')->first();

        if (! $semester || ! $wali1 || ! $wali2) {
            return;
        }

        $mapping = [
            'tuska@upi.edu' => $wali1->id,
            'aulia@upi.edu' => $wali1->id,
            'dimas@upi.edu' => $wali1->id,
            'nanda@upi.edu' => $wali1->id,
            'fajar@upi.edu' => $wali2->id,
            'citra@upi.edu' => $wali2->id,
        ];

        foreach ($mapping as $studentEmail => $advisorId) {
            $student = User::where('email', $studentEmail)->first();
            if (! $student) {
                continue;
            }

            Advisorship::updateOrCreate(
                [
                    'student_id' => $student->id,
                    'semester_id' => $semester->id,
                ],
                [
                    'advisor_id' => $advisorId,
                    'status' => 'aktif',
                ]
            );
        }
    }
}
