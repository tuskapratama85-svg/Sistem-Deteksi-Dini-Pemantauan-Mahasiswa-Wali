@extends('layouts.app')

@section('title', 'Ubah Semester')

@section('header')
    <div>
        <h1 class="text-xl font-bold text-slate-900">Ubah Semester: {{ $semester->name }}</h1>
    </div>
    <a href="{{ route('admin.semesters.index') }}" class="text-xs font-semibold text-slate-600">&larr; Kembali</a>
@endsection

@section('content')
<div class="max-w-xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <form method="POST" action="{{ route('admin.semesters.update', $semester) }}" class="space-y-4">
        @csrf
        @method('PUT')
        <x-form-input name="code" label="Kode Semester" :value="$semester->code" required />
        <x-form-input name="name" label="Nama Semester" :value="$semester->name" required />
        <div class="grid gap-4 sm:grid-cols-2">
            <x-form-input name="start_date" type="date" label="Tanggal Mulai" :value="$semester->start_date->format('Y-m-d')" required />
            <x-form-input name="end_date" type="date" label="Tanggal Selesai" :value="$semester->end_date->format('Y-m-d')" required />
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('admin.semesters.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-700">Batal</a>
            <button type="submit" class="rounded-lg bg-indigo-700 px-5 py-2 text-xs font-semibold text-white">Perbarui</button>
        </div>
    </form>
</div>
@endsection
