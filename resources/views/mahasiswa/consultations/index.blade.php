@extends('layouts.app')

@section('title', 'Jadwal Konsultasi Saya')

@section('header')
    <div>
        <h1 class="text-xl font-bold text-slate-900">Pengajuan Jadwal Konsultasi</h1>
        <p class="text-sm text-slate-500">Dosen Wali Anda: <strong>{{ $advisorship?->advisor?->name ?? 'Belum diplotting' }}</strong></p>
    </div>
    @if ($advisorship)
        <a href="{{ route('mahasiswa.consultations.create') }}" class="rounded-lg bg-indigo-700 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-800">+ Ajukan Konsultasi</a>
    @endif
@endsection

@section('content')
    <x-data-table :pagination="$consultations">
        <x-slot:head>
            <tr>
                <th class="px-4 py-3">Jadwal Usulan</th>
                <th class="px-4 py-3">Topik &amp; Catatan</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </x-slot:head>
        @forelse ($consultations as $c)
            <tr class="hover:bg-slate-50">
                <td class="px-4 py-3 text-xs whitespace-nowrap">
                    <p class="font-bold text-slate-900">{{ $c->requested_date->format('d M Y') }}</p>
                    <p class="text-slate-500">Pukul {{ substr((string)$c->requested_time, 0, 5) }}</p>
                </td>
                <td class="px-4 py-3 text-xs max-w-md">
                    <p class="font-semibold text-slate-900">{{ $c->topic }}</p>
                    @if ($c->advisor_notes)
                        <p class="text-indigo-700 mt-0.5">Catatan Dosen: {{ $c->advisor_notes }}</p>
                    @endif
                </td>
                <td class="px-4 py-3"><x-status-badge :status="$c->status" /></td>
                <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                    <a href="{{ route('mahasiswa.consultations.show', $c) }}" class="text-xs font-semibold text-slate-600">Detail</a>
                    @if ($c->status === 'menunggu')
                        <a href="{{ route('mahasiswa.consultations.edit', $c) }}" class="text-xs font-semibold text-indigo-700 hover:underline">Ubah</a>
                        <form method="POST" action="{{ route('mahasiswa.consultations.destroy', $c) }}" class="inline" onsubmit="return confirm('Batalkan pengajuan konsultasi ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Batalkan</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="px-4 py-8 text-center text-xs text-slate-500">Belum ada pengajuan jadwal konsultasi.</td></tr>
        @endforelse
    </x-data-table>
@endsection
