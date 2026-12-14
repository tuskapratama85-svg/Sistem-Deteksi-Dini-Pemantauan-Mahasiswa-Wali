@extends('layouts.app')

@section('title', 'Detail Plotting Perwalian')

@section('header')
    <div><h1 class="text-xl font-bold text-slate-900">Detail Plotting Perwalian</h1></div>
    <a href="{{ route('admin.advisorships.index') }}" class="btn btn-outline">Kembali</a>
@endsection

@section('content')
<div class="max-w-2xl card card-body space-y-3 text-sm">
    <p><span class="text-slate-500">Mahasiswa:</span> <strong>{{ $advisorship->student?->name }}</strong> ({{ $advisorship->student?->nim_nidn }})</p>
    <p><span class="text-slate-500">Dosen Wali:</span> <strong>{{ $advisorship->advisor?->name }}</strong> ({{ $advisorship->advisor?->nim_nidn }})</p>
    <p><span class="text-slate-500">Semester:</span> {{ $advisorship->semester?->name }}</p>
    <p><span class="text-slate-500">Status:</span> <x-status-badge :status="$advisorship->status" /></p>
    <p><span class="text-slate-500">Jumlah Konsultasi:</span> {{ $advisorship->consultations->count() }} &bull; <span class="text-slate-500">Logbook Bimbingan:</span> {{ $advisorship->guidanceLogs->count() }}</p>
</div>
@endsection
