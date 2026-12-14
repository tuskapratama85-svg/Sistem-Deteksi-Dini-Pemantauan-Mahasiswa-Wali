<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Semester;
use App\Models\User;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $semester = Semester::where('code', '20261')->first();
        $pengampu1 = User::where('email', 'pengampu1@upi.edu')->first();
        $pengampu2 = User::where('email', 'pengampu2@upi.edu')->first();

        if (! $semester || ! $pengampu1 || ! $pengampu2) {
            return;
        }

        $coursesData = [
            [
                'code' => 'IK301',
                'name' => 'Pemrograman Internet',
                'sks' => 3,
                'type' => 'teori_praktikum',
                'lecturer_id' => $pengampu1->id,
            ],
            [
                'code' => 'IK202',
                'name' => 'Struktur Data',
                'sks' => 3,
                'type' => 'teori_praktikum',
                'lecturer_id' => $pengampu1->id,
            ],
            [
                'code' => 'IK204',
                'name' => 'Basis Data',
                'sks' => 3,
                'type' => 'teori_praktikum',
                'lecturer_id' => $pengampu2->id,
            ],
            [
                'code' => 'IK305',
                'name' => 'Rekayasa Perangkat Lunak',
                'sks' => 3,
                'type' => 'teori',
                'lecturer_id' => $pengampu2->id,
            ],
        ];

        $studentIds = User::where('role', User::ROLE_MAHASISWA)->pluck('id')->all();

        foreach ($coursesData as $item) {
            $course = Course::updateOrCreate(
                ['code' => $item['code']],
                array_merge($item, ['semester_id' => $semester->id])
            );

            $course->students()->syncWithoutDetaching($studentIds);
        }
    }
}
