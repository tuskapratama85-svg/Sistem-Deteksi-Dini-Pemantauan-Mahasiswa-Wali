@extends('layouts.app')

@section('title', 'Detail Ambang Batas Risiko')

@section('header')
    <div><h1 class="text-xl font-bold text-slate-900">Detail Threshold: {{ $threshold->semester?->name }}</h1></div>
    <a href="{{ route('admin.thresholds.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700">Kembali</a>
@endsection

@section('content')
<div class="max-w-xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm space-y-3 text-sm">
    <p><span class="text-slate-500">Batas Aman Kehadiran:</span> <strong>{{ $threshold->min_attendance_safe }}%</strong></p>
    <p><span class="text-slate-500">Batas Kritis Kehadiran:</span> <strong>&lt; {{ $threshold->min_attendance_warning }}%</strong></p>
    <p><span class="text-slate-500">Batas Aman Nilai:</span> <strong>{{ $threshold->min_score_safe }}</strong></p>
    <p><span class="text-slate-500">Batas Kritis Nilai:</span> <strong>&lt; {{ $threshold->min_score_warning }}</strong></p>
    <p><span class="text-slate-500">Bobot Skor:</span> Kehadiran {{ $threshold->attendance_weight }}% / Nilai {{ $threshold->score_weight }}%</p>
    <p><span class="text-slate-500">Terakhir diperbarui oleh:</span> {{ $threshold->updater?->name ?? 'Sistem' }}</p>
</div>
@endsection
