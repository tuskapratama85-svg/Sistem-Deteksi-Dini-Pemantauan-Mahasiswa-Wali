@extends('layouts.app')

@section('title', 'Ubah Logbook Bimbingan')

@section('header')
    <div><h1 class="text-xl font-bold text-slate-900">Ubah Catatan Logbook</h1></div>
    <a href="{{ route('wali.logs.index') }}" class="text-xs font-semibold text-slate-600">&larr; Kembali</a>
@endsection

@section('content')
<div class="max-w-2xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <form method="POST" action="{{ route('wali.logs.update', $log) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Mahasiswa Bimbingan</label>
                <select name="student_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @foreach ($advisees as $st)
                        <option value="{{ $st->id }}" @selected($log->student_id == $st->id)>{{ $st->nim_nidn }} — {{ $st->name }}</option>
                    @endforeach
                </select>
            </div>
            <x-form-input name="guidance_date" type="date" label="Tanggal Bimbingan" :value="$log->guidance_date->format('Y-m-d')" required />
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Ringkasan Masalah Akademik</label>
            <textarea name="problem_summary" rows="3" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('problem_summary', $log->problem_summary) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Solusi &amp; Arahan Dosen Wali</label>
            <textarea name="solution_notes" rows="4" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('solution_notes', $log->solution_notes) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Rencana Tindak Lanjut</label>
            <textarea name="follow_up_plan" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('follow_up_plan', $log->follow_up_plan) }}</textarea>
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('wali.logs.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-700">Batal</a>
            <button type="submit" class="rounded-lg bg-indigo-700 px-5 py-2 text-xs font-semibold text-white">Perbarui</button>
        </div>
    </form>
</div>
@endsection
