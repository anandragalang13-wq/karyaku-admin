@props(['nama'])
@php
    $warna = match (strtolower((string) $nama)) {
        'puisi' => 'bg-brand',
        'cerpen' => 'bg-ok',
        default => 'bg-navy',
    };
@endphp
<span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold text-white {{ $warna }}">{{ $nama ?: '-' }}</span>
