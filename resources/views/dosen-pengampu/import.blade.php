@extends('layouts.app')

@section('title', 'Impor Data CSV / Excel')

@section('header')
    <div>
        <h1 class="text-xl font-bold text-slate-900">Impor Massal Presensi &amp; Nilai (CSV / Excel)</h1>
        <p class="text-sm text-slate-500">Unggah file CSV atau XLSX untuk merekap puluhan data mahasiswa sekaligus dan menghitung ulang risiko otomatis.</p>
    </div>
@endsection

@section('content')
<div class="grid gap-6 lg:grid-cols-12">
    <div class="lg:col-span-7 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
        <form method="POST" action="{{ route('pengampu.import.process') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Jenis Data Impor</label>
                <select name="import_type" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="attendance" @selected(old('import_type') === 'attendance')>Data Presensi Pertemuan</option>
                    <option value="assessment" @selected(old('import_type') === 'assessment')>Data Nilai Berkala (Kuis/Praktikum/Tugas/UTS)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Mata Kuliah</label>
                <select name="course_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @foreach ($courses as $c)
                        <option value="{{ $c->id }}" @selected(old('course_id') == $c->id)>{{ $c->code }} — {{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">File CSV / XLSX (Maks 5 MB)</label>
                <input type="file" name="file" accept=".csv,.txt,.xlsx" required
                       class="block w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-sm file:mr-4 file:rounded-md file:border-0 file:bg-indigo-700 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-indigo-800">
            </div>

            <button type="submit" class="rounded-lg bg-indigo-700 px-5 py-2.5 text-xs font-semibold text-white hover:bg-indigo-800">
                Proses Impor &amp; Sinkronkan Risiko
            </button>
        </form>
    </div>

    <div class="lg:col-span-5 space-y-4">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm space-y-3">
            <h2 class="text-sm font-bold text-slate-900">Unduh Template CSV</h2>
            <p class="text-xs text-slate-600">Gunakan template resmi agar urutan kolom sesuai dengan format sistem.</p>
            <div class="flex flex-col gap-2 pt-1">
                <a href="{{ route('pengampu.import.template', 'attendance') }}"
                   class="inline-flex items-center justify-between rounded-lg border border-slate-300 px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    <span>Template Presensi (template-presensi.csv)</span>
                    <span class="text-indigo-700">Unduh &darr;</span>
                </a>
                <a href="{{ route('pengampu.import.template', 'assessment') }}"
                   class="inline-flex items-center justify-between rounded-lg border border-slate-300 px-4 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    <span>Template Nilai Berkala (template-nilai.csv)</span>
                    <span class="text-indigo-700">Unduh &darr;</span>
                </a>
            </div>
        </div>

        @if (session('import_result'))
            @php $res = session('import_result'); @endphp
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm space-y-3">
                <h3 class="text-sm font-bold text-slate-900">Laporan Hasil Impor</h3>
                <p class="text-xs text-emerald-700 font-semibold">Berhasil diproses: {{ $res['success_count'] }} baris</p>
                @if (!empty($res['failed_rows']))
                    <div class="rounded-lg bg-rose-50 p-3 text-xs text-rose-800 space-y-1 max-h-48 overflow-y-auto">
                        <p class="font-bold">Baris dilewati ({{ count($res['failed_rows']) }}):</p>
                        @foreach ($res['failed_rows'] as $err)
                            <p>&bull; Baris {{ $err['row'] }}: {{ $err['reason'] }}</p>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
