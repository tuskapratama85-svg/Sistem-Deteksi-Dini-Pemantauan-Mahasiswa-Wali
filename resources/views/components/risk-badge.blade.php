@props(['level' => 'aman'])

@php
    [$variant, $label] = match ($level) {
        'kritis' => ['risk-tag--kritis', 'Kritis'],
        'perlu_perhatian' => ['risk-tag--perlu_perhatian', 'Perlu Perhatian'],
        default => ['risk-tag--aman', 'Aman'],
    };
@endphp

<span {{ $attributes->merge(['class' => "risk-tag {$variant}"]) }}>
    <span class="inline-block h-1.5 w-1.5 rounded-full bg-current"></span>
    {{ $label }}
</span>
