@extends('layouts.app')

@section('title', 'Detail Pengajuan Konsultasi')

@section('header')
    <div><h1 class="text-xl font-bold text-slate-900">Detail Konsultasi</h1></div>
    <a href="{{ route('mahasiswa.consultations.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700">Kembali</a>
@endsection

@section('content')
<div class="max-w-2xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm space-y-4 text-sm">
    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
        <div>
            <p class="font-bold text-slate-900">{{ $consultation->topic }}</p>
            <p class="text-xs text-slate-500">Jadwal: {{ $consultation->requested_date->format('d M Y') }} pukul {{ substr((string)$consultation->requested_time, 0, 5) }}</p>
        </div>
        <x-status-badge :status="$consultation->status" />
    </div>
    <div>
        <p class="text-xs font-bold uppercase text-slate-500">Dosen Wali</p>
        <p class="mt-1">{{ $consultation->advisor?->name }} ({{ $consultation->advisor?->email }})</p>
    </div>
    <div>
        <p class="text-xs font-bold uppercase text-slate-500">Keluhan / Detail</p>
        <p class="mt-1 text-slate-700">{{ $consultation->description }}</p>
    </div>
    @if ($consultation->advisor_notes)
        <div class="rounded-lg bg-indigo-50 p-3 text-xs text-indigo-900">
            <strong>Catatan Dosen Wali:</strong> {{ $consultation->advisor_notes }}
        </div>
    @endif
</div>
@endsection
