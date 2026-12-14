@extends('layouts.app')

@section('title', 'Dasbor Admin Prodi')

@section('header')
    <div>
        <h1 class="text-xl font-bold text-slate-900">Dasbor Program Studi</h1>
        <p class="text-sm text-slate-500">Ringkasan pemantauan risiko akademik mahasiswa Ilmu Komputer — {{ $activeSemester?->name ?? 'Belum ada semester aktif' }}.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.users.create') }}" class="rounded-lg bg-indigo-700 px-3.5 py-2 text-xs font-semibold text-white hover:bg-indigo-800 transition">+ Tambah Pengguna</a>
        <a href="{{ route('admin.thresholds.index') }}" class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">Atur Threshold</a>
    </div>
@endsection

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card title="Mahasiswa Aktif" :value="$stats['total_students']" subtitle="Total terdaftar" color="indigo">
            <x-slot:icon>
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card title="Status Aman" :value="$riskCounts['aman']" subtitle="Memenuhi ambang batas" color="emerald">
            <x-slot:icon>
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card title="Perlu Perhatian" :value="$riskCounts['perlu_perhatian']" subtitle="Monitoring preventif" color="amber">
            <x-slot:icon>
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" /></svg>
            </x-slot:icon>
        </x-stat-card>

        <x-stat-card title="Status Kritis" :value="$riskCounts['kritis']" subtitle="Intervensi segera" color="rose">
            <x-slot:icon>
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" /></svg>
            </x-slot:icon>
        </x-stat-card>
    </div>

    <div class="grid gap-6 lg:grid-cols-12">
        {{-- Chart --}}
        <div class="lg:col-span-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-sm font-bold text-slate-900">Distribusi Risiko Akademik Prodi</h2>
            <p class="text-xs text-slate-500 mt-0.5">Total mata kuliah aktif: {{ $stats['total_courses'] }} &bull; Logbook bimbingan: {{ $stats['total_guidance_logs'] }}</p>
            <div class="mt-4 h-64">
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
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <p class="font-semibold text-slate-900">{{ $item->student?->name }}</p>
                            <p class="text-xs text-slate-500">{{ $item->student?->nim_nidn }}</p>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-600">
                            {{ $item->student?->advisorship?->advisor?->name ?? 'Belum diplotting' }}
                        </td>
                        <td class="px-4 py-3 text-right font-medium">{{ number_format((float) $item->attendance_rate, 1) }}%</td>
                        <td class="px-4 py-3 text-right font-medium">{{ number_format((float) $item->average_score, 1) }}</td>
                        <td class="px-4 py-3"><x-risk-badge :level="$item->risk_level" /></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-xs text-slate-500">Belum ada data kalkulasi risiko pada semester aktif.</td>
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
                    backgroundColor: ['#10b981', '#f59e0b', '#f43f5e'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } },
                cutout: '62%'
            }
        });
    });
</script>
@endpush
