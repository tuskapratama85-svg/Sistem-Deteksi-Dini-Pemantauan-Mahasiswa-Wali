@extends('layouts.guest')

@section('title', 'Masuk Sistem — AEWS Ilkom UPI')

@section('content')
<div class="mx-auto max-w-5xl px-4 py-12 sm:px-6 lg:px-8" x-data="{
    fillCredentials(login) {
        document.getElementById('login').value = login;
        document.getElementById('password').value = 'password123';
    }
}">
    <div class="grid gap-8 lg:grid-cols-12 items-start">
        {{-- Form Login --}}
        <div class="lg:col-span-6 rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-slate-900">Masuk ke AEWS</h1>
                <p class="mt-1 text-sm text-slate-600">Gunakan Email institusi atau NIM / NIDN Anda.</p>
            </div>

            <x-alert />

            <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5 mt-4">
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
                    <label class="inline-flex items-center gap-2 text-xs text-slate-600">
                        <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-indigo-700 focus:ring-indigo-600">
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full rounded-xl bg-indigo-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-800 transition">
                    Masuk Sekarang
                </button>
            </form>
        </div>

        {{-- Panduan Akun Demo --}}
        <div class="lg:col-span-6 rounded-2xl border border-indigo-100 bg-indigo-50/50 p-6 space-y-4">
            <div>
                <h2 class="text-base font-bold text-slate-900">Akun Demo Pengujian (4 Peran)</h2>
                <p class="mt-1 text-xs text-slate-600">Klik salah satu akun di bawah untuk mengisi form login secara otomatis (kata sandi default: <code class="rounded bg-white px-1.5 py-0.5 font-mono text-indigo-700">password123</code>).</p>
            </div>

            <div class="space-y-2.5 text-xs">
                <button type="button" @click="fillCredentials('admin@upi.edu')"
                        class="w-full text-left rounded-xl border border-slate-200 bg-white p-3.5 hover:border-indigo-400 hover:bg-indigo-50/40 transition flex items-center justify-between">
                    <div>
                        <p class="font-bold text-slate-900">Admin Prodi Ilkom UPI</p>
                        <p class="text-slate-500">admin@upi.edu &bull; NIP: 198501012015041001</p>
                    </div>
                    <span class="rounded-full bg-slate-100 px-2.5 py-1 font-semibold text-slate-700">admin_prodi</span>
                </button>

                <button type="button" @click="fillCredentials('dosenwali1@upi.edu')"
                        class="w-full text-left rounded-xl border border-slate-200 bg-white p-3.5 hover:border-indigo-400 hover:bg-indigo-50/40 transition flex items-center justify-between">
                    <div>
                        <p class="font-bold text-slate-900">Dr. Jajang Kusnendar, M.T.</p>
                        <p class="text-slate-500">dosenwali1@upi.edu &bull; NIDN: 0012047801</p>
                    </div>
                    <span class="rounded-full bg-indigo-50 px-2.5 py-1 font-semibold text-indigo-700">dosen_wali</span>
                </button>

                <button type="button" @click="fillCredentials('pengampu1@upi.edu')"
                        class="w-full text-left rounded-xl border border-slate-200 bg-white p-3.5 hover:border-indigo-400 hover:bg-indigo-50/40 transition flex items-center justify-between">
                    <div>
                        <p class="font-bold text-slate-900">Budi Laksono, M.Kom.</p>
                        <p class="text-slate-500">pengampu1@upi.edu &bull; NIDN: 0015058803</p>
                    </div>
                    <span class="rounded-full bg-blue-50 px-2.5 py-1 font-semibold text-blue-700">dosen_pengampu</span>
                </button>

                <div class="grid grid-cols-2 gap-2.5">
                    <button type="button" @click="fillCredentials('2511362')"
                            class="text-left rounded-xl border border-slate-200 bg-white p-3 hover:border-emerald-400 transition">
                        <p class="font-bold text-slate-900">Tuska Pratama</p>
                        <p class="text-slate-500">NIM: 2511362</p>
                        <span class="mt-1 inline-block rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700">Mahasiswa (Aman)</span>
                    </button>

                    <button type="button" @click="fillCredentials('2511302')"
                            class="text-left rounded-xl border border-slate-200 bg-white p-3 hover:border-rose-400 transition">
                        <p class="font-bold text-slate-900">Dimas Saputra</p>
                        <p class="text-slate-500">NIM: 2511302</p>
                        <span class="mt-1 inline-block rounded-full bg-rose-50 px-2 py-0.5 text-[11px] font-semibold text-rose-700">Mahasiswa (Kritis)</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
