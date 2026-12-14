@extends('layouts.app')

@section('title', 'Detail Nilai')

@section('header')
    <div><h1 class="text-xl font-bold text-slate-900">Detail Komponen Nilai</h1></div>
    <a href="{{ route('pengampu.assessments.index') }}" class="btn btn-outline">Kembali</a>
@endsection

@section('content')
<div class="max-w-xl card card-body space-y-3 text-sm">
    <p><span class="text-slate-500">Mata Kuliah:</span> <strong>{{ $assessment->course?->code }} — {{ $assessment->course?->name }}</strong></p>
    <p><span class="text-slate-500">Mahasiswa:</span> <strong>{{ $assessment->student?->name }}</strong> ({{ $assessment->student?->nim_nidn }})</p>
    <p><span class="text-slate-500">Komponen:</span> {{ $assessment->typeLabel() }} — {{ $assessment->title }}</p>
    <p><span class="text-slate-500">Nilai:</span> <strong>{{ $assessment->score }}</strong> (Bobot {{ $assessment->weight }}%)</p>
    <p><span class="text-slate-500">Dicatat oleh:</span> {{ $assessment->recorder?->name ?? '-' }}</p>
</div>
@endsection
