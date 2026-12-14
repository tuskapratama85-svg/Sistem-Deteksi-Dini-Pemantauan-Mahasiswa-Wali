@extends('layouts.app')

@section('title', 'Detail Pengajuan Konsultasi')

@section('header')
    <div><h1 class="text-xl font-bold text-slate-900">Detail Konsultasi</h1></div>
    <a href="{{ route('mahasiswa.consultations.index') }}" class="btn btn-outline">Kembali</a>
@endsection

@section('content')
<div class="max-w-2xl card card-body space-y-4 text-sm">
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
        <div class="rounded-md border border-navy-700/25 bg-navy-50 p-3 text-xs text-ink-700">
            <strong class="text-ink-900">Catatan Dosen Wali:</strong> {{ $consultation->advisor_notes }}
        </div>
    @endif
</div>
@endsection
