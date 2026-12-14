@extends('layouts.app')

@section('title', 'Pengajuan Konsultasi Mahasiswa')

@section('header')
    <div>
        <h1 class="text-xl font-bold text-slate-900">Pengajuan Konsultasi Bimbingan</h1>
        <p class="text-sm text-slate-500">Setujui, tolak, atau selesaikan jadwal konsultasi yang diajukan mahasiswa wali Anda.</p>
    </div>
@endsection

@section('content')
    <form method="GET" action="{{ route('wali.consultations.index') }}" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm flex gap-3">
        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua Status</option>
            <option value="menunggu" @selected($status === 'menunggu')>Menunggu</option>
            <option value="disetujui" @selected($status === 'disetujui')>Disetujui</option>
            <option value="selesai" @selected($status === 'selesai')>Selesai</option>
            <option value="ditolak" @selected($status === 'ditolak')>Ditolak</option>
        </select>
        <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-xs font-semibold text-white">Filter</button>
    </form>

    <div class="space-y-4">
        @forelse ($consultations as $c)
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-slate-900">{{ $c->student?->name }}</span>
                            <span class="font-mono text-xs text-slate-500">({{ $c->student?->nim_nidn }})</span>
                            <x-status-badge :status="$c->status" />
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Jadwal Usulan: <strong>{{ $c->requested_date->format('d M Y') }}</strong> pukul <strong>{{ substr((string)$c->requested_time, 0, 5) }}</strong>
                        </p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('wali.advisees.show', $c->student_id) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700">Profil Risiko</a>
                        @if (in_array($c->status, ['disetujui', 'menunggu'], true) && ! $c->guidanceLog)
                            <a href="{{ route('wali.logs.create', ['student_id' => $c->student_id, 'consultation_id' => $c->id]) }}"
                               class="rounded-lg bg-indigo-700 px-3 py-1.5 text-xs font-semibold text-white">
                                Catat ke Logbook
                            </a>
                        @endif
                    </div>
                </div>

                <div class="rounded-lg bg-slate-50 p-3 text-xs space-y-1">
                    <p class="font-bold text-slate-800">Topik: {{ $c->topic }}</p>
                    <p class="text-slate-600">{{ $c->description }}</p>
                    @if ($c->advisor_notes)
                        <p class="pt-1 text-indigo-800"><strong>Catatan Dosen Wali:</strong> {{ $c->advisor_notes }}</p>
                    @endif
                </div>

                <form method="POST" action="{{ route('wali.consultations.update', $c) }}" class="flex flex-col sm:flex-row gap-2 pt-2 border-t border-slate-100">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs">
                        <option value="disetujui" @selected($c->status === 'disetujui')>Setujui</option>
                        <option value="selesai" @selected($c->status === 'selesai')>Tandai Selesai</option>
                        <option value="ditolak" @selected($c->status === 'ditolak')>Tolak (Isi Alasan)</option>
                    </select>
                    <input type="text" name="advisor_notes" value="{{ $c->advisor_notes }}" placeholder="Catatan / lokasi / alasan penolakan..."
                           class="flex-1 rounded-lg border border-slate-300 px-3 py-1.5 text-xs">
                    <button type="submit" class="rounded-lg bg-slate-800 px-4 py-1.5 text-xs font-semibold text-white hover:bg-slate-900">
                        Simpan Status
                    </button>
                </form>
            </div>
        @empty
            <x-empty-state title="Belum ada pengajuan konsultasi" description="Mahasiswa bimbingan Anda belum mengajukan jadwal konsultasi." />
        @endforelse
    </div>

    @if ($consultations->hasPages())
        <div class="pt-2">{{ $consultations->links() }}</div>
    @endif
@endsection
