@extends('layouts.app')

@section('title', 'Plotting Perwalian')

@section('header')
    <div>
        <h1 class="text-xl font-bold text-slate-900">Plotting Perwalian Akademik</h1>
        <p class="text-sm text-slate-500">Pemetaan mahasiswa aktif ke Dosen Pembimbing Akademik (Dosen Wali) per semester.</p>
    </div>
    <a href="{{ route('admin.advisorships.create') }}" class="rounded-lg bg-indigo-700 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-800">+ Tambah Plotting</a>
@endsection

@section('content')
    <form method="GET" action="{{ route('admin.advisorships.index') }}" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama atau NIM mahasiswa..." class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <select name="advisor_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua Dosen Wali</option>
            @foreach ($advisors as $adv)
                <option value="{{ $adv->id }}" @selected((string)$advisorId === (string)$adv->id)>{{ $adv->name }}</option>
            @endforeach
        </select>
        <select name="semester_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua Semester</option>
            @foreach ($semesters as $sem)
                <option value="{{ $sem->id }}" @selected((string)$semesterId === (string)$sem->id)>{{ $sem->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-xs font-semibold text-white">Filter</button>
    </form>

    <x-data-table :pagination="$advisorships">
        <x-slot:head>
            <tr>
                <th class="px-4 py-3">Mahasiswa</th>
                <th class="px-4 py-3">Dosen Wali</th>
                <th class="px-4 py-3">Semester</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </x-slot:head>
        @forelse ($advisorships as $row)
            <tr class="hover:bg-slate-50">
                <td class="px-4 py-3">
                    <p class="font-semibold text-slate-900">{{ $row->student?->name }}</p>
                    <p class="text-xs font-mono text-slate-500">{{ $row->student?->nim_nidn }}</p>
                </td>
                <td class="px-4 py-3 text-xs font-medium text-slate-700">{{ $row->advisor?->name }}</td>
                <td class="px-4 py-3 text-xs text-slate-600">{{ $row->semester?->name }}</td>
                <td class="px-4 py-3"><x-status-badge :status="$row->status" /></td>
                <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                    <a href="{{ route('admin.advisorships.show', $row) }}" class="text-xs font-semibold text-slate-600">Detail</a>
                    <a href="{{ route('admin.advisorships.edit', $row) }}" class="text-xs font-semibold text-indigo-700 hover:underline">Ubah</a>
                    <form method="POST" action="{{ route('admin.advisorships.destroy', $row) }}" class="inline" onsubmit="return confirm('Hapus plotting perwalian ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="px-4 py-8 text-center text-xs text-slate-500">Belum ada plotting perwalian.</td></tr>
        @endforelse
    </x-data-table>
@endsection
