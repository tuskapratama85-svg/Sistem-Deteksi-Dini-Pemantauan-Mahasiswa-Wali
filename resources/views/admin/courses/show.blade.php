@extends('layouts.app')

@section('title', 'Peserta Mata Kuliah')

@section('header')
    <div>
        <h1 class="text-xl font-bold text-slate-900">{{ $course->code }} — {{ $course->name }}</h1>
        <p class="text-sm text-slate-500">Semester: {{ $course->semester?->name }} &bull; Pengampu: {{ $course->lecturer?->name }}</p>
    </div>
    <a href="{{ route('admin.courses.index') }}" class="btn btn-outline">&larr; Kembali</a>
@endsection

@section('content')
<div class="card card-body">
    <h2 class="text-sm font-bold text-slate-900">Kelola Peserta Kelas (Multi-Select)</h2>
    <p class="text-xs text-slate-500 mt-1 mb-4">Centang mahasiswa yang mengikuti mata kuliah ini, lalu simpan untuk menyinkronkan peserta &amp; status risiko.</p>

    <form method="POST" action="{{ route('admin.courses.enroll', $course) }}" class="space-y-4">
        @csrf
        <div class="grid gap-2.5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($allStudents as $st)
                <label class="flex items-center gap-3 rounded-lg border border-slate-200 p-3 hover:bg-slate-50 cursor-pointer">
                    <input type="checkbox" name="student_ids[]" value="{{ $st->id }}"
                           @checked(in_array($st->id, $enrolledIds, true))
                           class="rounded border-slate-300 text-indigo-700 focus:ring-indigo-600">
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-slate-900 truncate">{{ $st->name }}</p>
                        <p class="text-[11px] font-mono text-slate-500">{{ $st->nim_nidn }}</p>
                    </div>
                </label>
            @endforeach
        </div>

        <div class="flex justify-end pt-3 border-t border-slate-100">
            <button type="submit" class="btn btn-primary">
                Simpan Daftar Peserta
            </button>
        </div>
    </form>
</div>
@endsection
