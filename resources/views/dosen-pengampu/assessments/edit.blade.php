@extends('layouts.app')

@section('title', 'Ubah Nilai Berkala')

@section('header')
    <div><h1 class="text-xl font-bold text-slate-900">Ubah Nilai Berkala</h1></div>
    <a href="{{ route('pengampu.assessments.index') }}" class="text-xs font-semibold text-slate-600">&larr; Kembali</a>
@endsection

@section('content')
<div class="max-w-xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <form method="POST" action="{{ route('pengampu.assessments.update', $assessment) }}" class="space-y-4">
        @csrf
        @method('PUT')
        <input type="hidden" name="course_id" value="{{ $assessment->course_id }}">
        <input type="hidden" name="student_id" value="{{ $assessment->student_id }}">

        <div class="rounded-lg bg-slate-50 p-3 text-xs space-y-1">
            <p><strong>Mata Kuliah:</strong> {{ $assessment->course?->code }} — {{ $assessment->course?->name }}</p>
            <p><strong>Mahasiswa:</strong> {{ $assessment->student?->nim_nidn }} — {{ $assessment->student?->name }}</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Jenis Evaluasi</label>
                <select name="type" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="kuis" @selected($assessment->type === 'kuis')>Kuis</option>
                    <option value="praktikum" @selected($assessment->type === 'praktikum')>Praktikum</option>
                    <option value="tugas" @selected($assessment->type === 'tugas')>Tugas</option>
                    <option value="uts" @selected($assessment->type === 'uts')>UTS</option>
                </select>
            </div>
            <x-form-input name="title" label="Judul Komponen" :value="$assessment->title" required />
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <x-form-input name="score" type="number" step="0.01" min="0" max="100" label="Nilai (0 - 100)" :value="$assessment->score" required />
            <x-form-input name="weight" type="number" step="0.01" min="1" max="100" label="Bobot (%)" :value="$assessment->weight" required />
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('pengampu.assessments.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-700">Batal</a>
            <button type="submit" class="rounded-lg bg-indigo-700 px-5 py-2 text-xs font-semibold text-white">Perbarui</button>
        </div>
    </form>
</div>
@endsection
