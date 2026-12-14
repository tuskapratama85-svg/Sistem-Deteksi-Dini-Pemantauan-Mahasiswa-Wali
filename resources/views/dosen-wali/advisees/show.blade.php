@extends('layouts.app')

@section('title', 'Detail Mahasiswa Wali')

@section('header')
    <div>
        <h1 class="text-xl font-bold text-slate-900">{{ $student->name }}</h1>
        <p class="text-sm text-slate-500">NIM: <span class="font-mono">{{ $student->nim_nidn }}</span> &bull; {{ $student->email }} &bull; {{ $student->phone ?? '-' }}</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('wali.logs.create', ['student_id' => $student->id]) }}" class="rounded-lg bg-indigo-700 px-3.5 py-2 text-xs font-semibold text-white hover:bg-indigo-800">+ Catat Bimbingan</a>
        <a href="{{ route('wali.reports.pdf', ['student_id' => $student->id]) }}" class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Unduh PDF Mahasiswa</a>
        <a href="{{ route('wali.advisees.index') }}" class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700">&larr; Kembali</a>
    </div>
@endsection

@section('content')
    {{-- Summary Cards --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Status Risiko</p>
            <div class="mt-2">
                <x-risk-badge :level="$riskAssessment?->risk_level ?? 'aman'" />
            </div>
            <p class="mt-2 text-xs text-slate-500">Skor Risiko: <strong>{{ number_format((float) ($riskAssessment?->risk_score ?? 0), 1) }}</strong> / 100</p>
        </div>
        <x-stat-card title="Kehadiran Total" :value="number_format((float) ($riskAssessment?->attendance_rate ?? 100), 1) . '%'" subtitle="Rata-rata lintas MK" color="indigo" />
        <x-stat-card title="Rata-rata Nilai" :value="number_format((float) ($riskAssessment?->average_score ?? 100), 1)" subtitle="Kuis, Praktikum, Tugas, UTS" color="emerald" />
        <x-stat-card title="Riwayat Bimbingan" :value="$guidanceLogs->count()" subtitle="{{ $consultations->count() }} pengajuan konsultasi" color="amber" />
    </div>

    {{-- Gemini AI Advisor Card --}}
    <div class="rounded-2xl border border-indigo-200 bg-gradient-to-br from-indigo-50/80 via-white to-blue-50/60 p-6 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-indigo-700 text-white text-xs font-bold">AI</span>
                    <h2 class="text-base font-bold text-slate-900">Asisten Analisis Pola &amp; Strategi Bimbingan (Gemini AI)</h2>
                </div>
                <p class="mt-1 text-xs text-slate-600">
                    @if ($riskAssessment?->ai_generated_at)
                        Terakhir dianalisis: {{ $riskAssessment->ai_generated_at->format('d M Y H:i') }} WIB
                    @else
                        Klik tombol di samping untuk menganalisis pola performa mahasiswa dan menyusun strategi intervensi bimbingan.
                    @endif
                </p>
            </div>

            <form method="POST" action="{{ route('wali.advisees.ai', $student) }}">
                @csrf
                <button type="submit" class="rounded-xl bg-indigo-700 px-4 py-2.5 text-xs font-semibold text-white shadow-sm hover:bg-indigo-800 transition">
                    {{ $riskAssessment?->ai_summary ? 'Perbarui Analisis Gemini AI' : 'Analisis dengan Gemini AI' }}
                </button>
            </form>
        </div>

        @if ($riskAssessment?->ai_summary)
            <div class="grid gap-4 md:grid-cols-2 pt-2">
                <div class="rounded-xl border border-indigo-100 bg-white p-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-indigo-700 mb-1.5">Ringkasan Pola Akademik</p>
                    <p class="text-sm text-slate-700 leading-relaxed">{{ $riskAssessment->ai_summary }}</p>
                </div>
                <div class="rounded-xl border border-indigo-100 bg-white p-4">
                    <p class="text-xs font-bold uppercase tracking-wider text-indigo-700 mb-1.5">Rekomendasi Langkah Bimbingan</p>
                    <div class="text-sm text-slate-700 whitespace-pre-line leading-relaxed">{{ $riskAssessment->ai_recommendation }}</div>
                </div>
            </div>
        @endif
    </div>

    {{-- Chart + Course Breakdown --}}
    <div class="grid gap-6 lg:grid-cols-12">
        <div class="lg:col-span-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-sm font-bold text-slate-900">Grafik Kehadiran &amp; Nilai per Mata Kuliah</h2>
            <div class="mt-4 h-64">
                <canvas id="adviseeCourseChart"></canvas>
            </div>
        </div>

        <div class="lg:col-span-7">
            <x-data-table>
                <x-slot:head>
                    <tr>
                        <th class="px-4 py-3">Mata Kuliah</th>
                        <th class="px-4 py-3 text-center">Hadir / Total</th>
                        <th class="px-4 py-3 text-right">% Hadir</th>
                        <th class="px-4 py-3 text-right">Rata Nilai</th>
                    </tr>
                </x-slot:head>
                @forelse ($courseBreakdown as $row)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <p class="font-semibold text-slate-900">{{ $row['course_code'] }} — {{ $row['course_name'] }}</p>
                            <p class="text-xs text-slate-500">Pengampu: {{ $row['lecturer_name'] }} &bull; Alpa: {{ $row['alpa'] }}</p>
                        </td>
                        <td class="px-4 py-3 text-center text-xs">{{ $row['hadir'] }} / {{ $row['total_meetings'] }}</td>
                        <td class="px-4 py-3 text-right font-semibold {{ $row['attendance_rate'] < 65 ? 'text-rose-600' : ($row['attendance_rate'] < 80 ? 'text-amber-600' : 'text-emerald-700') }}">
                            {{ number_format($row['attendance_rate'], 1) }}%
                        </td>
                        <td class="px-4 py-3 text-right font-semibold {{ $row['average_score'] < 55 ? 'text-rose-600' : ($row['average_score'] < 70 ? 'text-amber-600' : 'text-emerald-700') }}">
                            {{ $row['has_assessments'] ? number_format($row['average_score'], 1) : '-' }}
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-6 text-center text-xs text-slate-500">Belum ada mata kuliah terdaftar.</td></tr>
                @endforelse
            </x-data-table>
        </div>
    </div>

    {{-- Guidance Logs --}}
    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm space-y-3">
        <div class="flex items-center justify-between">
            <h2 class="text-sm font-bold text-slate-900">Riwayat Logbook Bimbingan ({{ $guidanceLogs->count() }})</h2>
            <a href="{{ route('wali.logs.create', ['student_id' => $student->id]) }}" class="text-xs font-semibold text-indigo-700 hover:underline">+ Tambah Logbook</a>
        </div>
        @forelse ($guidanceLogs as $log)
            <div class="rounded-lg border border-slate-200 p-4 text-xs space-y-1.5">
                <div class="flex items-center justify-between">
                    <span class="font-bold text-slate-900">{{ $log->guidance_date->format('d M Y') }}</span>
                    <x-risk-badge :level="$log->risk_level_snapshot" />
                </div>
                <p><strong class="text-slate-700">Kendala:</strong> {{ $log->problem_summary }}</p>
                <p><strong class="text-slate-700">Solusi:</strong> {{ $log->solution_notes }}</p>
                @if ($log->follow_up_plan)
                    <p><strong class="text-slate-700">Tindak Lanjut:</strong> {{ $log->follow_up_plan }}</p>
                @endif
            </div>
        @empty
            <p class="text-xs text-slate-500">Belum ada catatan bimbingan untuk mahasiswa ini.</p>
        @endforelse
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const ctx = document.getElementById('adviseeCourseChart');
        if (!ctx || !window.Chart) return;

        const labels = @js(collect($courseBreakdown)->pluck('course_code'));
        const attData = @js(collect($courseBreakdown)->pluck('attendance_rate'));
        const scoreData = @js(collect($courseBreakdown)->pluck('average_score'));

        new window.Chart(ctx, {
            type: 'bar',
            data: {
                labels,
                datasets: [
                    { label: 'Kehadiran (%)', data: attData, backgroundColor: '#4f46e5', borderRadius: 6 },
                    { label: 'Rata Nilai', data: scoreData, backgroundColor: '#10b981', borderRadius: 6 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true, max: 100 } },
                plugins: { legend: { position: 'bottom' } }
            }
        });
    });
</script>
@endpush
