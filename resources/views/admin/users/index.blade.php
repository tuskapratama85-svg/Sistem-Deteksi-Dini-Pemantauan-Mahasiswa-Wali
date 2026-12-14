@extends('layouts.app')

@section('title', 'Kelola Data Pengguna')

@section('header')
    <div>
        <h1 class="text-xl font-bold text-slate-900">Data Pengguna</h1>
        <p class="text-sm text-slate-500">Kelola akun Admin Prodi, Dosen Wali, Dosen Pengampu, dan Mahasiswa.</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="inline-flex items-center rounded-lg bg-indigo-700 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-800 transition">
        + Tambah Pengguna
    </a>
@endsection

@section('content')
    <form method="GET" action="{{ route('admin.users.index') }}" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, email, atau NIM/NIDN..."
               class="flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-600 focus:outline-none">
        <select name="role" class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-indigo-600 focus:outline-none">
            <option value="">Semua Peran</option>
            <option value="admin_prodi" @selected($role === 'admin_prodi')>Admin Prodi</option>
            <option value="dosen_wali" @selected($role === 'dosen_wali')>Dosen Wali</option>
            <option value="dosen_pengampu" @selected($role === 'dosen_pengampu')>Dosen Pengampu</option>
            <option value="mahasiswa" @selected($role === 'mahasiswa')>Mahasiswa</option>
        </select>
        <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-900">Filter</button>
    </form>

    @if ($users->isEmpty())
        <x-empty-state title="Pengguna tidak ditemukan" description="Coba ubah filter pencarian atau tambah pengguna baru." :actionUrl="route('admin.users.create')" actionLabel="+ Tambah Pengguna" />
    @else
        <x-data-table :pagination="$users">
            <x-slot:head>
                <tr>
                    <th class="px-4 py-3">NIM / NIDN</th>
                    <th class="px-4 py-3">Nama &amp; Email</th>
                    <th class="px-4 py-3">Peran</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </x-slot:head>
            @foreach ($users as $u)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-mono text-xs text-slate-700">{{ $u->nim_nidn }}</td>
                    <td class="px-4 py-3">
                        <p class="font-semibold text-slate-900">{{ $u->name }}</p>
                        <p class="text-xs text-slate-500">{{ $u->email }}</p>
                    </td>
                    <td class="px-4 py-3 text-xs font-semibold text-indigo-700">{{ $u->roleLabel() }}</td>
                    <td class="px-4 py-3">
                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $u->is_active ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20' : 'bg-rose-50 text-rose-700 ring-1 ring-rose-600/20' }}">
                            {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                        <a href="{{ route('admin.users.show', $u) }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">Detail</a>
                        <a href="{{ route('admin.users.edit', $u) }}" class="text-xs font-semibold text-indigo-700 hover:underline">Ubah</a>
                        @if ($u->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="inline" onsubmit="return confirm('Hapus pengguna {{ $u->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </x-data-table>
    @endif
@endsection
