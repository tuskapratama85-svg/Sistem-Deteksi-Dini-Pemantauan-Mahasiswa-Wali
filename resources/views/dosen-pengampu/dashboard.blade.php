@extends('layouts.app')

@section('title', 'Dasbor Dosen Pengampu')

@section('header')
    <div>
        <h1 class="text-xl font-bold text-slate-900">Dasbor Dosen Pengampu</h1>
        <p class="text-sm text-slate-500">Kelola presensi pertemuan dan nilai berkala mata kuliah yang Anda ampu.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('pengampu.import.form') }}" class="rounded-lg bg-indigo-700 px-3.5 py-2 text-xs font-semibold text-white hover:bg-indigo-800">Impor CSV / Excel</a>
        <a href="{{ route('pengampu.assessments.create') }}" class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700">+ Input Nilai</a>
    </div>
@endsection

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card title="Mata Kuliah Diampu" :value="$stats['total_courses']" subtitle="{{ $activeSemester?->name ?? 'Semester Aktif' }}" color="indigo" />
        <x-stat-card title="Total Peserta Kelas" :value="$stats['total_students']" subtitle="Mahasiswa terdaftar" color="emerald" />
        <x-stat-card title="Rekaman Presensi" :value="$stats['total_attendances']" subtitle="Entri pertemuan 1–16" color="amber" />
        <x-stat-card title="Komponen Nilai" :value="$stats['total_assessments']" subtitle="Kuis, Praktikum, Tugas, UTS" color="rose" />
    </div>

    <div class="grid gap-5 md:grid-cols-2">
        @forelse ($courses as $course)
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm flex flex-col justify-between gap-4">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-bold font-mono text-indigo-700">{{ $course->code }}</span>
                        <span class="text-xs text-slate-500">{{ $course->sks }} SKS &bull; {{ $course->typeLabel() }}</span>
                    </div>
                    <h2 class="mt-2 text-lg font-bold text-slate-900">{{ $course->name }}</h2>
                    <p class="mt-1 text-xs text-slate-500">
                        {{ $course->students_count }} Mahasiswa &bull; {{ $course->attendances_count }} Presensi &bull; {{ $course->assessments_count }} Nilai
                    </p>
                </div>

                <div class="flex flex-wrap gap-2 pt-3 border-t border-slate-100">
                    <a href="{{ route('pengampu.attendances.batch', $course) }}"
                       class="rounded-lg bg-indigo-700 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-800 transition">
                        Input Presensi Kelas
                    </a>
                    <a href="{{ route('pengampu.attendances.index', ['course_id' => $course->id]) }}"
                       class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                        Riwayat Presensi
                    </a>
                    <a href="{{ route('pengampu.assessments.index', ['course_id' => $course->id]) }}"
                       class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                        Data Nilai
                    </a>
                </div>
            </div>
        @empty
            <div class="md:col-span-2">
                <x-empty-state title="Belum ada mata kuliah diampu" description="Hubungi Admin Prodi untuk penugasan mata kuliah pada semester aktif." />
            </div>
        @endforelse
    </div>
@endsection
