@props([
    'title',
    'value',
    'subtitle' => null,
    'color' => 'indigo',
])

@php
    [$text, $mark] = match ($color) {
        'emerald' => ['text-moss-600', 'bg-moss-600'],
        'amber' => ['text-ochre-600', 'bg-ochre-600'],
        'rose' => ['text-seal-600', 'bg-seal-600'],
        default => ['text-navy-700', 'bg-navy-700'],
    };
@endphp

<div {{ $attributes->merge(['class' => 'card card-body']) }}>
    <div class="flex items-center justify-between gap-3">
        <p class="metric-label">{{ $title }}</p>
        <span class="h-2 w-2 shrink-0 rounded-[1px] {{ $mark }}" aria-hidden="true"></span>
    </div>
    <p class="metric-figure mt-3 {{ $text }}">{{ $value }}</p>
    @if ($subtitle)
        <p class="mt-1 text-xs text-ink-500">{{ $subtitle }}</p>
    @endif
    <div class="mt-4 h-px w-full bg-slate-200" aria-hidden="true"></div>
</div>
