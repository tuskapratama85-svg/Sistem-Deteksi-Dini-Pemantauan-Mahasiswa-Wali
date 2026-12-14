<?php

namespace Database\Seeders;

use App\Models\Advisorship;
use App\Models\Assessment;
use App\Models\Attendance;
use App\Models\Consultation;
use App\Models\Course;
use App\Models\GuidanceLog;
use App\Models\Semester;
use App\Models\User;
use App\Services\RiskCalculationService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AcademicDataSeeder extends Seeder
{
    public function run(): void
    {
        $semester = Semester::where('code', '20261')->first();
        if (! $semester) {
            return;
        }

        $courses = Course::where('semester_id', $semester->id)->orderBy('code')->get();
        $students = User::where('role', User::ROLE_MAHASISWA)->get()->keyBy('email');

        // Pola status presensi pertemuan 1..8 (8 entri per MK x 4 MK = 32 entri per mahasiswa)
        $attendancePatterns = [
            'tuska@upi.edu' => ['hadir', 'hadir', 'hadir', 'hadir', 'hadir', 'hadir', 'hadir', 'izin'],
            'aulia@upi.edu' => ['hadir', 'hadir', 'izin', 'hadir', 'alpa', 'hadir', 'hadir', 'alpa'],
            'dimas@upi.edu' => ['hadir', 'alpa', 'alpa', 'hadir', 'sakit', 'alpa', 'hadir', 'alpa'],
            'nanda@upi.edu' => ['hadir', 'alpa', 'hadir', 'alpa', 'alpa', 'hadir', 'izin', 'alpa'],
            'fajar@upi.edu' => ['hadir', 'hadir', 'hadir', 'hadir', 'sakit', 'hadir', 'hadir', 'hadir'],
            'citra@upi.edu' => ['hadir', 'hadir', 'alpa', 'hadir', 'izin', 'hadir', 'alpa', 'hadir'],
        ];

        // Profil nilai dasar per mahasiswa (Kuis 1, Kuis 2, Praktikum 1, UTS)
        $scoreProfiles = [
            'tuska@upi.edu' => [88, 90, 86, 88],
            'aulia@upi.edu' => [68, 62, 65, 62],
            'dimas@upi.edu' => [50, 44, 48, 43],
            'nanda@upi.edu' => [58, 52, 42, 49],
            'fajar@upi.edu' => [82, 85, 84, 86],
            'citra@upi.edu' => [69, 64, 67, 65],
        ];

        $baseDate = Carbon::parse('2026-09-07');

        foreach ($courses as $courseIndex => $course) {
            foreach ($students as $email => $student) {
                $pattern = $attendancePatterns[$email] ?? array_fill(0, 8, 'hadir');

                for ($m = 1; $m <= 8; $m++) {
                    $status = $pattern[($m - 1 + $courseIndex) % 8];
                    Attendance::updateOrCreate(
                        [
                            'course_id' => $course->id,
                            'student_id' => $student->id,
                            'meeting_number' => $m,
                        ],
                        [
                            'meeting_date' => $baseDate->copy()->addWeeks($m - 1)->addDays($courseIndex)->toDateString(),
                            'status' => $status,
                            'notes' => $status === 'alpa' ? 'Tidak hadir tanpa keterangan' : null,
                            'recorded_by' => $course->lecturer_id,
                        ]
                    );
                }

                $scores = $scoreProfiles[$email] ?? [80, 80, 80, 80];
                $components = [
                    ['type' => 'kuis', 'title' => 'Kuis 1', 'score' => $scores[0], 'weight' => 15],
                    ['type' => 'kuis', 'title' => 'Kuis 2', 'score' => max(0, min(100, $scores[1] - ($courseIndex === 0 ? 0 : 1))), 'weight' => 15],
                    ['type' => 'praktikum', 'title' => 'Praktikum 1', 'score' => $scores[2], 'weight' => 30],
                    ['type' => 'uts', 'title' => 'UTS', 'score' => $scores[3], 'weight' => 40],
                ];

                foreach ($components as $comp) {
                    Assessment::updateOrCreate(
                        [
                            'course_id' => $course->id,
                            'student_id' => $student->id,
                            'type' => $comp['type'],
                            'title' => $comp['title'],
                        ],
                        [
                            'score' => $comp['score'],
                            'weight' => $comp['weight'],
                            'recorded_by' => $course->lecturer_id,
                        ]
                    );
                }
            }
        }

        // Hitung ulang risiko dan generate early warnings
        app(RiskCalculationService::class)->recalculateForSemester($semester);

        // Tambahkan contoh pengajuan konsultasi & logbook bimbingan
        $dimas = $students->get('dimas@upi.edu');
        $aulia = $students->get('aulia@upi.edu');

        if ($dimas) {
            $dimasAdv = Advisorship::where('student_id', $dimas->id)->where('semester_id', $semester->id)->first();
            if ($dimasAdv) {
                Consultation::firstOrCreate(
                    [
                        'advisorship_id' => $dimasAdv->id,
                        'student_id' => $dimas->id,
                        'topic' => 'Kendala Presensi & Nilai UTS Pemrograman Internet',
                    ],
                    [
                        'advisor_id' => $dimasAdv->advisor_id,
                        'requested_date' => now()->addDays(2)->toDateString(),
                        'requested_time' => '10:00:00',
                        'description' => 'Saya mengalami kesulitan membagi waktu antara pekerjaan paruh waktu dan praktikum sehingga beberapa pertemuan terlewat.',
                        'status' => 'menunggu',
                    ]
                );
            }
        }

        if ($aulia) {
            $auliaAdv = Advisorship::where('student_id', $aulia->id)->where('semester_id', $semester->id)->first();
            if ($auliaAdv) {
                $auliaConsult = Consultation::firstOrCreate(
                    [
                        'advisorship_id' => $auliaAdv->id,
                        'student_id' => $aulia->id,
                        'topic' => 'Strategi Perbaikan Nilai Kuis Struktur Data',
                    ],
                    [
                        'advisor_id' => $auliaAdv->advisor_id,
                        'requested_date' => now()->subDays(5)->toDateString(),
                        'requested_time' => '13:30:00',
                        'description' => 'Ingin berkonsultasi mengenai metode belajar untuk meningkatkan nilai kuis dan praktikum menjelang paruh kedua semester.',
                        'status' => 'selesai',
                        'advisor_notes' => 'Disetujui, silakan hadir di Ruang Dosen FPMIPA lantai 2.',
                    ]
                );

                GuidanceLog::firstOrCreate(
                    [
                        'advisorship_id' => $auliaAdv->id,
                        'student_id' => $aulia->id,
                        'guidance_date' => now()->subDays(5)->toDateString(),
                    ],
                    [
                        'consultation_id' => $auliaConsult->id,
                        'advisor_id' => $auliaAdv->advisor_id,
                        'problem_summary' => 'Penurunan nilai Kuis 2 dan ketidakhadiran pada 2 pertemuan awal karena kendala transportasi.',
                        'solution_notes' => 'Disepakati jadwal belajar rutin kelompok 2x/minggu bersama asisten praktikum serta evaluasi tugas mingguan.',
                        'follow_up_plan' => 'Pemantauan ulang nilai Praktikum berikutnya dalam 2 minggu.',
                        'risk_level_snapshot' => 'perlu_perhatian',
                    ]
                );
            }
        }

        $tuska = $students->get('tuska@upi.edu');
        if ($tuska) {
            $tuskaAdv = Advisorship::where('student_id', $tuska->id)->where('semester_id', $semester->id)->first();
            if ($tuskaAdv) {
                GuidanceLog::firstOrCreate(
                    [
                        'advisorship_id' => $tuskaAdv->id,
                        'student_id' => $tuska->id,
                        'guidance_date' => now()->subDays(12)->toDateString(),
                    ],
                    [
                        'advisor_id' => $tuskaAdv->advisor_id,
                        'problem_summary' => 'Evaluasi rutin awal semester dan perencanaan target IPK.',
                        'solution_notes' => 'Performa sangat baik. Disarankan mempertahankan kehadiran dan mulai menyiapkan topik riset PKM/GEMASTIK.',
                        'follow_up_plan' => 'Follow up saat evaluasi pasca-UTS.',
                        'risk_level_snapshot' => 'aman',
                    ]
                );
            }
        }
    }
}
