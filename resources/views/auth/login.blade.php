@extends('layouts.guest')

@section('title', 'Masuk Sistem — AEWS Ilkom UPI')

@section('content')
<div class="mx-auto max-w-5xl px-4 py-12 sm:px-6 lg:px-8" x-data="{
    fillCredentials(login) {
        document.getElementById('login').value = login;
        document.getElementById('password').value = 'password123';
    }
}">
    <div class="grid items-start gap-8 lg:grid-cols-12">
        {{-- Form Login --}}
        <div class="card card-body lg:col-span-6">
            <div class="mb-6 border-b border-slate-200 pb-5">
                <h1 class="font-display text-2xl font-semibold text-ink-900">Masuk ke AEWS</h1>
                <p class="mt-1 text-sm text-ink-600">Gunakan Email institusi atau NIM / NIDN Anda.</p>
            </div>

            <x-alert />

            <form method="POST" action="{{ route('login.attempt') }}" class="mt-4 space-y-5">
                @csrf

                <x-form-input
                    name="login"
                    label="Email atau NIM / NIDN"
                    placeholder="contoh: dosenwali1@upi.edu atau 2511362"
                    required
                    autofocus
                />

                <x-form-input
                    name="password"
                    type="password"
                    label="Kata Sandi"
                    placeholder="Masukkan kata sandi"
                    required
                />

                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center gap-2 text-xs text-ink-600">
                        <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-navy-700 focus:ring-navy-600">
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button type="submit" class="btn btn-primary w-full py-2.5 text-sm">
                    Masuk Sekarang
                </button>
            </form>
        </div>

        {{-- Panduan Akun Demo --}}
        <div class="card card-body lg:col-span-6">
            <div class="border-b border-slate-200 pb-4">
                <h2 class="font-display text-base font-semibold text-ink-900">Akun Demo Pengujian (4 Peran)</h2>
                <p class="mt-1 text-xs text-ink-600">Klik salah satu akun untuk mengisi form otomatis (kata sandi default: <code class="rounded bg-paper-100 px-1.5 py-0.5 font-mono text-[11px] text-navy-700">password123</code>).</p>
            </div>

            <div class="mt-4 space-y-2.5 text-xs">
                <button type="button" @click="fillCredentials('admin@upi.edu')"
                        class="flex w-full items-center justify-between gap-3 rounded-md border border-slate-300 bg-paper-50 p-3.5 text-left transition-colors hover:border-navy-400 hover:bg-paper-100">
                    <div>
                        <p class="font-semibold text-ink-900">Admin Prodi Ilkom UPI</p>
                        <p class="tabular text-ink-500">admin@upi.edu &bull; NIP 198501012015041001</p>
                    </div>
                    <span class="tag border-slate-300 bg-paper-100 text-ink-600">admin_prodi</span>
                </button>

                <button type="button" @click="fillCredentials('dosenwali1@upi.edu')"
                        class="flex w-full items-center justify-between gap-3 rounded-md border border-slate-300 bg-paper-50 p-3.5 text-left transition-colors hover:border-navy-400 hover:bg-paper-100">
                    <div>
                        <p class="font-semibold text-ink-900">Dr. Jajang Kusnendar, M.T.</p>
                        <p class="tabular text-ink-500">dosenwali1@upi.edu &bull; NIDN 0012047801</p>
                    </div>
                    <span class="tag border-navy-600/40 bg-navy-50 text-navy-700">dosen_wali</span>
                </button>

                <button type="button" @click="fillCredentials('pengampu1@upi.edu')"
                        class="flex w-full items-center justify-between gap-3 rounded-md border border-slate-300 bg-paper-50 p-3.5 text-left transition-colors hover:border-navy-400 hover:bg-paper-100">
                    <div>
                        <p class="font-semibold text-ink-900">Budi Laksono, M.Kom.</p>
                        <p class="tabular text-ink-500">pengampu1@upi.edu &bull; NIDN 0015058803</p>
                    </div>
                    <span class="tag border-navy-600/40 bg-navy-50 text-navy-700">dosen_pengampu</span>
                </button>

                <div class="grid grid-cols-2 gap-2.5">
                    <button type="button" @click="fillCredentials('2511362')"
                            class="rounded-md border border-slate-300 bg-paper-50 p-3 text-left transition-colors hover:border-moss-400">
                        <p class="font-semibold text-ink-900">Tuska Pratama</p>
                        <p class="tabular text-ink-500">NIM 2511362</p>
                        <span class="mt-1 inline-block rounded-[3px] border border-moss-600/40 bg-moss-50 px-1.5 py-0.5 text-[10px] font-semibold uppercase tracking-[0.08em] text-moss-700">Aman</span>
                    </button>

                    <button type="button" @click="fillCredentials('2511302')"
                            class="rounded-md border border-slate-300 bg-paper-50 p-3 text-left transition-colors hover:border-seal-400">
                        <p class="font-semibold text-ink-900">Dimas Saputra</p>
                        <p class="tabular text-ink-500">NIM 2511302</p>
                        <span class="mt-1 inline-block rounded-[3px] border border-seal-600/40 bg-seal-50 px-1.5 py-0.5 text-[10px] font-semibold uppercase tracking-[0.08em] text-seal-700">Kritis</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
