@extends('layouts.app')

@section('title', 'Riwayat Bimbingan Saya')

@section('header')
    <div>
        <h1 class="text-xl font-bold text-slate-900">Arsip Logbook Bimbingan Saya</h1>
        <p class="text-sm text-slate-500">Catatan hasil bimbingan yang direkam oleh Dosen Wali Anda.</p>
    </div>
    <a href="{{ route('mahasiswa.reports.pdf') }}" class="rounded-lg bg-indigo-700 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-800">Unduh Rekap PDF</a>
@endsection

@section('content')
    <div class="space-y-4">
        @forelse ($logs as $log)
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm space-y-2 text-sm">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                    <div>
                        <p class="font-bold text-slate-900">{{ $log->guidance_date->format('d M Y') }}</p>
                        <p class="text-xs text-slate-500">Dosen Wali: {{ $log->advisor?->name }}</p>
                    </div>
                    <x-risk-badge :level="$log->risk_level_snapshot" />
                </div>
                <p class="text-xs"><strong class="text-slate-700">Ringkasan Masalah:</strong> {{ $log->problem_summary }}</p>
                <p class="text-xs"><strong class="text-slate-700">Solusi &amp; Arahan:</strong> {{ $log->solution_notes }}</p>
                @if ($log->follow_up_plan)
                    <p class="text-xs"><strong class="text-slate-700">Rencana Tindak Lanjut:</strong> {{ $log->follow_up_plan }}</p>
                @endif
            </div>
        @empty
            <x-empty-state title="Belum ada riwayat bimbingan" description="Belum ada catatan bimbingan yang direkam oleh Dosen Wali." />
        @endforelse
    </div>

    @if ($logs->hasPages())
        <div class="pt-2">{{ $logs->links() }}</div>
    @endif
@endsection
