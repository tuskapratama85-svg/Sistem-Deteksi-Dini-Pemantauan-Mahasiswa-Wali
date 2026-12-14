@extends('layouts.app')

@section('title', 'Profil & Kata Sandi')

@section('header')
    <div>
        <h1 class="text-xl font-bold text-slate-900">Profil &amp; Pengaturan Akun</h1>
        <p class="text-sm text-slate-500">Perbarui informasi kontak atau ubah kata sandi akun Anda.</p>
    </div>
@endsection

@section('content')
<div class="max-w-2xl rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
        @csrf
        @method('PUT')

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">NIM / NIDN / NIP</label>
                <input type="text" value="{{ $user->nim_nidn }}" disabled
                       class="w-full rounded-lg border border-slate-200 bg-slate-100 px-3 py-2 text-sm text-slate-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Peran</label>
                <input type="text" value="{{ $user->roleLabel() }}" disabled
                       class="w-full rounded-lg border border-slate-200 bg-slate-100 px-3 py-2 text-sm text-slate-500">
            </div>
        </div>

        <x-form-input name="name" label="Nama Lengkap" :value="$user->name" required />

        <div class="grid gap-4 sm:grid-cols-2">
            <x-form-input name="email" type="email" label="Email" :value="$user->email" required />
            <x-form-input name="phone" label="Nomor Telepon / WhatsApp" :value="$user->phone" placeholder="0812xxxxxxxx" />
        </div>

        <div class="border-t border-slate-200 pt-5 space-y-4">
            <h2 class="text-sm font-bold text-slate-900">Ubah Kata Sandi (Opsional)</h2>
            <p class="text-xs text-slate-500">Kosongkan bagian ini jika tidak ingin mengganti kata sandi.</p>

            <x-form-input name="current_password" type="password" label="Kata Sandi Saat Ini" />

            <div class="grid gap-4 sm:grid-cols-2">
                <x-form-input name="password" type="password" label="Kata Sandi Baru" hint="Minimal 8 karakter" />
                <x-form-input name="password_confirmation" type="password" label="Konfirmasi Kata Sandi Baru" />
            </div>
        </div>

        <div class="flex justify-end pt-2">
            <button type="submit" class="rounded-lg bg-indigo-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-800 transition">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
