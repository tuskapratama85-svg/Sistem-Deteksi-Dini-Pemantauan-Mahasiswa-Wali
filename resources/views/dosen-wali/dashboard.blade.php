@extends('layouts.app')

@section('title', 'Dasbor Dosen Wali')

@section('header')
    <div>
        <h1 class="font-display text-xl font-semibold text-ink-900">Dasbor Perwalian Akademik</h1>
        <p class="text-sm text-ink-600">Pantau status risiko mahasiswa bimbingan, peringatan dini, dan pengajuan konsultasi.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('wali.logs.create') }}" class="btn btn-primary">+ Catat Logbook</a>
        <a href="{{ route('wali.reports.pdf') }}" class="btn btn-outline">Ekspor PDF BKD</a>
    </div>
@endsection

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card title="Total Mahasiswa Wali" :value="$totalAdvisees" subtitle="{{ $activeSemester?->name ?? 'Semester Aktif' }}" color="indigo" />
        <x-stat-card title="Status Kritis" :value="$riskCounts['kritis']" subtitle="Perlu intervensi segera" color="rose" />
        <x-stat-card title="Perlu Perhatian" :value="$riskCounts['perlu_perhatian']" subtitle="Monitoring preventif" color="amber" />
        <x-stat-card title="Konsultasi Menunggu" :value="$pendingConsultationsCount" subtitle="{{ $guidanceLogsCount }} logbook tercatat" color="emerald" />
    </div>

    @if ($unreadWarnings->isNotEmpty())
        <div class="card overflow-hidden border-seal-600/30">
            <div class="flex items-center justify-between border-b border-slate-200 bg-seal-50/60 px-5 py-3">
                <h2 class="flex items-center gap-2.5 font-display text-sm font-semibold text-ink-900">
                    <x-risk-badge level="kritis" />
                    Peringatan Dini Aktif ({{ $unreadWarnings->count() }})
                </h2>
                <a href="{{ route('wali.advisees.index', ['risk_level' => 'kritis']) }}" class="text-xs font-semibold text-navy-700 hover:underline">Lihat Semua Kritis &rarr;</a>
            </div>
            <div class="grid gap-3 p-4 md:grid-cols-2">
                @foreach ($unreadWarnings as $w)
                    <div class="flex items-start justify-between gap-3 rounded-md border border-slate-200 bg-paper-50 p-3.5">
                        <div class="min-w-0">
                            <p class="text-xs font-bold {{ $w->severity === 'critical' ? 'text-seal-700' : 'text-ochre-700' }}">{{ $w->title }}</p>
                            <p class="mt-1 text-xs text-ink-600">{{ $w->message }}</p>
                        </div>
                        <form method="POST" action="{{ route('wali.warnings.read', $w) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="shrink-0 rounded-[3px] border border-slate-300 bg-paper-100 px-2.5 py-1 text-[10.5px] font-semibold uppercase tracking-[0.08em] text-ink-700 hover:bg-paper-200">
                                Dibaca
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-12">
        <div class="card card-body lg:col-span-5">
            <h2 class="panel-title">Perbandingan kehadiran &amp; nilai</h2>
            <p class="mt-0.5 text-xs text-ink-500">Diurutkan dari risiko tertinggi.</p>
            <div class="mt-4 h-60">
                <canvas id="waliPerformanceChart"></canvas>
            </div>
        </div>

        <div class="lg:col-span-7">
            <x-data-table>
                <x-slot:head>
                    <tr>
                        <th class="px-4 py-3">Mahasiswa</th>
                        <th class="px-4 py-3 text-right">Hadir</th>
                        <th class="px-4 py-3 text-right">Nilai</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </x-slot:head>
                @forelse ($riskAssessments as $ra)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-ink-900">{{ $ra->student?->name }}</p>
                            <p class="tabular text-xs text-ink-500">{{ $ra->student?->nim_nidn }}</p>
                        </td>
                        <td class="num px-4 py-3 font-medium">{{ number_format((float) $ra->attendance_rate, 1) }}%</td>
                        <td class="num px-4 py-3 font-medium">{{ number_format((float) $ra->average_score, 1) }}</td>
                        <td class="px-4 py-3"><x-risk-badge :level="$ra->risk_level" /></td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('wali.advisees.show', $ra->student_id) }}" class="text-xs font-semibold text-navy-700 hover:underline">
                                Detail &amp; AI &rarr;
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-xs text-ink-500">Belum ada mahasiswa perwalian pada semester aktif.</td></tr>
                @endforelse
            </x-data-table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const ctx = document.getElementById('waliPerformanceChart');
        if (!ctx || !window.Chart) return;

        const labels = @js($riskAssessments->map(fn ($r) => $r->student?->name ?? ''));
        const attendance = @js($riskAssessments->map(fn ($r) => (float) $r->attendance_rate));
        const scores = @js($riskAssessments->map(fn ($r) => (float) $r->average_score));

        new window.Chart(ctx, {
            type: 'bar',
            data: {
                labels,
                datasets: [
                    { label: 'Kehadiran (%)', data: attendance, backgroundColor: '#12315c', borderRadius: 3 },
                    { label: 'Rata Nilai', data: scores, backgroundColor: '#b4842a', borderRadius: 3 }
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
