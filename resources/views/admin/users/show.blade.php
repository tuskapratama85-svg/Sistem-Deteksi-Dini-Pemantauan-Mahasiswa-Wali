@extends('layouts.app')

@section('title', 'Detail Pengguna')

@section('header')
    <div>
        <h1 class="text-xl font-bold text-slate-900">{{ $user->name }}</h1>
        <p class="text-sm text-slate-500">{{ $user->roleLabel() }} &bull; {{ $user->nim_nidn }}</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('admin.users.edit', $user) }}" class="rounded-lg bg-indigo-700 px-4 py-2 text-xs font-semibold text-white">Ubah</a>
        <a href="{{ route('admin.users.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700">Kembali</a>
    </div>
@endsection

@section('content')
<div class="grid gap-6 md:grid-cols-2">
    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm space-y-3 text-sm">
        <h2 class="font-bold text-slate-900 border-b border-slate-100 pb-2">Informasi Akun</h2>
        <p><span class="text-slate-500">NIM / NIDN:</span> <strong class="font-mono">{{ $user->nim_nidn }}</strong></p>
        <p><span class="text-slate-500">Email:</span> {{ $user->email }}</p>
        <p><span class="text-slate-500">Telepon:</span> {{ $user->phone ?? '-' }}</p>
        <p><span class="text-slate-500">Status:</span> {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</p>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm space-y-3 text-sm">
        <h2 class="font-bold text-slate-900 border-b border-slate-100 pb-2">Keterkaitan Akademik</h2>
        @if ($user->role === 'mahasiswa')
            <p><span class="text-slate-500">Dosen Wali:</span> {{ $user->advisorship?->advisor?->name ?? 'Belum diplotting' }}</p>
            <p><span class="text-slate-500">Mata Kuliah Diambil:</span> {{ $user->enrolledCourses->count() }} MK</p>
        @elseif ($user->role === 'dosen_pengampu')
            <p><span class="text-slate-500">Mata Kuliah Diampu:</span> {{ $user->taughtCourses->count() }} MK</p>
            <ul class="list-disc pl-5 text-xs text-slate-600">
                @foreach ($user->taughtCourses as $c)
                    <li>{{ $c->code }} - {{ $c->name }}</li>
                @endforeach
            </ul>
        @else
            <p class="text-slate-500">Akun memiliki akses {{ $user->roleLabel() }}.</p>
        @endif
    </div>
</div>
@endsection
