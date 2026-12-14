@extends('layouts.app')

@section('title', 'Ubah Data Pengguna')

@section('header')
    <div>
        <h1 class="text-xl font-bold text-slate-900">Ubah Pengguna: {{ $user->name }}</h1>
        <p class="text-sm text-slate-500">Kosongkan kata sandi jika tidak ingin mengubahnya.</p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">&larr; Kembali</a>
@endsection

@section('content')
<div class="max-w-2xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <div class="grid gap-4 sm:grid-cols-2">
            <x-form-input name="nim_nidn" label="NIM / NIDN / NIP" :value="$user->nim_nidn" required />
            <div>
                <label for="role" class="block text-xs font-semibold text-slate-700 mb-1.5">Peran <span class="text-rose-500">*</span></label>
                <select id="role" name="role" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="mahasiswa" @selected(old('role', $user->role) === 'mahasiswa')>Mahasiswa</option>
                    <option value="dosen_wali" @selected(old('role', $user->role) === 'dosen_wali')>Dosen Wali</option>
                    <option value="dosen_pengampu" @selected(old('role', $user->role) === 'dosen_pengampu')>Dosen Pengampu</option>
                    <option value="admin_prodi" @selected(old('role', $user->role) === 'admin_prodi')>Admin Prodi</option>
                </select>
            </div>
        </div>

        <x-form-input name="name" label="Nama Lengkap" :value="$user->name" required />

        <div class="grid gap-4 sm:grid-cols-2">
            <x-form-input name="email" type="email" label="Email" :value="$user->email" required />
            <x-form-input name="phone" label="No. HP / WhatsApp" :value="$user->phone" />
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <x-form-input name="password" type="password" label="Kata Sandi Baru (Opsional)" hint="Minimal 8 karakter jika diisi" />
            <x-form-input name="password_confirmation" type="password" label="Konfirmasi Kata Sandi Baru" />
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1.5">Status Akun</label>
            <select name="is_active" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="1" @selected(old('is_active', $user->is_active ? '1' : '0') == '1')>Aktif</option>
                <option value="0" @selected(old('is_active', $user->is_active ? '1' : '0') == '0')>Nonaktif</option>
            </select>
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('admin.users.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-700">Batal</a>
            <button type="submit" class="rounded-lg bg-indigo-700 px-5 py-2 text-xs font-semibold text-white hover:bg-indigo-800">Perbarui Pengguna</button>
        </div>
    </form>
</div>
@endsection
