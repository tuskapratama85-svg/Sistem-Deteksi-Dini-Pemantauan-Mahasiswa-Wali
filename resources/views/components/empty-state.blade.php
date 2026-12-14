@props([
    'title' => 'Belum ada data',
    'description' => 'Data yang Anda cari belum tersedia.',
    'actionUrl' => null,
    'actionLabel' => 'Tambah Data',
])

<div class="rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center">
    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m8.25 3v6.75m0 0-3-3m3 3 3-3M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
        </svg>
    </div>
    <h3 class="mt-3 text-sm font-semibold text-slate-900">{{ $title }}</h3>
    <p class="mt-1 text-xs text-slate-500">{{ $description }}</p>
    @if ($actionUrl)
        <div class="mt-4">
            <a href="{{ $actionUrl }}" class="inline-flex items-center rounded-lg bg-indigo-700 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-800 transition">
                {{ $actionLabel }}
            </a>
        </div>
    @endif
</div>
