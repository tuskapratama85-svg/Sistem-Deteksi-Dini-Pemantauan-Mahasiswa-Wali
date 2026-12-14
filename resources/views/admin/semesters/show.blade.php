@extends('layouts.app')

@section('title', 'Detail Semester')

@section('header')
    <div>
        <h1 class="text-xl font-bold text-slate-900">{{ $semester->name }} ({{ $semester->code }})</h1>
        <p class="text-sm text-slate-500">{{ $semester->start_date->format('d M Y') }} &ndash; {{ $semester->end_date->format('d M Y') }}</p>
    </div>
    <a href="{{ route('admin.semesters.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700">Kembali</a>
@endsection

@section('content')
<div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <h2 class="text-sm font-bold text-slate-900 mb-3">Mata Kuliah Terdaftar ({{ $semester->courses->count() }})</h2>
    @if ($semester->courses->isEmpty())
        <p class="text-xs text-slate-500">Belum ada mata kuliah pada semester ini.</p>
    @else
        <ul class="divide-y divide-slate-100 text-sm">
            @foreach ($semester->courses as $c)
                <li class="py-2.5 flex items-center justify-between">
                    <div>
                        <span class="font-mono text-xs font-semibold text-indigo-700">{{ $c->code }}</span>
                        <span class="ml-2 font-medium text-slate-900">{{ $c->name }}</span>
                    </div>
                    <span class="text-xs text-slate-500">Pengampu: {{ $c->lecturer?->name }}</span>
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection
