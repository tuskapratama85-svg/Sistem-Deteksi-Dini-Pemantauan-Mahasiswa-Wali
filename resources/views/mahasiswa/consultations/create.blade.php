@extends('layouts.app')

@section('title', 'Ajukan Jadwal Konsultasi')

@section('header')
    <div>
        <h1 class="text-xl font-bold text-slate-900">Ajukan Konsultasi ke Dosen Wali</h1>
        <p class="text-sm text-slate-500">Dosen Wali: {{ $advisorship->advisor?->name }}</p>
    </div>
    <a href="{{ route('mahasiswa.consultations.index') }}" class="text-xs font-semibold text-slate-600">&larr; Kembali</a>
@endsection

@section('content')
<div class="max-w-xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <form method="POST" action="{{ route('mahasiswa.consultations.store') }}" class="space-y-4">
        @csrf
        <div class="grid gap-4 sm:grid-cols-2">
            <x-form-input name="requested_date" type="date" label="Tanggal Usulan" :value="date('Y-m-d')" min="{{ date('Y-m-d') }}" required />
            <x-form-input name="requested_time" type="time" label="Jam Usulan" value="10:00" required />
        </div>
        <x-form-input name="topic" label="Topik Konsultasi" required placeholder="Contoh: Konsultasi Nilai Kuis & Kehadiran" />
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Penjelasan Singkat / Keluhan <span class="text-rose-500">*</span></label>
            <textarea name="description" rows="4" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm" placeholder="Jelaskan kendala akademik yang ingin Anda konsultasikan...">{{ old('description') }}</textarea>
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('mahasiswa.consultations.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-700">Batal</a>
            <button type="submit" class="rounded-lg bg-indigo-700 px-5 py-2 text-xs font-semibold text-white">Kirim Pengajuan</button>
        </div>
    </form>
</div>
@endsection
