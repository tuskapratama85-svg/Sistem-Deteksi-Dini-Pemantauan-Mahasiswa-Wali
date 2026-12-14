@extends('layouts.app')

@section('title', 'Catat Logbook Bimbingan')

@section('header')
    <div><h1 class="text-xl font-bold text-slate-900">Catat Logbook Bimbingan Baru</h1></div>
    <a href="{{ route('wali.logs.index') }}" class="text-xs font-semibold text-slate-600">&larr; Kembali</a>
@endsection

@section('content')
<div class="max-w-2xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <form method="POST" action="{{ route('wali.logs.store') }}" class="space-y-4">
        @csrf

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Mahasiswa Bimbingan <span class="text-rose-500">*</span></label>
                <select name="student_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">-- Pilih Mahasiswa --</option>
                    @foreach ($advisees as $st)
                        <option value="{{ $st->id }}" @selected((string)old('student_id', $selectedStudentId) === (string)$st->id)>
                            {{ $st->nim_nidn }} — {{ $st->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <x-form-input name="guidance_date" type="date" label="Tanggal Bimbingan" :value="date('Y-m-d')" required />
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tautkan Pengajuan Konsultasi (Opsional)</label>
            <select name="consultation_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">-- Bimbingan Langsung (Tanpa Pengajuan) --</option>
                @foreach ($consultations as $c)
                    <option value="{{ $c->id }}" @selected((string)old('consultation_id', $selectedConsultationId) === (string)$c->id)>
                        {{ $c->student?->name }} — {{ $c->topic }} ({{ $c->requested_date->format('d/m/Y') }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Ringkasan Masalah Akademik <span class="text-rose-500">*</span></label>
            <textarea name="problem_summary" rows="3" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('problem_summary') }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Solusi &amp; Arahan Dosen Wali <span class="text-rose-500">*</span></label>
            <textarea name="solution_notes" rows="4" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('solution_notes') }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Rencana Tindak Lanjut (Opsional)</label>
            <textarea name="follow_up_plan" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('follow_up_plan') }}</textarea>
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('wali.logs.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-700">Batal</a>
            <button type="submit" class="rounded-lg bg-indigo-700 px-5 py-2 text-xs font-semibold text-white">Simpan Logbook</button>
        </div>
    </form>
</div>
@endsection
