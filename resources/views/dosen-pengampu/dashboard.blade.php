@extends('layouts.app')

@section('title', 'Dasbor Dosen Pengampu')

@section('header')
    <div>
        <h1 class="font-display text-xl font-semibold text-ink-900">Dasbor Dosen Pengampu</h1>
        <p class="text-sm text-ink-600">Kelola presensi pertemuan dan nilai berkala mata kuliah yang Anda ampu.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('pengampu.import.form') }}" class="btn btn-primary">Impor CSV / Excel</a>
        <a href="{{ route('pengampu.assessments.create') }}" class="btn btn-outline">+ Input Nilai</a>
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
            <div class="card card-body flex flex-col justify-between gap-4">
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="tag border-navy-600/40 bg-navy-50 text-navy-700 font-mono">{{ $course->code }}</span>
                        <span class="tabular text-xs text-ink-500">{{ $course->sks }} SKS &bull; {{ $course->typeLabel() }}</span>
                    </div>
                    <h2 class="mt-2 font-display text-lg font-semibold text-ink-900">{{ $course->name }}</h2>
                    <p class="mt-1 text-xs text-ink-500">
                        {{ $course->students_count }} Mahasiswa &bull; {{ $course->attendances_count }} Presensi &bull; {{ $course->assessments_count }} Nilai
                    </p>
                </div>

                <div class="flex flex-wrap gap-2 border-t border-slate-200 pt-3">
                    <a href="{{ route('pengampu.attendances.batch', $course) }}" class="btn btn-primary btn-sm">Input Presensi Kelas</a>
                    <a href="{{ route('pengampu.attendances.index', ['course_id' => $course->id]) }}" class="btn btn-outline btn-sm">Riwayat Presensi</a>
                    <a href="{{ route('pengampu.assessments.index', ['course_id' => $course->id]) }}" class="btn btn-outline btn-sm">Data Nilai</a>
                </div>
            </div>
        @empty
            <div class="md:col-span-2">
                <x-empty-state title="Belum ada mata kuliah diampu" description="Hubungi Admin Prodi untuk penugasan mata kuliah pada semester aktif." />
            </div>
        @endforelse
    </div>
@endsection
