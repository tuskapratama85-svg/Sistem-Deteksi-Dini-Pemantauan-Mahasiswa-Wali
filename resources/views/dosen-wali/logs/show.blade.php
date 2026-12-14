@extends('layouts.app')

@section('title', 'Detail Logbook Bimbingan')

@section('header')
    <div><h1 class="text-xl font-bold text-slate-900">Detail Catatan Bimbingan</h1></div>
    <div class="flex gap-2">
        <a href="{{ route('wali.logs.edit', $log) }}" class="rounded-lg bg-indigo-700 px-4 py-2 text-xs font-semibold text-white">Ubah</a>
        <a href="{{ route('wali.logs.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700">Kembali</a>
    </div>
@endsection

@section('content')
<div class="max-w-2xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm space-y-4 text-sm">
    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
        <div>
            <p class="font-bold text-slate-900">{{ $log->student?->name }} ({{ $log->student?->nim_nidn }})</p>
            <p class="text-xs text-slate-500">Tanggal Bimbingan: {{ $log->guidance_date->format('d M Y') }}</p>
        </div>
        <x-risk-badge :level="$log->risk_level_snapshot" />
    </div>
    <div>
        <p class="text-xs font-bold uppercase text-slate-500">Ringkasan Kendala</p>
        <p class="mt-1 text-slate-800">{{ $log->problem_summary }}</p>
    </div>
    <div>
        <p class="text-xs font-bold uppercase text-slate-500">Solusi &amp; Arahan</p>
        <p class="mt-1 text-slate-800">{{ $log->solution_notes }}</p>
    </div>
    <div>
        <p class="text-xs font-bold uppercase text-slate-500">Rencana Tindak Lanjut</p>
        <p class="mt-1 text-slate-800">{{ $log->follow_up_plan ?? '-' }}</p>
    </div>
</div>
@endsection
