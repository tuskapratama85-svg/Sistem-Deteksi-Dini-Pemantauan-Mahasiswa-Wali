@extends('layouts.app')

@section('title', 'Data Presensi Perkuliahan')

@section('header')
    <div>
        <h1 class="text-xl font-bold text-slate-900">Data Presensi Perkuliahan</h1>
        <p class="text-sm text-slate-500">Kelola presensi pertemuan ke-1 s.d. ke-16 pada kelas yang Anda ampu.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        @if ($courses->isNotEmpty())
            <a href="{{ route('pengampu.attendances.batch', $courses->first()) }}" class="rounded-lg bg-emerald-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-emerald-700">Input Batch Pertemuan</a>
        @endif
        <a href="{{ route('pengampu.attendances.create') }}" class="rounded-lg bg-indigo-700 px-3.5 py-2 text-xs font-semibold text-white hover:bg-indigo-800">+ Tambah Presensi</a>
    </div>
@endsection

@section('content')
    <form method="GET" action="{{ route('pengampu.attendances.index') }}" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama atau NIM mahasiswa..." class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <select name="course_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua Mata Kuliah</option>
            @foreach ($courses as $c)
                <option value="{{ $c->id }}" @selected((string)$courseId === (string)$c->id)>{{ $c->code }} - {{ $c->name }}</option>
            @endforeach
        </select>
        <select name="meeting_number" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua Pertemuan</option>
            @for ($i = 1; $i <= 16; $i++)
                <option value="{{ $i }}" @selected((string)$meetingNumber === (string)$i)>Pertemuan {{ $i }}</option>
            @endfor
        </select>
        <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-xs font-semibold text-white">Filter</button>
    </form>

    <x-data-table :pagination="$attendances">
        <x-slot:head>
            <tr>
                <th class="px-4 py-3">Mata Kuliah</th>
                <th class="px-4 py-3">Mahasiswa</th>
                <th class="px-4 py-3">Pertemuan</th>
                <th class="px-4 py-3">Tanggal</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </x-slot:head>
        @forelse ($attendances as $att)
            @php
                $badgeClass = match ($att->status) {
                    'hadir' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20',
                    'izin', 'sakit' => 'bg-amber-50 text-amber-700 ring-1 ring-amber-600/20',
                    default => 'bg-rose-50 text-rose-700 ring-1 ring-rose-600/20',
                };
            @endphp
            <tr class="hover:bg-slate-50">
                <td class="px-4 py-3">
                    <span class="font-mono text-xs font-bold text-indigo-700">{{ $att->course?->code }}</span>
                    <span class="block text-xs text-slate-600">{{ $att->course?->name }}</span>
                </td>
                <td class="px-4 py-3">
                    <p class="font-semibold text-slate-900">{{ $att->student?->name }}</p>
                    <p class="text-xs font-mono text-slate-500">{{ $att->student?->nim_nidn }}</p>
                </td>
                <td class="px-4 py-3 text-xs font-semibold">Ke-{{ $att->meeting_number }}</td>
                <td class="px-4 py-3 text-xs text-slate-600">{{ $att->meeting_date->format('d/m/Y') }}</td>
                <td class="px-4 py-3">
                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $badgeClass }}">{{ ucfirst($att->status) }}</span>
                </td>
                <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                    <a href="{{ route('pengampu.attendances.show', $att) }}" class="text-xs font-semibold text-slate-600">Detail</a>
                    <a href="{{ route('pengampu.attendances.edit', $att) }}" class="text-xs font-semibold text-indigo-700 hover:underline">Ubah</a>
                    <form method="POST" action="{{ route('pengampu.attendances.destroy', $att) }}" class="inline" onsubmit="return confirm('Hapus entri presensi ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="px-4 py-8 text-center text-xs text-slate-500">Belum ada data presensi yang cocok.</td></tr>
        @endforelse
    </x-data-table>
@endsection
