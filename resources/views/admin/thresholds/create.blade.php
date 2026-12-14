@extends('layouts.app')

@section('title', 'Tambah Ambang Batas Risiko')

@section('header')
    <div><h1 class="text-xl font-bold text-slate-900">Tambah Ambang Batas Risiko</h1></div>
    <a href="{{ route('admin.thresholds.index') }}" class="text-xs font-semibold text-slate-600">&larr; Kembali</a>
@endsection

@section('content')
<div class="max-w-2xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    @if ($semesters->isEmpty())
        <p class="text-sm text-slate-600">Semua semester sudah memiliki pengaturan threshold. Anda dapat mengedit threshold yang sudah ada.</p>
    @else
        <form method="POST" action="{{ route('admin.thresholds.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Semester</label>
                <select name="semester_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @foreach ($semesters as $sem)
                        <option value="{{ $sem->id }}">{{ $sem->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-form-input name="min_attendance_safe" type="number" step="0.01" label="Batas Aman Kehadiran (%)" :value="80" required />
                <x-form-input name="min_attendance_warning" type="number" step="0.01" label="Batas Kritis Kehadiran (%)" :value="65" required />
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-form-input name="min_score_safe" type="number" step="0.01" label="Batas Aman Nilai" :value="70" required />
                <x-form-input name="min_score_warning" type="number" step="0.01" label="Batas Kritis Nilai" :value="55" required />
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-form-input name="attendance_weight" type="number" label="Bobot Kehadiran (%)" :value="40" required />
                <x-form-input name="score_weight" type="number" label="Bobot Nilai (%)" :value="60" required hint="Total bobot kehadiran + nilai harus = 100%" />
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <a href="{{ route('admin.thresholds.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-700">Batal</a>
                <button type="submit" class="rounded-lg bg-indigo-700 px-5 py-2 text-xs font-semibold text-white">Simpan</button>
            </div>
        </form>
    @endif
</div>
@endsection
