@extends('layouts.app')

@section('title', 'Semester Akademik')

@section('header')
    <div>
        <h1 class="text-xl font-bold text-slate-900">Semester Akademik</h1>
        <p class="text-sm text-slate-500">Kelola periode semester dan tentukan satu semester aktif.</p>
    </div>
    <a href="{{ route('admin.semesters.create') }}" class="rounded-lg bg-indigo-700 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-800">+ Tambah Semester</a>
@endsection

@section('content')
<x-data-table :pagination="$semesters">
    <x-slot:head>
        <tr>
            <th class="px-4 py-3">Kode</th>
            <th class="px-4 py-3">Nama Semester</th>
            <th class="px-4 py-3">Rentang Tanggal</th>
            <th class="px-4 py-3 text-center">MK / Perwalian</th>
            <th class="px-4 py-3">Status</th>
            <th class="px-4 py-3 text-right">Aksi</th>
        </tr>
    </x-slot:head>
    @foreach ($semesters as $sem)
        <tr class="hover:bg-slate-50">
            <td class="px-4 py-3 font-mono text-xs font-semibold">{{ $sem->code }}</td>
            <td class="px-4 py-3 font-semibold text-slate-900">{{ $sem->name }}</td>
            <td class="px-4 py-3 text-xs text-slate-600">{{ $sem->start_date->format('d M Y') }} &ndash; {{ $sem->end_date->format('d M Y') }}</td>
            <td class="px-4 py-3 text-center text-xs">{{ $sem->courses_count }} MK &bull; {{ $sem->advisorships_count }} Wali</td>
            <td class="px-4 py-3">
                @if ($sem->is_active)
                    <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-600/20">Aktif</span>
                @else
                    <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600">Nonaktif</span>
                @endif
            </td>
            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                @if (! $sem->is_active)
                    <form method="POST" action="{{ route('admin.semesters.activate', $sem) }}" class="inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="text-xs font-semibold text-emerald-700 hover:underline">Aktifkan</button>
                    </form>
                @endif
                <a href="{{ route('admin.semesters.show', $sem) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">Detail</a>
                <a href="{{ route('admin.semesters.edit', $sem) }}" class="text-xs font-semibold text-indigo-700 hover:underline">Ubah</a>
                @if (! $sem->is_active)
                    <form method="POST" action="{{ route('admin.semesters.destroy', $sem) }}" class="inline" onsubmit="return confirm('Hapus semester {{ $sem->name }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                    </form>
                @endif
            </td>
        </tr>
    @endforeach
</x-data-table>
@endsection
