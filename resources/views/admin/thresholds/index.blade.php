@extends('layouts.app')

@section('title', 'Ambang Batas Risiko')

@section('header')
    <div>
        <h1 class="text-xl font-bold text-slate-900">Pengaturan Ambang Batas Risiko</h1>
        <p class="text-sm text-slate-500">Konfigurasi batas minimal kehadiran, nilai berkala, dan bobot skor risiko per semester.</p>
    </div>
    <a href="{{ route('admin.thresholds.create') }}" class="rounded-lg bg-indigo-700 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-800">+ Tambah Threshold</a>
@endsection

@section('content')
<x-data-table :pagination="$thresholds">
    <x-slot:head>
        <tr>
            <th class="px-4 py-3">Semester</th>
            <th class="px-4 py-3">Batas Kehadiran (%)</th>
            <th class="px-4 py-3">Batas Nilai</th>
            <th class="px-4 py-3">Bobot (Hadir/Nilai)</th>
            <th class="px-4 py-3 text-right">Aksi</th>
        </tr>
    </x-slot:head>
    @forelse ($thresholds as $t)
        <tr class="hover:bg-slate-50">
            <td class="px-4 py-3 font-semibold text-slate-900">
                {{ $t->semester?->name }}
                @if ($t->semester?->is_active)
                    <span class="ml-1 rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700">Aktif</span>
                @endif
            </td>
            <td class="px-4 py-3 text-xs">
                Aman &ge; <strong>{{ $t->min_attendance_safe }}%</strong> &bull; Kritis &lt; <strong>{{ $t->min_attendance_warning }}%</strong>
            </td>
            <td class="px-4 py-3 text-xs">
                Aman &ge; <strong>{{ $t->min_score_safe }}</strong> &bull; Kritis &lt; <strong>{{ $t->min_score_warning }}</strong>
            </td>
            <td class="px-4 py-3 text-xs font-semibold text-indigo-700">{{ $t->attendance_weight }}% / {{ $t->score_weight }}%</td>
            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                <form method="POST" action="{{ route('admin.thresholds.recalculate', $t) }}" class="inline">
                    @csrf
                    <button type="submit" class="rounded-lg bg-emerald-600 px-2.5 py-1 text-xs font-semibold text-white hover:bg-emerald-700">
                        Hitung Ulang Risiko
                    </button>
                </form>
                <a href="{{ route('admin.thresholds.show', $t) }}" class="text-xs font-semibold text-slate-600">Detail</a>
                <a href="{{ route('admin.thresholds.edit', $t) }}" class="text-xs font-semibold text-indigo-700 hover:underline">Ubah</a>
                <form method="POST" action="{{ route('admin.thresholds.destroy', $t) }}" class="inline" onsubmit="return confirm('Hapus konfigurasi threshold ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="px-4 py-8 text-center text-xs text-slate-500">Belum ada konfigurasi ambang batas risiko.</td></tr>
    @endforelse
</x-data-table>
@endsection
