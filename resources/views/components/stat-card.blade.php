@props([
    'title',
    'value',
    'subtitle' => null,
    'color' => 'indigo',
])

@php
    $palette = match ($color) {
        'emerald' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
        'amber' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
        'rose' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
        default => 'bg-indigo-50 text-indigo-700 ring-indigo-600/20',
    };
@endphp

<div {{ $attributes->merge(['class' => 'rounded-xl border border-slate-200 bg-white p-5 shadow-sm']) }}>
    <div class="flex items-start justify-between gap-4">
        <div class="min-w-0">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $title }}</p>
            <p class="mt-2 text-2xl font-bold tracking-tight text-slate-900">{{ $value }}</p>
            @if ($subtitle)
                <p class="mt-1 text-xs text-slate-500">{{ $subtitle }}</p>
            @endif
        </div>
        @if (isset($icon))
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl ring-1 {{ $palette }}">
                {{ $icon }}
            </div>
        @endif
    </div>
</div>
