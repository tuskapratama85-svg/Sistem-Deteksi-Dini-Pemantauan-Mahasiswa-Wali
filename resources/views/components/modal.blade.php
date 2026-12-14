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
     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
    <div @click.away="open = false"
         class="w-full {{ $maxWidth }} rounded-2xl border border-slate-200 bg-white p-6 shadow-xl">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="text-base font-bold text-slate-900">{{ $title }}</h3>
            <button type="button" @click="open = false" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
        </div>
        <div class="mt-4">
            {{ $slot }}
        </div>
    </div>
</div>
