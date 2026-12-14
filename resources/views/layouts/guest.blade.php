<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AEWS — Sistem Deteksi Dini & Pemantauan Mahasiswa Wali | Ilkom UPI')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Spectral:wght@400;500;600;700&family=Spline+Sans+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full flex-col bg-paper-100 text-ink-800 antialiased">
    {{-- Navbar Publik --}}
    <header class="sticky top-0 z-30 border-b border-slate-200 bg-paper-50">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3.5 sm:px-6 lg:px-8">
            <a href="{{ route('guest.home') }}" class="flex items-center gap-3">
                <div class="flex h-10 w-10 -rotate-3 items-center justify-center rounded-[5px] border border-navy-200 bg-paper-50 font-display text-xl font-bold text-navy-800">
                    A
                </div>
                <div>
                    <span class="block font-display text-base font-semibold leading-tight text-ink-900">AEWS Ilkom UPI</span>
                    <span class="block text-[10px] font-medium uppercase tracking-[0.16em] text-ink-500">Academic Early Warning System</span>
                </div>
            </a>

            <nav class="hidden items-center gap-7 text-sm font-medium text-ink-600 md:flex">
                <a href="{{ route('guest.home') }}#tentang" class="transition-colors hover:text-navy-700">Tentang Sistem</a>
                <a href="{{ route('guest.home') }}#statistik" class="transition-colors hover:text-navy-700">Statistik Prodi</a>
                <a href="{{ route('guest.home') }}#ambang-batas" class="transition-colors hover:text-navy-700">Ambang Batas</a>
            </nav>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="btn btn-primary">
                        <span>Buka Dasbor Saya</span>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                        </svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">
                        <span>Masuk Sistem</span>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                        </svg>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="border-t border-slate-200 bg-paper-50">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 py-6 text-[11px] text-ink-500 sm:flex-row sm:px-6 lg:px-8">
            <p>
                &copy; {{ date('Y') }} <strong class="font-semibold text-ink-700">Program Studi Pendidikan Ilmu Komputer — FPMIPA UPI</strong>.
                Academic Early Warning System (AEWS).
            </p>
            <p>Tugas Besar Pemrograman Internet — Tuska Pratama (2511362)</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
