@extends('layouts.app')

@section('title', 'Dasbor Admin Prodi')

@section('header')
    <div>
        <h1 class="font-display text-xl font-semibold text-ink-900">Dasbor Program Studi</h1>
        <p class="text-sm text-ink-600">Ringkasan pemantauan risiko akademik mahasiswa Ilmu Komputer — {{ $activeSemester?->name ?? 'Belum ada semester aktif' }}.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">+ Tambah Pengguna</a>
        <a href="{{ route('admin.thresholds.index') }}" class="btn btn-outline">Atur Threshold</a>
    </div>
@endsection

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card title="Mahasiswa Aktif" :value="$stats['total_students']" subtitle="Total terdaftar" color="indigo" />
        <x-stat-card title="Status Aman" :value="$riskCounts['aman']" subtitle="Memenuhi ambang batas" color="emerald" />
        <x-stat-card title="Perlu Perhatian" :value="$riskCounts['perlu_perhatian']" subtitle="Monitoring preventif" color="amber" />
        <x-stat-card title="Status Kritis" :value="$riskCounts['kritis']" subtitle="Intervensi segera" color="rose" />
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
        {{-- Distribution --}}
        <div class="card card-body lg:col-span-5">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 class="panel-title">Distribusi risiko akademik</h2>
                    <p class="text-xs text-ink-500">Total mata kuliah aktif: {{ $stats['total_courses'] }} &bull; Logbook: {{ $stats['total_guidance_logs'] }}</p>
                </div>
                <span class="tag border-slate-300 bg-paper-100 text-ink-600">Prodi</span>
            </div>
            <div class="mt-4 h-60">
                <canvas id="adminRiskChart"></canvas>
            </div>
        </div>

        {{-- Priority Students --}}
        <div class="lg:col-span-7">
            <x-data-table>
                <x-slot:head>
                    <tr>
                        <th class="px-4 py-3">Mahasiswa</th>
                        <th class="px-4 py-3">Dosen Wali</th>
                        <th class="px-4 py-3 text-right">Hadir</th>
                        <th class="px-4 py-3 text-right">Nilai</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </x-slot:head>
                @forelse ($priorityStudents as $item)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-ink-900">{{ $item->student?->name }}</p>
                            <p class="tabular text-xs text-ink-500">{{ $item->student?->nim_nidn }}</p>
                        </td>
                        <td class="px-4 py-3 text-xs text-ink-600">
                            {{ $item->student?->advisorship?->advisor?->name ?? 'Belum diplotting' }}
                        </td>
                        <td class="num px-4 py-3 font-medium">{{ number_format((float) $item->attendance_rate, 1) }}%</td>
                        <td class="num px-4 py-3 font-medium">{{ number_format((float) $item->average_score, 1) }}</td>
                        <td class="px-4 py-3"><x-risk-badge :level="$item->risk_level" /></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-xs text-ink-500">Belum ada data kalkulasi risiko pada semester aktif.</td>
                    </tr>
                @endforelse
            </x-data-table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const ctx = document.getElementById('adminRiskChart');
        if (!ctx || !window.Chart) return;

        new window.Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Aman', 'Perlu Perhatian', 'Kritis'],
                datasets: [{
                    data: [{{ $riskCounts['aman'] }}, {{ $riskCounts['perlu_perhatian'] }}, {{ $riskCounts['kritis'] }}],
                    backgroundColor: ['#276b4c', '#b4842a', '#a9342b'],
                    borderWidth: 3,
                    borderColor: '#fcf9f2'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 10, padding: 16, font: { family: '"Public Sans", sans-serif', size: 11 } } }
                }
            }
        });
    });
</script>
@endpush
