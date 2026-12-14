@extends('layouts.app')

@section('title', 'Evaluasi Mandiri Mahasiswa')

@section('header')
    <div>
        <h1 class="font-display text-xl font-semibold text-ink-900">Dasbor Evaluasi Mandiri</h1>
        <p class="text-sm text-ink-600">
            Pantau kehadiran dan nilai berkala Anda — Dosen Wali: <strong class="font-semibold text-ink-800">{{ $advisorship?->advisor?->name ?? 'Belum diplotting' }}</strong>
        </p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('mahasiswa.consultations.create') }}" class="btn btn-primary">+ Ajukan Konsultasi</a>
        <a href="{{ route('mahasiswa.reports.pdf') }}" class="btn btn-outline">Unduh Rekap PDF</a>
    </div>
@endsection

@section('content')
    {{-- Early Warning Banner --}}
    @if ($riskAssessment && in_array($riskAssessment->risk_level, ['perlu_perhatian', 'kritis'], true))
        <div class="card overflow-hidden {{ $riskAssessment->risk_level === 'kritis' ? 'border-seal-600/30' : 'border-ochre-600/30' }}">
            <div class="flex flex-col gap-3 border-b border-slate-200 {{ $riskAssessment->risk_level === 'kritis' ? 'bg-seal-50/60' : 'bg-ochre-50/60' }} px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-3">
                    <div class="stamp {{ $riskAssessment->risk_level === 'kritis' ? 'stamp--kritis' : 'stamp--perlu_perhatian' }}">{{ $riskAssessment->risk_level === 'kritis' ? 'Kritis' : 'Perlu Perhatian' }}</div>
                    <h2 class="font-display text-sm font-semibold text-ink-900">Peringatan Dini Performa Akademik</h2>
                </div>
                <a href="{{ route('mahasiswa.consultations.create') }}" class="btn btn-primary btn-sm">Jadwalkan Konsultasi</a>
            </div>

            <div class="space-y-2 p-4">
                @foreach ($warnings->where('is_read_by_student', false) as $w)
                    <div class="flex items-start justify-between gap-3 rounded-md border border-slate-200 bg-paper-50 p-3.5">
                        <p class="text-xs text-ink-700">{{ $w->message }}</p>
                        <form method="POST" action="{{ route('mahasiswa.warnings.read', $w) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="shrink-0 rounded-[3px] border border-slate-300 bg-paper-100 px-2.5 py-1 text-[10.5px] font-semibold uppercase tracking-[0.08em] text-ink-700 hover:bg-paper-200">
                                Tandai Dibaca
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Summary --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="card card-body">
            <p class="metric-label">Status Akademik</p>
            <div class="mt-3">
                @php $lvl = $riskAssessment?->risk_level ?? 'aman'; @endphp
                <div class="stamp {{ $lvl === 'kritis' ? 'stamp--kritis' : ($lvl === 'perlu_perhatian' ? 'stamp--perlu_perhatian' : 'stamp--aman') }} stamp-lg">
                    {{ $lvl === 'kritis' ? 'Kritis' : ($lvl === 'perlu_perhatian' ? 'Perlu Perhatian' : 'Aman') }}
                </div>
            </div>
            <p class="mt-3 text-xs text-ink-500">Skor Risiko: <strong class="tabular text-ink-800">{{ number_format((float) ($riskAssessment?->risk_score ?? 0), 1) }}</strong> / 100</p>
        </div>
        <x-stat-card title="Kehadiran Total" :value="number_format((float) ($riskAssessment?->attendance_rate ?? 100), 1) . '%'" subtitle="Target aman ≥ {{ (int)($threshold->min_attendance_safe ?? 80) }}%" color="indigo" />
        <x-stat-card title="Rata-rata Nilai" :value="number_format((float) ($riskAssessment?->average_score ?? 100), 1)" subtitle="Target aman ≥ {{ (int)($threshold->min_score_safe ?? 70) }}" color="emerald" />
        <x-stat-card title="Mata Kuliah Aktif" :value="count($courseBreakdown)" subtitle="{{ $activeSemester?->name ?? 'Semester Aktif' }}" color="amber" />
    </div>

    {{-- Chart + per-course distinction --}}
    <div class="grid gap-6 lg:grid-cols-12">
        <div class="card card-body lg:col-span-5">
            <h2 class="panel-title">Kehadiran &amp; nilai per mata kuliah</h2>
            <div class="mt-4 h-60">
                <canvas id="studentCourseChart"></canvas>
            </div>
        </div>

        <div class="space-y-3 lg:col-span-7">
            @forelse ($courseBreakdown as $row)
                <div class="card card-body space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <span class="font-mono text-[11px] font-semibold text-navy-700">{{ $row['course_code'] }}</span>
                            <h3 class="mt-0.5 font-display text-base font-semibold text-ink-900">{{ $row['course_name'] }}</h3>
                            <p class="text-xs text-ink-500">{{ $row['lecturer_name'] }} &bull; {{ $row['sks'] }} SKS</p>
                        </div>
                        <div class="text-right text-xs">
                            <p class="text-ink-500">Nilai</p>
                            <p class="tabular text-lg font-semibold {{ $row['average_score'] < ($threshold->min_score_warning ?? 55) ? 'text-seal-700' : ($row['average_score'] < ($threshold->min_score_safe ?? 70) ? 'text-ochre-700' : 'text-moss-700') }}">{{ $row['has_assessments'] ? number_format($row['average_score'], 1) : '—' }}</p>
                            <p class="tabular text-ink-500">Hadir {{ $row['hadir'] }}/{{ $row['total_meetings'] }} &bull; Alpa {{ $row['alpa'] }}</p>
                        </div>
                    </div>

                    <div>
                        <div class="mb-1 flex justify-between text-[11px] font-semibold">
                            <span class="uppercase tracking-[0.1em] text-ink-500">Persentase Kehadiran</span>
                            <span class="tabular">{{ number_format($row['attendance_rate'], 1) }}%</span>
                        </div>
                        @php
                            $barColor = $row['attendance_rate'] < ($threshold->min_attendance_warning ?? 65)
                                ? 'bg-seal-600'
                                : ($row['attendance_rate'] < ($threshold->min_attendance_safe ?? 80) ? 'bg-ochre-500' : 'bg-moss-600');
                        @endphp
                        <div class="distinction">
                            <span class="distinction-fill {{ $barColor }}" style="width: {{ min(100, max(0, $row['attendance_rate'])) }}%"></span>
                        </div>
                    </div>

                    @if (!empty($row['assessments']))
                        <div class="flex flex-wrap gap-2 pt-1">
                            @foreach ($row['assessments'] as $a)
                                <span class="inline-flex items-center gap-1 rounded-[3px] border border-slate-200 bg-paper-100 px-2 py-1 text-[11px]">
                                    <span class="text-ink-500">{{ $a['title'] }}</span>
                                    <strong class="tabular text-ink-800">{{ number_format($a['score'], 0) }}</strong>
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
                    { label: 'Kehadiran (%)', data: attData, backgroundColor: '#12315c', borderRadius: 3 },
                    { label: 'Rata Nilai', data: scoreData, backgroundColor: '#b4842a', borderRadius: 3 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, max: 100, grid: { color: 'rgba(216,204,182,0.5)' }, ticks: { font: { family: '"Public Sans", sans-serif', size: 10 } } },
                    x: { grid: { display: false }, ticks: { font: { family: '"Public Sans", sans-serif', size: 10 } } }
                },
                plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, padding: 16, font: { family: '"Public Sans", sans-serif', size: 11 } } } }
            }
        });
    });
</script>
@endpush
