@extends('layouts.app')

@section('title', 'Tambah Mata Kuliah')

@section('header')
    <div><h1 class="text-xl font-bold text-slate-900">Tambah Mata Kuliah</h1></div>
    <a href="{{ route('admin.courses.index') }}" class="text-xs font-semibold text-slate-600">&larr; Kembali</a>
@endsection

@section('content')
<div class="max-w-2xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <form method="POST" action="{{ route('admin.courses.store') }}" class="space-y-4">
        @csrf
        <div class="grid gap-4 sm:grid-cols-2">
            <x-form-input name="code" label="Kode Mata Kuliah" required placeholder="Contoh: IK401" />
            <x-form-input name="sks" type="number" label="Jumlah SKS" :value="3" min="1" max="6" required />
        </div>
        <x-form-input name="name" label="Nama Mata Kuliah" required />
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Jenis</label>
                <select name="type" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="teori">Teori</option>
                    <option value="praktikum">Praktikum</option>
                    <option value="teori_praktikum" selected>Teori &amp; Praktikum</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Semester</label>
                <select name="semester_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @foreach ($semesters as $sem)
                        <option value="{{ $sem->id }}" @selected($sem->is_active)>{{ $sem->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Dosen Pengampu</label>
            <select name="lecturer_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">-- Pilih Dosen Pengampu --</option>
                @foreach ($lecturers as $lec)
                    <option value="{{ $lec->id }}">{{ $lec->name }} ({{ $lec->nim_nidn }})</option>
                @endforeach
            </select>
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('admin.courses.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-700">Batal</a>
            <button type="submit" class="rounded-lg bg-indigo-700 px-5 py-2 text-xs font-semibold text-white">Simpan</button>
        </div>
    </form>
</div>
@endsection
