@props([
    'name',
    'title' => 'Konfirmasi',
    'maxWidth' => 'max-w-md',
])

<div x-data="{ open: false }"
     @open-modal.window="if ($event.detail === '{{ $name }}') open = true"
     @close-modal.window="if ($event.detail === '{{ $name }}') open = false"
     @keydown.escape.window="open = false"
     x-show="open"
     x-cloak
     x-transition.opacity
     class="fixed inset-0 z-50 flex items-center justify-center bg-ink-900/45 p-4">
    <div @click.away="open = false"
         x-transition
         class="w-full {{ $maxWidth }} rounded-ledger border border-slate-300 bg-paper-50 shadow-lift">
        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
            <h3 class="font-display text-base font-semibold text-ink-900">{{ $title }}</h3>
            <button type="button" @click="open = false" class="text-xl leading-none text-ink-400 hover:text-ink-700" aria-label="Tutup">&times;</button>
        </div>
        <div class="px-6 py-5">
            {{ $slot }}
        </div>
    </div>
</div>
