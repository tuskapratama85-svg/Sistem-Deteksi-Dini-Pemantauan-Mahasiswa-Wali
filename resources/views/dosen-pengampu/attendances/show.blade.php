@extends('layouts.app')

@section('title', 'Detail Presensi')

@section('header')
    <div><h1 class="text-xl font-bold text-slate-900">Detail Presensi</h1></div>
    <a href="{{ route('pengampu.attendances.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700">Kembali</a>
@endsection

@section('content')
<div class="max-w-xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm space-y-3 text-sm">
    <p><span class="text-slate-500">Mata Kuliah:</span> <strong>{{ $attendance->course?->code }} — {{ $attendance->course?->name }}</strong></p>
    <p><span class="text-slate-500">Mahasiswa:</span> <strong>{{ $attendance->student?->name }}</strong> ({{ $attendance->student?->nim_nidn }})</p>
    <p><span class="text-slate-500">Pertemuan Ke:</span> {{ $attendance->meeting_number }}</p>
    <p><span class="text-slate-500">Tanggal:</span> {{ $attendance->meeting_date->format('d M Y') }}</p>
    <p><span class="text-slate-500">Status:</span> <strong>{{ ucfirst($attendance->status) }}</strong></p>
    <p><span class="text-slate-500">Catatan:</span> {{ $attendance->notes ?? '-' }}</p>
    <p><span class="text-slate-500">Dicatat oleh:</span> {{ $attendance->recorder?->name ?? '-' }}</p>
</div>
@endsection
