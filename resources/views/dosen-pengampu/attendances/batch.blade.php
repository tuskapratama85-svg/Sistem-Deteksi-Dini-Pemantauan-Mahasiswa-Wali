@extends('layouts.app')

@section('title', 'Input Presensi Kelas')

@section('header')
    <div>
        <h1 class="text-xl font-bold text-slate-900">Presensi Batch: {{ $course->code }} — {{ $course->name }}</h1>
        <p class="text-sm text-slate-500">Input kehadiran satu pertemuan untuk seluruh peserta kelas sekaligus.</p>
    </div>
    <a href="{{ route('pengampu.dashboard') }}" class="text-xs font-semibold text-slate-600">&larr; Kembali</a>
@endsection

@section('content')
    <form method="GET" action="{{ route('pengampu.attendances.batch', $course) }}" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm flex flex-wrap items-center gap-3">
        <label class="text-xs font-semibold text-slate-700">Pilih Pertemuan:</label>
        <select name="meeting_number" onchange="this.form.submit()" class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
            @for ($i = 1; $i <= 16; $i++)
                <option value="{{ $i }}" @selected($meetingNumber === $i)>Pertemuan Ke-{{ $i }}</option>
            @endfor
        </select>
        <span class="text-xs text-slate-500">Mengubah pertemuan akan memuat data yang sudah tersimpan jika ada.</span>
    </form>

    <form method="POST" action="{{ route('pengampu.attendances.batch.store', $course) }}" class="space-y-4">
        @csrf
        <input type="hidden" name="meeting_number" value="{{ $meetingNumber }}">

        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <label class="text-xs font-semibold text-slate-700">Tanggal Pertemuan Ke-{{ $meetingNumber }}:</label>
                <input type="date" name="meeting_date" value="{{ old('meeting_date', $defaultDate) }}" required
                       class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
            </div>
            <button type="submit" class="rounded-lg bg-indigo-700 px-5 py-2 text-xs font-semibold text-white hover:bg-indigo-800">
                Simpan Semua Presensi
            </button>
        </div>

        <x-data-table>
            <x-slot:head>
                <tr>
                    <th class="px-4 py-3">NIM</th>
                    <th class="px-4 py-3">Nama Mahasiswa</th>
                    <th class="px-4 py-3">Status Kehadiran</th>
                    <th class="px-4 py-3">Catatan</th>
                </tr>
            </x-slot:head>
            @foreach ($students as $st)
                @php
                    $current = $existing->get($st->id);
                    $currentStatus = old("entries.{$st->id}.status", $current?->status ?? 'hadir');
                    $currentNotes = old("entries.{$st->id}.notes", $current?->notes ?? '');
                @endphp
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-mono text-xs">{{ $st->nim_nidn }}</td>
                    <td class="px-4 py-3 font-semibold text-slate-900">{{ $st->name }}</td>
                    <td class="px-4 py-3">
                        <div class="flex flex-wrap gap-3 text-xs">
                            @foreach (['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpa' => 'Alpa'] as $val => $lbl)
                                <label class="inline-flex items-center gap-1.5 cursor-pointer">
                                    <input type="radio" name="entries[{{ $st->id }}][status]" value="{{ $val }}" @checked($currentStatus === $val)
                                           class="text-indigo-700 focus:ring-indigo-600">
                                    <span>{{ $lbl }}</span>
                                </label>
                            @endforeach
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        <input type="text" name="entries[{{ $st->id }}][notes]" value="{{ $currentNotes }}" placeholder="Opsional..."
                               class="w-full rounded-lg border border-slate-300 px-2.5 py-1 text-xs">
                    </td>
                </tr>
            @endforeach
        </x-data-table>
    </form>
@endsection
