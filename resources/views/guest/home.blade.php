@extends('layouts.guest')

@section('title', 'AEWS — Sistem Deteksi Dini & Pemantauan Mahasiswa Wali | Ilkom UPI')

@section('content')
    {{-- Hero Section --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-slate-900 via-blue-950 to-indigo-900 text-white">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-7 space-y-6">
                    <span class="inline-flex items-center gap-2 rounded-full bg-indigo-500/20 px-3.5 py-1 text-xs font-semibold text-indigo-200 ring-1 ring-indigo-400/30">
                        Program Studi Pendidikan Ilmu Komputer — FPMIPA UPI
                    </span>
                    <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl leading-tight">
                        Deteksi Dini Risiko Akademik Mahasiswa Berbasis Data &amp; AI
                    </h1>
                    <p class="max-w-2xl text-base text-slate-300 leading-relaxed">
                        <strong>Academic Early Warning System (AEWS)</strong> mengintegrasikan data presensi perkuliahan dan nilai berkala lintas mata kuliah untuk membantu Dosen Wali melakukan intervensi bimbingan secara proaktif sebelum semester berakhir.
                    </p>
                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        @auth
                            <a href="{{ route(auth()->user()->dashboardRoute()) }}"
                               class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-indigo-900 shadow-md hover:bg-indigo-50 transition">
                                Buka Dasbor Saya ({{ auth()->user()->roleLabel() }})
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                               class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-bold text-indigo-900 shadow-md hover:bg-indigo-50 transition">
                                Masuk dengan Akun UPI
                            </a>
                        @endauth
                        <a href="#statistik"
                           class="inline-flex items-center gap-2 rounded-xl border border-white/25 px-5 py-3 text-sm font-semibold text-white hover:bg-white/10 transition">
                            Lihat Statistik Prodi
                        </a>
                    </div>
                </div>

                {{-- Aggregate KPI Preview --}}
                <div class="lg:col-span-5">
                    <div class="rounded-2xl border border-white/15 bg-white/10 p-6 backdrop-blur-md space-y-4">
                        <div class="flex items-center justify-between border-b border-white/15 pb-3">
                            <div>
                                <p class="text-xs font-medium text-indigo-200">Ringkasan Agregat Anonim</p>
                                <p class="text-sm font-bold text-white">{{ $activeSemester?->name ?? 'Semester Aktif' }}</p>
                            </div>
                            <span class="rounded-full bg-emerald-400/20 px-2.5 py-1 text-[11px] font-semibold text-emerald-200">Live Data</span>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="rounded-xl bg-white/10 p-3.5">
                                <p class="text-xs text-slate-300">Mahasiswa Dipantau</p>
                                <p class="mt-1 text-2xl font-bold">{{ $stats['total_students'] }}</p>
                            </div>
                            <div class="rounded-xl bg-white/10 p-3.5">
                                <p class="text-xs text-slate-300">Mata Kuliah Aktif</p>
                                <p class="mt-1 text-2xl font-bold">{{ $stats['total_courses'] }}</p>
                            </div>
                            <div class="rounded-xl bg-white/10 p-3.5">
                                <p class="text-xs text-slate-300">Dosen Wali Aktif</p>
                                <p class="mt-1 text-2xl font-bold">{{ $stats['total_advisors'] }}</p>
                            </div>
                            <div class="rounded-xl bg-white/10 p-3.5">
                                <p class="text-xs text-slate-300">Catatan Bimbingan</p>
                                <p class="mt-1 text-2xl font-bold">{{ $stats['total_guidance_logs'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Alur & Tentang Sistem --}}
    <section id="tentang" class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">Alur Kerja Deteksi Dini Terpadu</h2>
            <p class="mt-2 text-sm text-slate-600">Menghubungkan Dosen Pengampu, Dosen Wali, Mahasiswa, dan Admin Prodi dalam satu ekosistem pemantauan akademik.</p>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-50 text-indigo-700 font-bold">1</div>
                <h3 class="mt-4 text-base font-bold text-slate-900">Rekap Presensi &amp; Nilai Berkala</h3>
                <p class="mt-2 text-sm text-slate-600">Dosen Pengampu mencatat kehadiran pertemuan 1–16 serta nilai Kuis, Praktikum, Tugas, dan UTS secara manual atau impor massal CSV/Excel.</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-amber-50 text-amber-700 font-bold">2</div>
                <h3 class="mt-4 text-base font-bold text-slate-900">Klasifikasi Risiko &amp; Early Warning</h3>
                <p class="mt-2 text-sm text-slate-600">Sistem menghitung skor risiko otomatis berdasarkan ambang batas prodi serta mengirimkan peringatan dini ke Dosen Wali dan Mahasiswa.</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700 font-bold">3</div>
                <h3 class="mt-4 text-base font-bold text-slate-900">Strategi Gemini AI &amp; Logbook BKD</h3>
                <p class="mt-2 text-sm text-slate-600">Dosen Wali meninjau rekomendasi strategi bimbingan dari Gemini AI, menyetujui jadwal konsultasi, dan mencetak logbook bimbingan PDF.</p>
            </div>
        </div>
    </section>

    {{-- Statistik Agregat Anonim & Ambang Batas --}}
    <section id="statistik" class="border-t border-slate-200 bg-white py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-8 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-5">
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-6">
                        <h3 class="text-base font-bold text-slate-900">Distribusi Status Akademik Prodi (Anonim)</h3>
                        <p class="mt-1 text-xs text-slate-500">Data agregat tanpa menampilkan identitas mahasiswa.</p>
                        <div class="mt-5 h-64 flex items-center justify-center">
                            <canvas id="guestRiskChart"></canvas>
                        </div>
                        <div class="mt-4 grid grid-cols-3 gap-2 text-center text-xs">
                            <div class="rounded-lg bg-emerald-50 p-2.5 text-emerald-700 ring-1 ring-emerald-600/20">
                                <p class="font-bold text-base">{{ $riskCounts['aman'] }}</p>
                                <p>Aman</p>
                            </div>
                            <div class="rounded-lg bg-amber-50 p-2.5 text-amber-700 ring-1 ring-amber-600/20">
                                <p class="font-bold text-base">{{ $riskCounts['perlu_perhatian'] }}</p>
                                <p>Perlu Perhatian</p>
                            </div>
                            <div class="rounded-lg bg-rose-50 p-2.5 text-rose-700 ring-1 ring-rose-600/20">
                                <p class="font-bold text-base">{{ $riskCounts['kritis'] }}</p>
                                <p>Kritis</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="ambang-batas" class="lg:col-span-7 space-y-5">
                    <div>
                        <h2 class="text-2xl font-bold tracking-tight text-slate-900">Panduan Ambang Batas Risiko Prodi</h2>
                        <p class="mt-1 text-sm text-slate-600">
                            Klasifikasi otomatis mengacu pada aturan ambang batas semester {{ $activeSemester?->name ?? 'berjalan' }}.
                        </p>
                    </div>

                    <div class="space-y-3">
                        <div class="rounded-xl border border-emerald-200 bg-emerald-50/60 p-4 flex items-start gap-3">
                            <x-risk-badge level="aman" />
                            <p class="text-sm text-slate-700">
                                Kehadiran &ge; <strong>{{ number_format((float) ($threshold->min_attendance_safe ?? 80), 0) }}%</strong> dan rata-rata nilai berkala &ge; <strong>{{ number_format((float) ($threshold->min_score_safe ?? 70), 0) }}</strong>. Performa akademik stabil.
                            </p>
                        </div>
                        <div class="rounded-xl border border-amber-200 bg-amber-50/60 p-4 flex items-start gap-3">
                            <x-risk-badge level="perlu_perhatian" />
                            <p class="text-sm text-slate-700">
                                Kehadiran di antara <strong>{{ number_format((float) ($threshold->min_attendance_warning ?? 65), 0) }}% – {{ number_format((float) ($threshold->min_attendance_safe ?? 80) - 0.1, 1) }}%</strong> atau nilai di antara <strong>{{ number_format((float) ($threshold->min_score_warning ?? 55), 0) }} – {{ number_format((float) ($threshold->min_score_safe ?? 70) - 0.1, 1) }}</strong>. Disarankan konsultasi preventif.
                            </p>
                        </div>
                        <div class="rounded-xl border border-rose-200 bg-rose-50/60 p-4 flex items-start gap-3">
                            <x-risk-badge level="kritis" />
                            <p class="text-sm text-slate-700">
                                Kehadiran &lt; <strong>{{ number_format((float) ($threshold->min_attendance_warning ?? 65), 0) }}%</strong> atau nilai &lt; <strong>{{ number_format((float) ($threshold->min_score_warning ?? 55), 0) }}</strong>. Memerlukan intervensi bimbingan segera dengan Dosen Wali.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const ctx = document.getElementById('guestRiskChart');
        if (!ctx || !window.Chart) return;

        new window.Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Aman', 'Perlu Perhatian', 'Kritis'],
                datasets: [{
                    data: [
                        {{ $riskCounts['aman'] }},
                        {{ $riskCounts['perlu_perhatian'] }},
                        {{ $riskCounts['kritis'] }}
                    ],
                    backgroundColor: ['#10b981', '#f59e0b', '#f43f5e'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 12, padding: 14 }
                    }
                },
                cutout: '64%'
            }
        });
    });
</script>
@endpush
