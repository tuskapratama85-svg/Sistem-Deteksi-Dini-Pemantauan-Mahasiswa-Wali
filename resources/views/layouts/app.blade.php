<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dasbor') — AEWS Ilkom UPI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-slate-50 text-slate-800 antialiased" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex">
        {{-- Mobile Sidebar Backdrop --}}
        <div x-show="sidebarOpen"
             x-cloak
             @click="sidebarOpen = false"
             class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-sm lg:hidden"
             x-transition:enter="transition-opacity ease-linear duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-linear duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
        </div>

        {{-- Sidebar --}}
        @include('partials.sidebar')

        {{-- Main Content Shell --}}
        <div class="flex flex-1 flex-col min-w-0 lg:pl-64">
            @include('partials.topbar')

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                <div class="mx-auto max-w-7xl space-y-6">
                    {{-- Page Header --}}
                    @hasSection('header')
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            @yield('header')
                        </div>
                    @endif

                    {{-- Flash Alerts --}}
                    <x-alert />

                    {{-- Main Body --}}
                    @yield('content')
                </div>
            </main>

            <footer class="border-t border-slate-200 bg-white px-6 py-3 text-xs text-slate-500 flex flex-col sm:flex-row justify-between gap-2">
                <span>AEWS — Prodi Pendidikan Ilmu Komputer, FPMIPA UPI</span>
                <span>Semester Aktif: <strong class="text-slate-700">{{ $sharedActiveSemester?->name ?? 'Belum Diatur' }}</strong></span>
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
