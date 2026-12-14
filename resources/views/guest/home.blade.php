@extends('layouts.guest')

@section('title', 'AEWS — Sistem Deteksi Dini & Pemantauan Mahasiswa Wali | Ilkom UPI')

@section('content')
    {{-- Hero: an official recording sheet, not a gradient banner --}}
    <section class="relative overflow-hidden border-b border-slate-200">
        <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 sm:py-16 lg:px-8 lg:py-20">
            <div class="grid gap-10 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-7">
                    <div class="mb-5 flex items-center gap-3 text-[11px] font-semibold uppercase tracking-[0.18em] text-ink-500">
                        <span class="h-px w-8 bg-slate-300"></span>
                        Prodi Pendidikan Ilmu Komputer — FPMIPA UPI
                    </div>

                    <h1 class="max-w-2xl text-balance font-display text-4xl font-semibold leading-[1.08] tracking-tight text-ink-900 sm:text-5xl">
                        Setiap mahasiswa punya catatan. AEWS membacanya sebelum semester berakhir.
                    </h1>

                    <p class="mt-5 max-w-xl text-pretty text-base leading-relaxed text-ink-600">
                        <strong class="font-semibold text-ink-800">Academic Early Warning System (AEWS)</strong> menggabungkan presensi dan nilai berkala lintas mata kuliah menjadi satu skor risiko yang dicap otomatis, lalu meneruskannya ke Dosen Wali dan Mahasiswa yang tepat — sebelum terlambat.
                    </p>

                    <div class="mt-7 flex flex-wrap items-center gap-3">
                        @auth
                            <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="btn btn-primary">
                                Buka Dasbor Saya ({{ auth()->user()->roleLabel() }})
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary">Masuk dengan Akun UPI</a>
                        @endauth
                        <a href="#statistik" class="btn btn-outline">Lihat Statistik Prodi</a>
                    </div>

                    <dl class="mt-9 flex flex-wrap gap-x-8 gap-y-3 border-t border-slate-200 pt-5 text-sm">
                        <div class="flex items-baseline gap-2">
                            <dt class="text-[11px] uppercase tracking-[0.14em] text-ink-500">Mahasiswa</dt>
                            <dd class="tabular font-semibold text-ink-900">{{ $stats['total_students'] }}</dd>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <dt class="text-[11px] uppercase tracking-[0.14em] text-ink-500">Mata Kuliah</dt>
                            <dd class="tabular font-semibold text-ink-900">{{ $stats['total_courses'] }}</dd>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <dt class="text-[11px] uppercase tracking-[0.14em] text-ink-500">Dosen Wali</dt>
                            <dd class="tabular font-semibold text-ink-900">{{ $stats['total_advisors'] }}</dd>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <dt class="text-[11px] uppercase tracking-[0.14em] text-ink-500">Logbook</dt>
                            <dd class="tabular font-semibold text-ink-900">{{ $stats['total_guidance_logs'] }}</dd>
                        </div>
                    </dl>
                </div>

                {{-- Specimen record card: the mechanism, shown working --}}
                <div class="lg:col-span-5">
                    <div class="card overflow-hidden">
                        <div class="flex items-center justify-between border-b border-slate-200 bg-paper-100 px-5 py-3">
                            <span class="section-label">Kartu Rekaman &mdash; Contoh</span>
                            <span class="tabular text-[11px] font-medium text-ink-500">NIM 2511302</span>
                        </div>
                        <div class="px-5 py-5">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="font-display text-lg font-semibold text-ink-900">Dimas Saputra</p>
                                    <p class="mt-0.5 text-xs text-ink-500">{{ $activeSemester?->name ?? 'Semester aktif' }} &bull; 4 mata kuliah</p>
                                </div>
                                <div class="stamp stamp--kritis stamp-press stamp-lg">Kritis</div>
                            </div>

                            <div class="mt-5 space-y-3.5">
                                <div>
                                    <div class="mb-1 flex items-center justify-between text-[11px]">
                                        <span class="font-semibold uppercase tracking-[0.1em] text-ink-600">Kehadiran</span>
                                        <span class="tabular font-bold text-seal-700">50,0%</span>
                                    </div>
                                    <div class="distinction"><span class="distinction-fill bg-seal-600" style="width: 50%"></span></div>
                                </div>
                                <div>
                                    <div class="mb-1 flex items-center justify-between text-[11px]">
                                        <span class="font-semibold uppercase tracking-[0.1em] text-ink-600">Rata-rata Nilai</span>
                                        <span class="tabular font-bold text-seal-700">46,0</span>
                                    </div>
                                    <div class="distinction"><span class="distinction-fill bg-seal-600" style="width: 46%"></span></div>
                                </div>
                            </div>

                            <div class="mt-5 border-l-2 border-seal-600/40 bg-seal-50/60 px-3 py-2.5">
                                <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-seal-700">Rekomendasi Gemini AI</p>
                                <p class="mt-1 text-xs leading-relaxed text-ink-700">Jadwalkan konsultasi minggu ini; tinjau ulang presensi dua pertemuan terakhir dan susun rencana perbaikan nilai.</p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between border-t border-slate-200 px-5 py-2.5 text-[10px] font-medium uppercase tracking-[0.14em] text-ink-500">
                            <span>Cap otomatis</span>
                            <span class="tabular">Diperbarui hari ini</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Workflow as a documented procedure, not a card grid --}}
    <section id="tentang" class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="mb-8 max-w-2xl">
            <h2 class="font-display text-2xl font-semibold tracking-tight text-ink-900">Alur kerja deteksi dini</h2>
            <p class="mt-2 text-sm leading-relaxed text-ink-600">Satu rantai dari pencatatan kelas sampai tindak lanjut bimbingan, dibagi jelas menurut peran.</p>
        </div>

        <div class="card overflow-hidden">
            <div class="grid divide-y divide-slate-200 md:grid-cols-4 md:divide-x md:divide-y-0">
                @php
                    $steps = [
                        ['role' => 'Dosen Pengampu', 'title' => 'Catat presensi &amp; nilai', 'body' => 'Kehadiran pertemuan 1–16 serta kuis, praktikum, tugas, dan UTS — manual atau impor CSV/Excel.'],
                        ['role' => 'Sistem', 'title' => 'Hitung skor risiko', 'body' => 'Kehadiran dan nilai dibobot terhadap ambang batas prodi untuk menentukan skor 0–100.'],
                        ['role' => 'Sistem', 'title' => 'Cap status &amp; peringatan', 'body' => 'Status Aman / Perlu Perhatian / Kritis dicap otomatis dan peringatan dini dikirim ke pihak terkait.'],
                        ['role' => 'Dosen Wali', 'title' => 'Tindak lanjut', 'body' => 'Strategi Gemini AI, persetujuan konsultasi, dan logbook bimbingan siap dicetak untuk BKD.'],
                    ];
                @endphp
                @foreach ($steps as $i => $step)
                    <div class="p-5">
                        <div class="flex items-center justify-between">
                            <span class="tabular font-display text-sm font-semibold text-ink-400">LANGKAH {{ $i + 1 }}</span>
                            <span class="tag border-slate-300 bg-paper-100 text-ink-600">{{ $step['role'] }}</span>
                        </div>
                        <h3 class="mt-3 font-display text-base font-semibold text-ink-900">{!! $step['title'] !!}</h3>
                        <p class="mt-1.5 text-xs leading-relaxed text-ink-600">{{ $step['body'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Aggregate statistics + thresholds --}}
    <section id="statistik" class="border-t border-slate-200 bg-paper-50 py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-8 lg:grid-cols-12 lg:items-start">
                <div class="lg:col-span-5">
                    <div class="card card-body">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h3 class="panel-title">Register status akademik</h3>
                                <p class="mt-0.5 text-xs text-ink-500">Agregat anonim prodi pada {{ $activeSemester?->name ?? 'semester aktif' }}.</p>
                            </div>
                            <span class="tag border-slate-300 bg-paper-100 text-ink-600">Anonim</span>
                        </div>

                        <div class="mt-5 flex items-center gap-6">
                            <div class="relative h-36 w-36 shrink-0">
                                <canvas id="guestRiskChart"></canvas>
                            </div>
                            <div class="flex-1 space-y-2.5">
                                @php
                                    $rows = [
                                        ['aman', 'Aman', $riskCounts['aman'], 'stamp--aman'],
                                        ['perlu_perhatian', 'Perlu Perhatian', $riskCounts['perlu_perhatian'], 'stamp--perlu_perhatian'],
                                        ['kritis', 'Kritis', $riskCounts['kritis'], 'stamp--kritis'],
                                    ];
                                @endphp
                                @foreach ($rows as [$key, $label, $count, $stamp])
                                    <div class="flex items-center justify-between gap-3 border-b border-slate-200 pb-2 last:border-0 last:pb-0">
                                        <span class="stamp {{ $stamp }}">{{ $label }}</span>
                                        <span class="tabular font-display text-xl font-semibold text-ink-900">{{ $count }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div id="ambang-batas" class="lg:col-span-7">
                    <div class="mb-5">
                        <h2 class="font-display text-2xl font-semibold tracking-tight text-ink-900">Ambang batas risiko prodi</h2>
                        <p class="mt-1 text-sm text-ink-600">Klasifikasi otomatis mengacu pada aturan ambang batas semester {{ $activeSemester?->name ?? 'berjalan' }}.</p>
                    </div>

                    <div class="card divide-y divide-slate-200 overflow-hidden">
                        <div class="flex items-start gap-4 p-4">
                            <div class="stamp stamp--aman stamp-lg shrink-0">Aman</div>
                            <p class="text-sm leading-relaxed text-ink-700">
                                Kehadiran &ge; <strong class="tabular">{{ number_format((float) ($threshold->min_attendance_safe ?? 80), 0) }}%</strong> dan rata-rata nilai &ge; <strong class="tabular">{{ number_format((float) ($threshold->min_score_safe ?? 70), 0) }}</strong>. Performa akademik stabil.
                            </p>
                        </div>
                        <div class="flex items-start gap-4 p-4">
                            <div class="stamp stamp--perlu_perhatian stamp-lg shrink-0">Perlu Perhatian</div>
                            <p class="text-sm leading-relaxed text-ink-700">
                                Kehadiran <strong class="tabular">{{ number_format((float) ($threshold->min_attendance_warning ?? 65), 0) }}–{{ number_format((float) ($threshold->min_attendance_safe ?? 80) - 0.1, 1) }}%</strong> atau nilai <strong class="tabular">{{ number_format((float) ($threshold->min_score_warning ?? 55), 0) }}–{{ number_format((float) ($threshold->min_score_safe ?? 70) - 0.1, 1) }}</strong>. Disarankan konsultasi preventif.
                            </p>
                        </div>
                        <div class="flex items-start gap-4 p-4">
                            <div class="stamp stamp--kritis stamp-lg shrink-0">Kritis</div>
                            <p class="text-sm leading-relaxed text-ink-700">
                                Kehadiran &lt; <strong class="tabular">{{ number_format((float) ($threshold->min_attendance_warning ?? 65), 0) }}%</strong> atau nilai &lt; <strong class="tabular">{{ number_format((float) ($threshold->min_score_warning ?? 55), 0) }}</strong>. Memerlukan intervensi bimbingan segera bersama Dosen Wali.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Closing --}}
    <section class="border-t border-slate-200 bg-navy-900 text-paper-100">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-5 px-4 py-10 sm:px-6 md:flex-row md:items-center lg:px-8">
            <div>
                <h2 class="font-display text-2xl font-semibold tracking-tight text-paper-50">Mulai dari catatan yang benar.</h2>
                <p class="mt-1 text-sm text-navy-200">Masuk dengan akun institusi untuk melihat rekaman perwalian Anda.</p>
            </div>
            <a href="{{ route('login') }}" class="btn bg-paper-50 text-navy-900 hover:bg-paper-100">Masuk Sistem</a>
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
                    data: [{{ $riskCounts['aman'] }}, {{ $riskCounts['perlu_perhatian'] }}, {{ $riskCounts['kritis'] }}],
                    backgroundColor: ['#276b4c', '#b4842a', '#a9342b'],
                    borderWidth: 3,
                    borderColor: '#fcf9f2',
                    hoverOffset: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#131c2f',
                        titleFont: { family: '"Public Sans", sans-serif', weight: '600' },
                        bodyFont: { family: '"Public Sans", sans-serif' },
                        padding: 10,
                        cornerRadius: 4
                    }
                }
            }
        });
    });
</script>
@endpush
