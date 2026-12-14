@props(['level' => 'aman'])

@php
    [$classes, $label, $dot] = match ($level) {
        'kritis' => ['bg-rose-50 text-rose-700 ring-1 ring-rose-600/20', 'Kritis', 'bg-rose-500'],
        'perlu_perhatian' => ['bg-amber-50 text-amber-700 ring-1 ring-amber-600/20', 'Perlu Perhatian', 'bg-amber-500'],
        default => ['bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20', 'Aman', 'bg-emerald-500'],
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold {$classes}"]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $dot }}"></span>
    {{ $label }}
</span>
