@extends('layouts.app')

@section('title', 'Tambah Semester')

@section('header')
    <div>
        <h1 class="text-xl font-bold text-slate-900">Tambah Semester Akademik</h1>
    </div>
    <a href="{{ route('admin.semesters.index') }}" class="text-xs font-semibold text-slate-600">&larr; Kembali</a>
@endsection

@section('content')
<div class="max-w-xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <form method="POST" action="{{ route('admin.semesters.store') }}" class="space-y-4">
        @csrf
        <x-form-input name="code" label="Kode Semester" required placeholder="Contoh: 20262" />
        <x-form-input name="name" label="Nama Semester" required placeholder="Contoh: Genap 2026/2027" />
        <div class="grid gap-4 sm:grid-cols-2">
            <x-form-input name="start_date" type="date" label="Tanggal Mulai" required />
            <x-form-input name="end_date" type="date" label="Tanggal Selesai" required />
        </div>
        <label class="inline-flex items-center gap-2 text-xs text-slate-700">
            <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300 text-indigo-700">
            <span>Langsung jadikan semester aktif</span>
        </label>
        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('admin.semesters.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-700">Batal</a>
            <button type="submit" class="rounded-lg bg-indigo-700 px-5 py-2 text-xs font-semibold text-white">Simpan</button>
        </div>
    </form>
</div>
@endsection
