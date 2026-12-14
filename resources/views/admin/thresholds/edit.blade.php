@extends('layouts.app')

@section('title', 'Ubah Ambang Batas Risiko')

@section('header')
    <div><h1 class="text-xl font-bold text-slate-900">Ubah Threshold: {{ $threshold->semester?->name }}</h1></div>
    <a href="{{ route('admin.thresholds.index') }}" class="text-xs font-semibold text-slate-600">&larr; Kembali</a>
@endsection

@section('content')
<div class="max-w-2xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <form method="POST" action="{{ route('admin.thresholds.update', $threshold) }}" class="space-y-4">
        @csrf
        @method('PUT')
        <input type="hidden" name="semester_id" value="{{ $threshold->semester_id }}">
        <div class="grid gap-4 sm:grid-cols-2">
            <x-form-input name="min_attendance_safe" type="number" step="0.01" label="Batas Aman Kehadiran (%)" :value="$threshold->min_attendance_safe" required />
            <x-form-input name="min_attendance_warning" type="number" step="0.01" label="Batas Kritis Kehadiran (%)" :value="$threshold->min_attendance_warning" required />
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <x-form-input name="min_score_safe" type="number" step="0.01" label="Batas Aman Nilai" :value="$threshold->min_score_safe" required />
            <x-form-input name="min_score_warning" type="number" step="0.01" label="Batas Kritis Nilai" :value="$threshold->min_score_warning" required />
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <x-form-input name="attendance_weight" type="number" label="Bobot Kehadiran (%)" :value="$threshold->attendance_weight" required />
            <x-form-input name="score_weight" type="number" label="Bobot Nilai (%)" :value="$threshold->score_weight" required hint="Total bobot harus = 100%" />
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('admin.thresholds.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-700">Batal</a>
            <button type="submit" class="rounded-lg bg-indigo-700 px-5 py-2 text-xs font-semibold text-white">Perbarui</button>
        </div>
    </form>
</div>
@endsection
