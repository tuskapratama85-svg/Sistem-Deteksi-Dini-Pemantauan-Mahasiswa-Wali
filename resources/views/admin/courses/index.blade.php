@extends('layouts.app')

@section('title', 'Mata Kuliah & Kelas')

@section('header')
    <div>
        <h1 class="text-xl font-bold text-slate-900">Mata Kuliah &amp; Peserta Kelas</h1>
        <p class="text-sm text-slate-500">Kelola mata kuliah, Dosen Pengampu, serta daftar mahasiswa peserta.</p>
    </div>
    <a href="{{ route('admin.courses.create') }}" class="rounded-lg bg-indigo-700 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-800">+ Tambah Mata Kuliah</a>
@endsection

@section('content')
    <form method="GET" action="{{ route('admin.courses.index') }}" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari kode atau nama mata kuliah..."
               class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <select name="semester_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua Semester</option>
            @foreach ($semesters as $sem)
                <option value="{{ $sem->id }}" @selected((string)$semesterId === (string)$sem->id)>{{ $sem->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-xs font-semibold text-white">Filter</button>
    </form>

    <x-data-table :pagination="$courses">
        <x-slot:head>
            <tr>
                <th class="px-4 py-3">Kode</th>
                <th class="px-4 py-3">Mata Kuliah</th>
                <th class="px-4 py-3">Dosen Pengampu</th>
                <th class="px-4 py-3">Semester</th>
                <th class="px-4 py-3 text-center">Peserta</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </x-slot:head>
        @forelse ($courses as $course)
            <tr class="hover:bg-slate-50">
                <td class="px-4 py-3 font-mono text-xs font-bold text-indigo-700">{{ $course->code }}</td>
                <td class="px-4 py-3">
                    <p class="font-semibold text-slate-900">{{ $course->name }}</p>
                    <p class="text-xs text-slate-500">{{ $course->sks }} SKS &bull; {{ $course->typeLabel() }}</p>
                </td>
                <td class="px-4 py-3 text-xs text-slate-700">{{ $course->lecturer?->name }}</td>
                <td class="px-4 py-3 text-xs text-slate-600">{{ $course->semester?->name }}</td>
                <td class="px-4 py-3 text-center">
                    <span class="inline-flex rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-semibold text-indigo-700">{{ $course->students_count }} Mhs</span>
                </td>
                <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                    <a href="{{ route('admin.courses.show', $course) }}" class="text-xs font-semibold text-emerald-700 hover:underline">Kelola Peserta</a>
                    <a href="{{ route('admin.courses.edit', $course) }}" class="text-xs font-semibold text-indigo-700 hover:underline">Ubah</a>
                    <form method="POST" action="{{ route('admin.courses.destroy', $course) }}" class="inline" onsubmit="return confirm('Hapus mata kuliah {{ $course->name }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="px-4 py-8 text-center text-xs text-slate-500">Belum ada data mata kuliah.</td></tr>
        @endforelse
    </x-data-table>
@endsection
