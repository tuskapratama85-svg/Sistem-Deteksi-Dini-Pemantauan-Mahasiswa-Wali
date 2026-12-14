@extends('layouts.app')

@section('title', 'Ubah Presensi')

@section('header')
    <div><h1 class="text-xl font-bold text-slate-900">Ubah Data Presensi</h1></div>
    <a href="{{ route('pengampu.attendances.index') }}" class="text-xs font-semibold text-slate-600">&larr; Kembali</a>
@endsection

@section('content')
<div class="max-w-xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <form method="POST" action="{{ route('pengampu.attendances.update', $attendance) }}" class="space-y-4">
        @csrf
        @method('PUT')
        <input type="hidden" name="course_id" value="{{ $attendance->course_id }}">
        <input type="hidden" name="student_id" value="{{ $attendance->student_id }}">

        <div class="rounded-lg bg-slate-50 p-3 text-xs space-y-1">
            <p><strong>Mata Kuliah:</strong> {{ $attendance->course?->code }} — {{ $attendance->course?->name }}</p>
            <p><strong>Mahasiswa:</strong> {{ $attendance->student?->nim_nidn }} — {{ $attendance->student?->name }}</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <x-form-input name="meeting_number" type="number" label="Pertemuan Ke-" min="1" max="16" :value="$attendance->meeting_number" required />
            <x-form-input name="meeting_date" type="date" label="Tanggal Pertemuan" :value="$attendance->meeting_date->format('Y-m-d')" required />
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Status Kehadiran</label>
            <select name="status" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="hadir" @selected($attendance->status === 'hadir')>Hadir</option>
                <option value="izin" @selected($attendance->status === 'izin')>Izin</option>
                <option value="sakit" @selected($attendance->status === 'sakit')>Sakit</option>
                <option value="alpa" @selected($attendance->status === 'alpa')>Alpa</option>
            </select>
        </div>

        <x-form-input name="notes" label="Catatan (Opsional)" :value="$attendance->notes" />

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('pengampu.attendances.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-700">Batal</a>
            <button type="submit" class="rounded-lg bg-indigo-700 px-5 py-2 text-xs font-semibold text-white">Perbarui</button>
        </div>
    </form>
</div>
@endsection
