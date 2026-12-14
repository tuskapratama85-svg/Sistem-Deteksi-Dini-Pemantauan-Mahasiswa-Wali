@props(['status' => 'menunggu'])

@php
    [$classes, $label] = match ($status) {
        'disetujui', 'aktif' => ['border-moss-600/40 bg-moss-50 text-moss-700', ucfirst($status)],
        'selesai' => ['border-navy-600/40 bg-navy-50 text-navy-700', 'Selesai'],
        'ditolak', 'nonaktif' => ['border-seal-600/40 bg-seal-50 text-seal-700', ucfirst($status)],
        default => ['border-ochre-600/40 bg-ochre-50 text-ochre-700', 'Menunggu'],
    };
@endphp

<span {{ $attributes->merge(['class' => "tag {$classes}"]) }}>
    {{ $label }}
</span>
