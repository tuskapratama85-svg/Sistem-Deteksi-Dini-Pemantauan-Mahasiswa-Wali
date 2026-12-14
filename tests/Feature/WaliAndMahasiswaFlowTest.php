<?php

namespace Tests\Feature;

use App\Models\Consultation;
use App\Models\GuidanceLog;
use App\Models\RiskAssessment;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WaliAndMahasiswaFlowTest extends TestCase
{
    use RefreshDatabase;

    protected User $wali1;
    protected User $wali2;
    protected User $dimas;
    protected User $fajar;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->wali1 = User::where('email', 'dosenwali1@upi.edu')->firstOrFail();
        $this->wali2 = User::where('email', 'dosenwali2@upi.edu')->firstOrFail();
        $this->dimas = User::where('email', 'dimas@upi.edu')->firstOrFail();
        $this->fajar = User::where('email', 'fajar@upi.edu')->firstOrFail();
    }

    public function test_advisor_cannot_view_another_advisors_advisee_idor(): void
    {
        // Fajar adalah mahasiswa bimbingan wali2, bukan wali1
        $this->actingAs($this->wali1)
            ->get(route('wali.advisees.show', $this->fajar))
            ->assertStatus(403);
    }

    public function test_gemini_advisor_endpoint_saves_summary_with_api_and_fallback(): void
    {
        // 1. Test rule-based fallback (tanpa API key)
        config(['services.gemini.api_key' => '']);

        $this->actingAs($this->wali1)
            ->post(route('wali.advisees.ai', $this->dimas))
            ->assertRedirect(route('wali.advisees.show', $this->dimas));

        $ra = RiskAssessment::where('student_id', $this->dimas->id)->firstOrFail();
        $this->assertNotEmpty($ra->ai_summary);
        $this->assertNotEmpty($ra->ai_recommendation);

        // 2. Test mocked Gemini API response
        config(['services.gemini.api_key' => 'fake-test-key']);
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                [
                                    'text' => json_encode([
                                        'summary' => 'Ringkasan Gemini mock untuk Dimas.',
                                        'recommendations' => [
                                            'Langkah bimbingan mock 1',
                                            'Langkah bimbingan mock 2',
                                            'Langkah bimbingan mock 3',
                                        ],
                                    ]),
                                ],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $this->actingAs($this->wali1)
            ->post(route('wali.advisees.ai', $this->dimas))
            ->assertRedirect(route('wali.advisees.show', $this->dimas));

        $this->assertSame('Ringkasan Gemini mock untuk Dimas.', $ra->fresh()->ai_summary);
    }

    public function test_student_consultation_lifecycle_and_advisor_logbook_and_pdf(): void
    {
        // Mahasiswa mengajukan konsultasi
        $this->actingAs($this->dimas)->post(route('mahasiswa.consultations.store'), [
            'requested_date' => now()->addDays(3)->toDateString(),
            'requested_time' => '09:30',
            'topic' => 'Konsultasi Nilai Praktikum',
            'description' => 'Saya ingin mendiskusikan rencana perbaikan praktikum dan presensi.',
        ])->assertRedirect(route('mahasiswa.consultations.index'));

        $consultation = Consultation::where('student_id', $this->dimas->id)
            ->where('topic', 'Konsultasi Nilai Praktikum')
            ->firstOrFail();

        // Mahasiswa lain tidak bisa mengedit konsultasi Dimas
        $this->actingAs($this->fajar)
            ->get(route('mahasiswa.consultations.edit', $consultation))
            ->assertStatus(403);

        // Mahasiswa bisa mengedit saat status masih 'menunggu'
        $this->actingAs($this->dimas)->put(route('mahasiswa.consultations.update', $consultation), [
            'requested_date' => now()->addDays(4)->toDateString(),
            'requested_time' => '10:30',
            'topic' => 'Konsultasi Nilai Praktikum Diperbarui',
            'description' => 'Memperbarui rincian kendala praktikum dan presensi.',
        ])->assertRedirect(route('mahasiswa.consultations.index'));

        // Dosen Wali menyetujui konsultasi
        $this->actingAs($this->wali1)->patch(route('wali.consultations.update', $consultation), [
            'status' => 'disetujui',
            'advisor_notes' => 'Silakan hadir di ruang FPMIPA.',
        ])->assertRedirect(route('wali.consultations.index'));

        // Setelah disetujui, mahasiswa tidak bisa mengubah/membatalkan
        $this->actingAs($this->dimas)->delete(route('mahasiswa.consultations.destroy', $consultation))
            ->assertRedirect(route('mahasiswa.consultations.index'));
        $this->assertDatabaseHas('consultations', ['id' => $consultation->id]);

        // Dosen Wali mencatat logbook bimbingan
        $this->actingAs($this->wali1)->post(route('wali.logs.store'), [
            'student_id' => $this->dimas->id,
            'consultation_id' => $consultation->id,
            'guidance_date' => now()->toDateString(),
            'problem_summary' => 'Kehadiran turun akibat jadwal bentrok pekerjaan.',
            'solution_notes' => 'Menyusun jadwal prioritas kuliah dan remedial praktikum.',
            'follow_up_plan' => 'Evaluasi ulang 2 minggu ke depan.',
        ])->assertRedirect(route('wali.logs.index'));

        $this->assertDatabaseHas('guidance_logs', [
            'student_id' => $this->dimas->id,
            'consultation_id' => $consultation->id,
        ]);
        $this->assertSame('selesai', $consultation->fresh()->status);

        // Ekspor PDF Dosen Wali & Mahasiswa
        $waliPdf = $this->actingAs($this->wali1)->get(route('wali.reports.pdf'));
        $waliPdf->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $waliPdf->headers->get('content-type'));

        $mhsPdf = $this->actingAs($this->dimas)->get(route('mahasiswa.reports.pdf'));
        $mhsPdf->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $mhsPdf->headers->get('content-type'));
    }
}
