@extends('layouts.app')

@section('title', 'Ubah Plotting Perwalian')

@section('header')
    <div><h1 class="text-xl font-bold text-slate-900">Ubah Plotting Perwalian</h1></div>
    <a href="{{ route('admin.advisorships.index') }}" class="text-xs font-semibold text-slate-600">&larr; Kembali</a>
@endsection

@section('content')
<div class="max-w-xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <form method="POST" action="{{ route('admin.advisorships.update', $advisorship) }}" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Semester</label>
            <select name="semester_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @foreach ($semesters as $sem)
                    <option value="{{ $sem->id }}" @selected($advisorship->semester_id == $sem->id)>{{ $sem->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Dosen Wali</label>
            <select name="advisor_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @foreach ($advisors as $adv)
                    <option value="{{ $adv->id }}" @selected($advisorship->advisor_id == $adv->id)>{{ $adv->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Mahasiswa</label>
            <select name="student_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @foreach ($students as $st)
                    <option value="{{ $st->id }}" @selected($advisorship->student_id == $st->id)>{{ $st->nim_nidn }} — {{ $st->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Status</label>
            <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="aktif" @selected($advisorship->status === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected($advisorship->status === 'nonaktif')>Nonaktif</option>
            </select>
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('admin.advisorships.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-700">Batal</a>
            <button type="submit" class="rounded-lg bg-indigo-700 px-5 py-2 text-xs font-semibold text-white">Perbarui</button>
        </div>
    </form>
</div>
@endsection
