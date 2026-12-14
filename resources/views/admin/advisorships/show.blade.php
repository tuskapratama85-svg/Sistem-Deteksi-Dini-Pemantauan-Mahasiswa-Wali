@extends('layouts.app')

@section('title', 'Detail Plotting Perwalian')

@section('header')
    <div><h1 class="text-xl font-bold text-slate-900">Detail Plotting Perwalian</h1></div>
    <a href="{{ route('admin.advisorships.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700">Kembali</a>
@endsection

@section('content')
<div class="max-w-2xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm space-y-3 text-sm">
    <p><span class="text-slate-500">Mahasiswa:</span> <strong>{{ $advisorship->student?->name }}</strong> ({{ $advisorship->student?->nim_nidn }})</p>
    <p><span class="text-slate-500">Dosen Wali:</span> <strong>{{ $advisorship->advisor?->name }}</strong> ({{ $advisorship->advisor?->nim_nidn }})</p>
    <p><span class="text-slate-500">Semester:</span> {{ $advisorship->semester?->name }}</p>
    <p><span class="text-slate-500">Status:</span> <x-status-badge :status="$advisorship->status" /></p>
    <p><span class="text-slate-500">Jumlah Konsultasi:</span> {{ $advisorship->consultations->count() }} &bull; <span class="text-slate-500">Logbook Bimbingan:</span> {{ $advisorship->guidanceLogs->count() }}</p>
</div>
@endsection
