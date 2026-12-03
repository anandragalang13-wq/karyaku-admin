@props(['nilai'])
@php
    [$label, $kelas] = match ($nilai) {
        'pending' => ['Menunggu', 'bg-amber-100 text-amber-700'],
        'approved' => ['Approved', 'bg-green-100 text-green-700'],
        'rejected' => ['Ditolak', 'bg-red-100 text-red-700'],
        default => ['Draft', 'bg-gray-100 text-gray-600'],
    };
@endphp
<span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $kelas }}">{{ $label }}</span>
