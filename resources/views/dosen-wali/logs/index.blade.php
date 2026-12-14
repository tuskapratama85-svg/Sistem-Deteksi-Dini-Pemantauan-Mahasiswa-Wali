@extends('layouts.app')

@section('title', 'Logbook Bimbingan')

@section('header')
    <div>
        <h1 class="text-xl font-bold text-slate-900">Logbook Riwayat Bimbingan</h1>
        <p class="text-sm text-slate-500">Dokumentasi bimbingan akademik mahasiswa untuk bukti BKD dan akreditasi prodi.</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('wali.reports.pdf') }}" class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Ekspor PDF</a>
        <a href="{{ route('wali.logs.create') }}" class="rounded-lg bg-indigo-700 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-800">+ Catat Bimbingan</a>
    </div>
@endsection

@section('content')
    <form method="GET" action="{{ route('wali.logs.index') }}" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm flex gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, NIM, atau ringkasan masalah..." class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-xs font-semibold text-white">Cari</button>
    </form>

    <x-data-table :pagination="$logs">
        <x-slot:head>
            <tr>
                <th class="px-4 py-3">Tanggal</th>
                <th class="px-4 py-3">Mahasiswa</th>
                <th class="px-4 py-3">Ringkasan Kendala &amp; Solusi</th>
                <th class="px-4 py-3">Snapshot Risiko</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </x-slot:head>
        @forelse ($logs as $log)
            <tr class="hover:bg-slate-50">
                <td class="px-4 py-3 text-xs font-semibold whitespace-nowrap">{{ $log->guidance_date->format('d/m/Y') }}</td>
                <td class="px-4 py-3">
                    <p class="font-semibold text-slate-900">{{ $log->student?->name }}</p>
                    <p class="text-xs font-mono text-slate-500">{{ $log->student?->nim_nidn }}</p>
                </td>
                <td class="px-4 py-3 text-xs max-w-md">
                    <p class="font-semibold text-slate-800 line-clamp-1">{{ $log->problem_summary }}</p>
                    <p class="text-slate-600 line-clamp-1 mt-0.5">{{ $log->solution_notes }}</p>
                </td>
                <td class="px-4 py-3"><x-risk-badge :level="$log->risk_level_snapshot" /></td>
                <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                    <a href="{{ route('wali.logs.show', $log) }}" class="text-xs font-semibold text-slate-600">Detail</a>
                    <a href="{{ route('wali.logs.edit', $log) }}" class="text-xs font-semibold text-indigo-700 hover:underline">Ubah</a>
                    <form method="POST" action="{{ route('wali.logs.destroy', $log) }}" class="inline" onsubmit="return confirm('Hapus catatan logbook ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="px-4 py-8 text-center text-xs text-slate-500">Belum ada catatan logbook bimbingan.</td></tr>
        @endforelse
    </x-data-table>
@endsection
