@extends('layouts.app')

@section('title', 'Daftar Mahasiswa Wali')

@section('header')
    <div>
        <h1 class="text-xl font-bold text-slate-900">Mahasiswa Perwalian</h1>
        <p class="text-sm text-slate-500">Diurutkan berdasarkan skor risiko tertinggi — {{ $activeSemester?->name ?? '' }}.</p>
    </div>
    <a href="{{ route('wali.reports.pdf') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Cetak Rekap PDF</a>
@endsection

@section('content')
    <form method="GET" action="{{ route('wali.advisees.index') }}" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama atau NIM mahasiswa..." class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <select name="risk_level" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="semua" @selected($riskFilter === 'semua')>Semua Status Risiko</option>
            <option value="kritis" @selected($riskFilter === 'kritis')>Kritis</option>
            <option value="perlu_perhatian" @selected($riskFilter === 'perlu_perhatian')>Perlu Perhatian</option>
            <option value="aman" @selected($riskFilter === 'aman')>Aman</option>
        </select>
        <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-xs font-semibold text-white">Filter</button>
    </form>

    <x-data-table :pagination="$advisees">
        <x-slot:head>
            <tr>
                <th class="px-4 py-3">Mahasiswa</th>
                <th class="px-4 py-3 text-right">Kehadiran</th>
                <th class="px-4 py-3 text-right">Rata Nilai</th>
                <th class="px-4 py-3 text-right">Skor Risiko</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </x-slot:head>
        @forelse ($advisees as $ra)
            <tr class="hover:bg-slate-50">
                <td class="px-4 py-3">
                    <p class="font-semibold text-slate-900">{{ $ra->student?->name }}</p>
                    <p class="text-xs font-mono text-slate-500">{{ $ra->student?->nim_nidn }} &bull; {{ $ra->student?->email }}</p>
                </td>
                <td class="px-4 py-3 text-right font-semibold">{{ number_format((float) $ra->attendance_rate, 1) }}%</td>
                <td class="px-4 py-3 text-right font-semibold">{{ number_format((float) $ra->average_score, 1) }}</td>
                <td class="px-4 py-3 text-right font-mono text-xs">{{ number_format((float) $ra->risk_score, 1) }}</td>
                <td class="px-4 py-3"><x-risk-badge :level="$ra->risk_level" /></td>
                <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                    <a href="{{ route('wali.advisees.show', $ra->student_id) }}" class="rounded-lg bg-indigo-700 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-800">
                        Detail &amp; Gemini AI
                    </a>
                    <a href="{{ route('wali.logs.create', ['student_id' => $ra->student_id]) }}" class="text-xs font-semibold text-slate-700 hover:underline">
                        + Logbook
                    </a>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="px-4 py-8 text-center text-xs text-slate-500">Tidak ada mahasiswa perwalian yang sesuai filter.</td></tr>
        @endforelse
    </x-data-table>
@endsection
