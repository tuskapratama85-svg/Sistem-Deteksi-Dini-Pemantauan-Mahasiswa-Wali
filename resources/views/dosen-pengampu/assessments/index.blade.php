@extends('layouts.app')

@section('title', 'Data Nilai Berkala')

@section('header')
    <div>
        <h1 class="text-xl font-bold text-slate-900">Data Nilai Berkala</h1>
        <p class="text-sm text-slate-500">Kelola nilai Kuis, Praktikum, Tugas, dan UTS mahasiswa pada kelas Anda.</p>
    </div>
    <a href="{{ route('pengampu.assessments.create') }}" class="rounded-lg bg-indigo-700 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-800">+ Tambah Nilai</a>
@endsection

@section('content')
    <form method="GET" action="{{ route('pengampu.assessments.index') }}" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, NIM, atau judul evaluasi..." class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm">
        <select name="course_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua Mata Kuliah</option>
            @foreach ($courses as $c)
                <option value="{{ $c->id }}" @selected((string)$courseId === (string)$c->id)>{{ $c->code }} - {{ $c->name }}</option>
            @endforeach
        </select>
        <select name="type" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua Jenis</option>
            <option value="kuis" @selected($type === 'kuis')>Kuis</option>
            <option value="praktikum" @selected($type === 'praktikum')>Praktikum</option>
            <option value="tugas" @selected($type === 'tugas')>Tugas</option>
            <option value="uts" @selected($type === 'uts')>UTS</option>
        </select>
        <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-xs font-semibold text-white">Filter</button>
    </form>

    <x-data-table :pagination="$assessments">
        <x-slot:head>
            <tr>
                <th class="px-4 py-3">Mata Kuliah</th>
                <th class="px-4 py-3">Mahasiswa</th>
                <th class="px-4 py-3">Komponen</th>
                <th class="px-4 py-3 text-right">Nilai</th>
                <th class="px-4 py-3 text-right">Bobot</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </x-slot:head>
        @forelse ($assessments as $item)
            <tr class="hover:bg-slate-50">
                <td class="px-4 py-3">
                    <span class="font-mono text-xs font-bold text-indigo-700">{{ $item->course?->code }}</span>
                    <span class="block text-xs text-slate-600">{{ $item->course?->name }}</span>
                </td>
                <td class="px-4 py-3">
                    <p class="font-semibold text-slate-900">{{ $item->student?->name }}</p>
                    <p class="text-xs font-mono text-slate-500">{{ $item->student?->nim_nidn }}</p>
                </td>
                <td class="px-4 py-3">
                    <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-700">{{ $item->typeLabel() }}</span>
                    <span class="ml-1.5 text-xs font-medium text-slate-800">{{ $item->title }}</span>
                </td>
                <td class="px-4 py-3 text-right font-bold {{ (float)$item->score < 55 ? 'text-rose-600' : ((float)$item->score < 70 ? 'text-amber-600' : 'text-emerald-700') }}">
                    {{ number_format((float) $item->score, 1) }}
                </td>
                <td class="px-4 py-3 text-right text-xs text-slate-600">{{ number_format((float) $item->weight, 0) }}%</td>
                <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                    <a href="{{ route('pengampu.assessments.show', $item) }}" class="text-xs font-semibold text-slate-600">Detail</a>
                    <a href="{{ route('pengampu.assessments.edit', $item) }}" class="text-xs font-semibold text-indigo-700 hover:underline">Ubah</a>
                    <form method="POST" action="{{ route('pengampu.assessments.destroy', $item) }}" class="inline" onsubmit="return confirm('Hapus nilai ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="px-4 py-8 text-center text-xs text-slate-500">Belum ada data nilai berkala.</td></tr>
        @endforelse
    </x-data-table>
@endsection
