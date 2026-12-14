@php
    $notices = [
        'success' => ['border-moss-600/40 bg-moss-50 text-moss-800', 'text-moss-600', 'M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
        'warning' => ['border-ochre-600/40 bg-ochre-50 text-ochre-800', 'text-ochre-600', 'M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z'],
        'error' => ['border-seal-600/40 bg-seal-50 text-seal-800', 'text-seal-600', 'M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z'],
    ];
@endphp

@foreach ($notices as $key => [$box, $ink, $path])
    @if (session($key))
        <div x-data="{ show: true }" x-show="show" x-transition.opacity
             class="flex items-start justify-between gap-3 rounded-ledger border px-4 py-3 text-sm shadow-paper {{ $box }}">
            <div class="flex items-start gap-2.5">
                <svg class="mt-0.5 h-5 w-5 shrink-0 {{ $ink }}" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}" />
                </svg>
                <p class="font-medium">{{ session($key) }}</p>
            </div>
            <button type="button" @click="show = false" class="text-lg leading-none opacity-70 hover:opacity-100" aria-label="Tutup">&times;</button>
        </div>
    @endif
@endforeach

@if ($errors->any())
    <div class="rounded-ledger border border-seal-600/40 bg-seal-50 px-4 py-3 text-sm text-seal-800 shadow-paper">
        <p class="font-semibold">Terdapat kesalahan pada input:</p>
        <ul class="mt-1 list-disc space-y-0.5 pl-5 text-xs">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
