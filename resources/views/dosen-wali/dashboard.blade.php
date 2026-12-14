@extends('layouts.app')

@section('title', 'Dasbor Dosen Wali')

@section('header')
    <div>
        <h1 class="text-xl font-bold text-slate-900">Dasbor Perwalian Akademik</h1>
        <p class="text-sm text-slate-500">Pantau status risiko mahasiswa bimbingan, peringatan dini, dan pengajuan konsultasi.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('wali.logs.create') }}" class="rounded-lg bg-indigo-700 px-3.5 py-2 text-xs font-semibold text-white hover:bg-indigo-800">+ Catat Logbook</a>
        <a href="{{ route('wali.reports.pdf') }}" class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Ekspor PDF BKD</a>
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
        <div class="rounded-xl border border-rose-200 bg-rose-50/70 p-5 space-y-3">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-bold text-rose-900">Peringatan Dini Aktif ({{ $unreadWarnings->count() }})</h2>
                <a href="{{ route('wali.advisees.index', ['risk_level' => 'kritis']) }}" class="text-xs font-semibold text-rose-700 hover:underline">Lihat Semua Kritis &rarr;</a>
            </div>
            <div class="grid gap-2.5 md:grid-cols-2">
                @foreach ($unreadWarnings as $w)
                    <div class="rounded-lg border border-rose-200 bg-white p-3.5 flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-xs font-bold {{ $w->severity === 'critical' ? 'text-rose-700' : 'text-amber-700' }}">{{ $w->title }}</p>
                            <p class="mt-1 text-xs text-slate-600">{{ $w->message }}</p>
                        </div>
                        <form method="POST" action="{{ route('wali.warnings.read', $w) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="shrink-0 rounded-md bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-700 hover:bg-slate-200">
                                Dibaca
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-12">
        <div class="lg:col-span-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-sm font-bold text-slate-900">Perbandingan Kehadiran &amp; Nilai Mahasiswa Wali</h2>
            <p class="text-xs text-slate-500 mt-0.5">Diurutkan dari risiko tertinggi.</p>
            <div class="mt-4 h-64">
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
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <p class="font-semibold text-slate-900">{{ $ra->student?->name }}</p>
                            <p class="text-xs font-mono text-slate-500">{{ $ra->student?->nim_nidn }}</p>
                        </td>
                        <td class="px-4 py-3 text-right font-medium">{{ number_format((float) $ra->attendance_rate, 1) }}%</td>
                        <td class="px-4 py-3 text-right font-medium">{{ number_format((float) $ra->average_score, 1) }}</td>
                        <td class="px-4 py-3"><x-risk-badge :level="$ra->risk_level" /></td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('wali.advisees.show', $ra->student_id) }}" class="text-xs font-semibold text-indigo-700 hover:underline">
                                Detail &amp; AI &rarr;
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-xs text-slate-500">Belum ada mahasiswa perwalian pada semester aktif.</td></tr>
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
                    { label: 'Kehadiran (%)', data: attendance, backgroundColor: '#4f46e5', borderRadius: 6 },
                    { label: 'Rata Nilai', data: scores, backgroundColor: '#10b981', borderRadius: 6 }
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
