@extends('layouts.app')

@section('title', 'Tambah Nilai Berkala')

@section('header')
    <div><h1 class="text-xl font-bold text-slate-900">Input Nilai Berkala</h1></div>
    <a href="{{ route('pengampu.assessments.index') }}" class="text-xs font-semibold text-slate-600">&larr; Kembali</a>
@endsection

@section('content')
@php
    $studentsByCourse = $courses->mapWithKeys(fn ($c) => [
        $c->id => $c->students->map(fn ($s) => ['id' => $s->id, 'label' => "{$s->nim_nidn} — {$s->name}"])->values()
    ]);
@endphp

<div class="max-w-xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm"
     x-data="{
        courseId: '{{ old('course_id', $selectedCourseId) }}',
        studentsMap: @js($studentsByCourse),
        get students() { return this.studentsMap[this.courseId] || []; }
     }">
    <form method="POST" action="{{ route('pengampu.assessments.store') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Mata Kuliah</label>
            <select name="course_id" x-model="courseId" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @foreach ($courses as $c)
                    <option value="{{ $c->id }}">{{ $c->code }} — {{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Mahasiswa</label>
            <select name="student_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">-- Pilih Mahasiswa --</option>
                <template x-for="st in students" :key="st.id">
                    <option :value="st.id" x-text="st.label" :selected="st.id == {{ (int) old('student_id', 0) }}"></option>
                </template>
            </select>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Jenis Evaluasi</label>
                <select name="type" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="kuis">Kuis</option>
                    <option value="praktikum">Praktikum</option>
                    <option value="tugas">Tugas</option>
                    <option value="uts">UTS</option>
                </select>
            </div>
            <x-form-input name="title" label="Judul Komponen" required placeholder="Contoh: Kuis 3" />
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <x-form-input name="score" type="number" step="0.01" min="0" max="100" label="Nilai (0 - 100)" required />
            <x-form-input name="weight" type="number" step="0.01" min="1" max="100" label="Bobot (%)" :value="15" required />
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('pengampu.assessments.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-700">Batal</a>
            <button type="submit" class="rounded-lg bg-indigo-700 px-5 py-2 text-xs font-semibold text-white">Simpan Nilai</button>
        </div>
    </form>
</div>
@endsection
