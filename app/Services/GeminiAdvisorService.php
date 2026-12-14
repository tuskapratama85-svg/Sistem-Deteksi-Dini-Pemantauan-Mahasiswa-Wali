<?php

namespace App\Services;

use App\Models\RiskAssessment;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class GeminiAdvisorService
{
    /**
     * Analisis pola performa mahasiswa dan hasilkan rekomendasi bimbingan via Gemini API
     * (dengan rule-based fallback jika API key kosong atau request gagal).
     *
     * @param  array<int, array<string, mixed>>  $courseBreakdown
     * @return array{summary: string, recommendations: array<int, string>, source: string}
     */
    public function analyzeStudent(User $student, RiskAssessment $riskAssessment, array $courseBreakdown): array
    {
        $apiKey = (string) config('services.gemini.api_key');
        $model = (string) config('services.gemini.model', 'gemini-2.0-flash');

        $result = null;
        $source = 'rule_based';

        if (trim($apiKey) !== '') {
            $result = $this->callGeminiApi($apiKey, $model, $student, $riskAssessment, $courseBreakdown);
            if ($result !== null) {
                $source = 'gemini';
            }
        }

        if ($result === null) {
            $result = $this->buildRuleBasedAnalysis($riskAssessment, $courseBreakdown);
        }

        $formattedRecommendations = collect($result['recommendations'])
            ->map(fn ($item, $index) => ($index + 1) . '. ' . trim((string) $item))
            ->implode("\n");

        $riskAssessment->update([
            'ai_summary' => $result['summary'],
            'ai_recommendation' => $formattedRecommendations,
            'ai_generated_at' => now(),
        ]);

        return [
            'summary' => $result['summary'],
            'recommendations' => $result['recommendations'],
            'source' => $source,
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $courseBreakdown
     * @return array{summary: string, recommendations: array<int, string>}|null
     */
    protected function callGeminiApi(
        string $apiKey,
        string $model,
        User $student,
        RiskAssessment $riskAssessment,
        array $courseBreakdown
    ): ?array {
        $payloadSummary = [
            'kode_mahasiswa' => 'MHS-' . substr(sha1((string) $student->id), 0, 6),
            'tingkat_risiko' => $riskAssessment->riskLevelLabel(),
            'skor_risiko' => (float) $riskAssessment->risk_score,
            'kehadiran_keseluruhan_persen' => (float) $riskAssessment->attendance_rate,
            'rata_rata_nilai_keseluruhan' => (float) $riskAssessment->average_score,
            'rincian_mata_kuliah' => collect($courseBreakdown)->map(fn ($row) => [
                'kode_mk' => $row['course_code'],
                'nama_mk' => $row['course_name'],
                'kehadiran_persen' => $row['attendance_rate'],
                'alpa' => $row['alpa'],
                'rata_nilai' => $row['average_score'],
                'komponen_nilai' => $row['assessments'],
            ])->values()->all(),
        ];

        $prompt = "Anda adalah konselor akademik senior di Program Studi Pendidikan Ilmu Komputer FPMIPA UPI.\n"
            . "Analisis data metrik akademik mahasiswa berikut (data telah dianonimkan) dan berikan strategi intervensi bimbingan akademik.\n\n"
            . "DATA AKADEMIK:\n"
            . json_encode($payloadSummary, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n\n"
            . "Balas HANYA dalam format JSON valid tanpa markdown fence dengan struktur tepat:\n"
            . "{\n"
            . "  \"summary\": \"Ringkasan pola penurunan performa atau kekuatan mahasiswa dalam 2-3 kalimat berbahasa Indonesia formal.\",\n"
            . "  \"recommendations\": [\n"
            . "    \"Langkah bimbingan konkret 1\",\n"
            . "    \"Langkah bimbingan konkret 2\",\n"
            . "    \"Langkah bimbingan konkret 3\",\n"
            . "    \"Langkah bimbingan konkret 4\"\n"
            . "  ]\n"
            . "}";

        try {
            $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

            $response = Http::timeout(15)
                ->acceptJson()
                ->post($endpoint, [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt],
                            ],
                        ],
                    ],
                    'generationConfig' => [
                        'temperature' => 0.4,
                        'responseMimeType' => 'application/json',
                    ],
                ]);

            if (! $response->successful()) {
                Log::warning('Gemini API returned non-200 status', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);

                return null;
            }

            $rawText = data_get($response->json(), 'candidates.0.content.parts.0.text');
            if (! is_string($rawText) || trim($rawText) === '') {
                return null;
            }

            $cleaned = preg_replace('/^```(?:json)?\s*|\s*```$/m', '', trim($rawText));
            $decoded = json_decode((string) $cleaned, true);

            if (
                ! is_array($decoded)
                || empty($decoded['summary'])
                || empty($decoded['recommendations'])
                || ! is_array($decoded['recommendations'])
            ) {
                return null;
            }

            return [
                'summary' => trim((string) $decoded['summary']),
                'recommendations' => array_values(array_slice(array_map('strval', $decoded['recommendations']), 0, 5)),
            ];
        } catch (Throwable $e) {
            Log::warning('Gemini API call failed: ' . $e->getMessage());

            return null;
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $courseBreakdown
     * @return array{summary: string, recommendations: array<int, string>}
     */
    protected function buildRuleBasedAnalysis(RiskAssessment $riskAssessment, array $courseBreakdown): array
    {
        $att = (float) $riskAssessment->attendance_rate;
        $score = (float) $riskAssessment->average_score;
        $level = $riskAssessment->risk_level;

        $lowestAttCourse = collect($courseBreakdown)->sortBy('attendance_rate')->first();
        $lowestScoreCourse = collect($courseBreakdown)->filter(fn ($r) => $r['has_assessments'])->sortBy('average_score')->first();

        $attNote = $lowestAttCourse
            ? "{$lowestAttCourse['course_name']} ({$lowestAttCourse['attendance_rate']}%)"
            : 'perkuliahan';
        $scoreNote = $lowestScoreCourse
            ? "{$lowestScoreCourse['course_name']} (rata-rata {$lowestScoreCourse['average_score']})"
            : 'evaluasi berkala';

        if ($level === 'kritis') {
            $summary = sprintf(
                'Mahasiswa berada pada kategori Kritis dengan tingkat kehadiran keseluruhan %.1f%% dan rata-rata nilai %.1f. Titik penurunan paling menonjol terlihat pada presensi di mata kuliah %s serta capaian evaluasi di %s sehingga memerlukan intervensi bimbingan segera sebelum UAS.',
                $att,
                $score,
                $attNote,
                $scoreNote
            );

            $recommendations = [
                "Jadwalkan sesi konseling tatap muka wajib bersama mahasiswa dalam 3 hari kerja untuk menggali kendala kehadiran pada {$attNote}.",
                "Susun kontrak belajar dan target pemulihan nilai kuis/praktikum/tugas pada mata kuliah {$scoreNote}.",
                'Koordinasikan informasi kendala mahasiswa dengan Dosen Pengampu terkait kemungkinan tugas remedial atau pendampingan praktikum.',
                'Lakukan evaluasi tindak lanjut 2 minggu setelah pertemuan bimbingan dan catat progresnya di logbook perwalian.',
            ];
        } elseif ($level === 'perlu_perhatian') {
            $summary = sprintf(
                'Performa mahasiswa masuk kategori Perlu Perhatian (kehadiran %.1f%%, rata-rata nilai %.1f). Terdapat indikasi penurunan bertahap terutama pada %s dan %s yang masih dapat diperbaiki melalui pendampingan terarah.',
                $att,
                $score,
                $attNote,
                $scoreNote
            );

            $recommendations = [
                "Lakukan sesi bimbingan akademik ringan untuk meninjau manajemen waktu dan strategi belajar pada {$scoreNote}.",
                "Ingatkan mahasiswa agar menjaga kehadiran minimal di atas ambang batas aman, khususnya pada {$attNote}.",
                'Sarankan mahasiswa mengikuti kelompok belajar atau asistensi praktikum prodi untuk materi yang nilainya masih di bawah standar.',
                'Pantau hasil evaluasi berkala berikutnya dalam 2–3 minggu ke depan.',
            ];
        } else {
            $summary = sprintf(
                'Mahasiswa menunjukkan performa akademik yang stabil dan berada pada kategori Aman dengan kehadiran %.1f%% serta rata-rata nilai %.1f di seluruh mata kuliah aktif.',
                $att,
                $score
            );

            $recommendations = [
                'Berikan apresiasi atas konsistensi kehadiran dan capaian evaluasi berkala mahasiswa di semester ini.',
                'Arahkan mahasiswa untuk mempertahankan ritme belajar serta mempersiapkan proyek akhir atau UTS/UAS secara optimal.',
                'Diskusikan peluang pengembangan minat riset, lomba bidang Ilmu Komputer, atau asisten praktikum pada semester mendatang.',
            ];
        }

        return [
            'summary' => $summary,
            'recommendations' => $recommendations,
        ];
    }
}
