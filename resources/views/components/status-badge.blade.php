@props(['status' => 'menunggu'])

@php
    [$classes, $label] = match ($status) {
        'disetujui', 'aktif' => ['bg-emerald-50 text-emerald-700 ring-1 ring-emerald-600/20', ucfirst($status)],
        'selesai' => ['bg-indigo-50 text-indigo-700 ring-1 ring-indigo-600/20', 'Selesai'],
        'ditolak', 'nonaktif' => ['bg-rose-50 text-rose-700 ring-1 ring-rose-600/20', ucfirst($status)],
        default => ['bg-amber-50 text-amber-700 ring-1 ring-amber-600/20', 'Menunggu'],
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {$classes}"]) }}>
    {{ $label }}
</span>
