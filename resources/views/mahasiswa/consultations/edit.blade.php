@extends('layouts.app')

@section('title', 'Ubah Pengajuan Konsultasi')

@section('header')
    <div><h1 class="text-xl font-bold text-slate-900">Ubah Pengajuan Konsultasi</h1></div>
    <a href="{{ route('mahasiswa.consultations.index') }}" class="text-xs font-semibold text-slate-600">&larr; Kembali</a>
@endsection

@section('content')
<div class="max-w-xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <form method="POST" action="{{ route('mahasiswa.consultations.update', $consultation) }}" class="space-y-4">
        @csrf
        @method('PUT')
        <div class="grid gap-4 sm:grid-cols-2">
            <x-form-input name="requested_date" type="date" label="Tanggal Usulan" :value="$consultation->requested_date->format('Y-m-d')" min="{{ date('Y-m-d') }}" required />
            <x-form-input name="requested_time" type="time" label="Jam Usulan" :value="substr((string)$consultation->requested_time, 0, 5)" required />
        </div>
        <x-form-input name="topic" label="Topik Konsultasi" :value="$consultation->topic" required />
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Penjelasan Singkat / Keluhan</label>
            <textarea name="description" rows="4" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('description', $consultation->description) }}</textarea>
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('mahasiswa.consultations.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-700">Batal</a>
            <button type="submit" class="rounded-lg bg-indigo-700 px-5 py-2 text-xs font-semibold text-white">Perbarui</button>
        </div>
    </form>
</div>
@endsection
