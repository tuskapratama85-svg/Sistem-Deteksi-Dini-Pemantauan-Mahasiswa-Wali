<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dasbor') — AEWS Ilkom UPI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Spectral:wght@400;500;600;700&family=Spline+Sans+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-paper-100 text-ink-800 antialiased" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex">
        {{-- Mobile Sidebar Backdrop --}}
        <div x-show="sidebarOpen"
             x-cloak
             @click="sidebarOpen = false"
             class="fixed inset-0 z-40 bg-ink-900/50 lg:hidden"
             x-transition:enter="transition-opacity ease-linear duration-150"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
        </div>

        {{-- Sidebar --}}
        @include('partials.sidebar')

        {{-- Main Content Shell --}}
        <div class="flex flex-1 flex-col min-w-0 lg:pl-64">
            @include('partials.topbar')

            <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                <div class="mx-auto max-w-7xl space-y-6">
                    {{-- Page Header --}}
                    @hasSection('header')
                        <div class="flex flex-col gap-3 border-b border-slate-200 pb-4 sm:flex-row sm:items-end sm:justify-between">
                            @yield('header')
                        </div>
                    @endif

                    {{-- Flash Alerts --}}
                    <div class="space-y-2">
                        <x-alert />
                    </div>

                    {{-- Main Body --}}
                    @yield('content')
                </div>
            </main>

            <footer class="border-t border-slate-200 bg-paper-50 px-6 py-3 text-[11px] text-ink-500 flex flex-col gap-1 sm:flex-row sm:justify-between">
                <span>AEWS — Prodi Pendidikan Ilmu Komputer, FPMIPA UPI</span>
                <span class="tabular">Semester Aktif: <strong class="font-semibold text-ink-700">{{ $sharedActiveSemester?->name ?? 'Belum Diatur' }}</strong></span>
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
