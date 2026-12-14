@extends('layouts.app')

@section('title', 'Ubah Mata Kuliah')

@section('header')
    <div><h1 class="text-xl font-bold text-slate-900">Ubah Mata Kuliah: {{ $course->code }}</h1></div>
    <a href="{{ route('admin.courses.index') }}" class="text-xs font-semibold text-slate-600">&larr; Kembali</a>
@endsection

@section('content')
<div class="max-w-2xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <form method="POST" action="{{ route('admin.courses.update', $course) }}" class="space-y-4">
        @csrf
        @method('PUT')
        <div class="grid gap-4 sm:grid-cols-2">
            <x-form-input name="code" label="Kode Mata Kuliah" :value="$course->code" required />
            <x-form-input name="sks" type="number" label="Jumlah SKS" :value="$course->sks" min="1" max="6" required />
        </div>
        <x-form-input name="name" label="Nama Mata Kuliah" :value="$course->name" required />
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Jenis</label>
                <select name="type" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="teori" @selected($course->type === 'teori')>Teori</option>
                    <option value="praktikum" @selected($course->type === 'praktikum')>Praktikum</option>
                    <option value="teori_praktikum" @selected($course->type === 'teori_praktikum')>Teori &amp; Praktikum</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Semester</label>
                <select name="semester_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @foreach ($semesters as $sem)
                        <option value="{{ $sem->id }}" @selected($course->semester_id == $sem->id)>{{ $sem->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Dosen Pengampu</label>
            <select name="lecturer_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @foreach ($lecturers as $lec)
                    <option value="{{ $lec->id }}" @selected($course->lecturer_id == $lec->id)>{{ $lec->name }} ({{ $lec->nim_nidn }})</option>
                @endforeach
            </select>
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('admin.courses.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-700">Batal</a>
            <button type="submit" class="rounded-lg bg-indigo-700 px-5 py-2 text-xs font-semibold text-white">Perbarui</button>
        </div>
    </form>
</div>
@endsection
