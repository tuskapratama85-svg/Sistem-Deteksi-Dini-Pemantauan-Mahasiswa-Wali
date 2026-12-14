@extends('layouts.app')

@section('title', 'Evaluasi Mandiri Mahasiswa')

@section('header')
    <div>
        <h1 class="text-xl font-bold text-slate-900">Dasbor Evaluasi Mandiri</h1>
        <p class="text-sm text-slate-500">
            Pantau kehadiran dan nilai berkala Anda — Dosen Wali: <strong>{{ $advisorship?->advisor?->name ?? 'Belum diplotting' }}</strong>
        </p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('mahasiswa.consultations.create') }}" class="rounded-lg bg-indigo-700 px-3.5 py-2 text-xs font-semibold text-white hover:bg-indigo-800">+ Ajukan Konsultasi</a>
        <a href="{{ route('mahasiswa.reports.pdf') }}" class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Unduh Rekap PDF</a>
    </div>
@endsection

@section('content')
    {{-- Early Warning Banner --}}
    @if ($riskAssessment && in_array($riskAssessment->risk_level, ['perlu_perhatian', 'kritis'], true))
        <div class="rounded-2xl border {{ $riskAssessment->risk_level === 'kritis' ? 'border-rose-300 bg-rose-50' : 'border-amber-300 bg-amber-50' }} p-5 space-y-3">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <x-risk-badge :level="$riskAssessment->risk_level" />
                    <h2 class="text-sm font-bold {{ $riskAssessment->risk_level === 'kritis' ? 'text-rose-900' : 'text-amber-900' }}">
                        Peringatan Dini Performa Akademik
                    </h2>
                </div>
                <a href="{{ route('mahasiswa.consultations.create') }}" class="rounded-lg bg-indigo-700 px-3.5 py-1.5 text-xs font-semibold text-white hover:bg-indigo-800">
                    Jadwalkan Konsultasi Sekarang
                </a>
            </div>

            @foreach ($warnings->where('is_read_by_student', false) as $w)
                <div class="rounded-xl border border-white bg-white/90 p-3.5 flex items-start justify-between gap-3">
                    <p class="text-xs text-slate-700">{{ $w->message }}</p>
                    <form method="POST" action="{{ route('mahasiswa.warnings.read', $w) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="shrink-0 rounded-md bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-700 hover:bg-slate-200">
                            Tandai Sudah Dibaca
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Summary Cards --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Status Akademik</p>
            <div class="mt-2">
                <x-risk-badge :level="$riskAssessment?->risk_level ?? 'aman'" />
            </div>
            <p class="mt-2 text-xs text-slate-500">Skor Risiko: <strong>{{ number_format((float) ($riskAssessment?->risk_score ?? 0), 1) }}</strong> / 100</p>
        </div>
        <x-stat-card title="Kehadiran Total" :value="number_format((float) ($riskAssessment?->attendance_rate ?? 100), 1) . '%'" subtitle="Target aman >= {{ (int)($threshold->min_attendance_safe ?? 80) }}%" color="indigo" />
        <x-stat-card title="Rata-rata Nilai" :value="number_format((float) ($riskAssessment?->average_score ?? 100), 1)" subtitle="Target aman >= {{ (int)($threshold->min_score_safe ?? 70) }}" color="emerald" />
        <x-stat-card title="Mata Kuliah Aktif" :value="count($courseBreakdown)" subtitle="{{ $activeSemester?->name ?? 'Semester Aktif' }}" color="amber" />
    </div>

    {{-- Chart + Progress per Course --}}
    <div class="grid gap-6 lg:grid-cols-12">
        <div class="lg:col-span-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-sm font-bold text-slate-900">Grafik Kehadiran &amp; Nilai per Mata Kuliah</h2>
            <div class="mt-4 h-64">
                <canvas id="studentCourseChart"></canvas>
            </div>
        </div>

        <div class="lg:col-span-7 space-y-3">
            @forelse ($courseBreakdown as $row)
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <span class="font-mono text-xs font-bold text-indigo-700">{{ $row['course_code'] }}</span>
                            <h3 class="text-sm font-bold text-slate-900">{{ $row['course_name'] }}</h3>
                            <p class="text-xs text-slate-500">{{ $row['lecturer_name'] }} &bull; {{ $row['sks'] }} SKS</p>
                        </div>
                        <div class="text-right text-xs">
                            <p>Nilai: <strong class="text-sm {{ $row['average_score'] < ($threshold->min_score_warning ?? 55) ? 'text-rose-600' : ($row['average_score'] < ($threshold->min_score_safe ?? 70) ? 'text-amber-600' : 'text-emerald-700') }}">{{ $row['has_assessments'] ? number_format($row['average_score'], 1) : '-' }}</strong></p>
                            <p class="text-slate-500">Hadir: {{ $row['hadir'] }}/{{ $row['total_meetings'] }} (Alpa: {{ $row['alpa'] }})</p>
                        </div>
                    </div>

                    {{-- Progress bar kehadiran --}}
                    <div>
                        <div class="flex justify-between text-[11px] font-semibold mb-1">
                            <span class="text-slate-500">Persentase Kehadiran</span>
                            <span>{{ number_format($row['attendance_rate'], 1) }}%</span>
                        </div>
                        <div class="h-2 w-full rounded-full bg-slate-100 overflow-hidden">
                            @php
                                $barColor = $row['attendance_rate'] < ($threshold->min_attendance_warning ?? 65)
                                    ? 'bg-rose-500'
                                    : ($row['attendance_rate'] < ($threshold->min_attendance_safe ?? 80) ? 'bg-amber-500' : 'bg-emerald-500');
                            @endphp
                            <div class="h-full rounded-full {{ $barColor }}" style="width: {{ min(100, max(0, $row['attendance_rate'])) }}%"></div>
                        </div>
                    </div>

                    @if (!empty($row['assessments']))
                        <div class="flex flex-wrap gap-2 pt-1">
                            @foreach ($row['assessments'] as $a)
                                <span class="inline-flex items-center gap-1 rounded-md bg-slate-50 px-2 py-1 text-[11px] ring-1 ring-slate-200">
                                    <span class="text-slate-500">{{ $a['title'] }}:</span>
                                    <strong class="text-slate-800">{{ number_format($a['score'], 0) }}</strong>
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>
            @empty
                <x-empty-state title="Belum ada mata kuliah" description="Anda belum terdaftar pada mata kuliah di semester aktif." />
            @endforelse
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const ctx = document.getElementById('studentCourseChart');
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
