@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
@php
    $kartu = [
        ['Total Pengguna', $stats['users'], $stats['writers'] . ' penulis', 'M16 14a4 4 0 10-8 0m8 0v1a3 3 0 01-3 3h-2a3 3 0 01-3-3v-1m4-8a3 3 0 110 6 3 3 0 010-6z', 'text-brand'],
        ['Total Karya', $stats['books'], $stats['approved'] . ' sudah tayang', 'M4 4h12a2 2 0 012 2v14H6a2 2 0 01-2-2V4zm0 0v14M8 8h6M8 12h6', 'text-navy'],
        ['Menunggu Approval', $stats['pending'], $stats['pending'] > 0 ? 'Perlu ditinjau' : 'Semua beres', 'M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z', 'text-gold'],
        ['Total Ulasan', $stats['reviews'], number_format($stats['views'], 0, ',', '.') . ' total pembaca', 'M8 10h8M8 14h5m-9 6l3-3h11a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v14z', 'text-ok'],
    ];
@endphp

<div class="mb-6">
    <h1 class="font-serif text-2xl font-black text-navy">Dashboard</h1>
    <p class="mt-1 text-sm text-sub">Ringkasan aktivitas KARYAKU.</p>
</div>

<div class="grid grid-cols-2 gap-3 lg:grid-cols-4 lg:gap-4">
    @foreach ($kartu as [$label, $nilai, $ket, $ikon, $warna])
        <div class="rounded-2xl border border-line bg-white p-4">
            <div class="flex items-center gap-2 text-sm text-sub">
                <svg class="h-5 w-5 {{ $warna }}" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="{{ $ikon }}"/></svg>
                {{ $label }}
            </div>
            <div class="mt-2 text-2xl font-bold text-navy">{{ number_format($nilai, 0, ',', '.') }}</div>
            <div class="mt-1 text-xs text-sub">{{ $ket }}</div>
        </div>
    @endforeach
</div>

<div class="mt-5 grid gap-4 lg:grid-cols-3">
    <div class="rounded-2xl border border-line bg-white p-5 lg:col-span-2">
        <h2 class="font-semibold text-navy">Karya Terpopuler</h2>
        <p class="mb-3 text-xs text-sub">Berdasarkan jumlah pembaca</p>
        @if (count($topLabels))
            <div class="h-64"><canvas id="chartTop"></canvas></div>
        @else
            <p class="py-16 text-center text-sm text-sub">Belum ada karya yang tayang.</p>
        @endif
    </div>
    <div class="rounded-2xl border border-line bg-white p-5">
        <h2 class="font-semibold text-navy">Komposisi Kategori</h2>
        <p class="mb-3 text-xs text-sub">Karya yang sudah tayang</p>
        @if (count($kategoriLabels))
            <div class="h-64"><canvas id="chartKategori"></canvas></div>
        @else
            <p class="py-16 text-center text-sm text-sub">Belum ada data.</p>
        @endif
    </div>
</div>

<div class="mt-5 overflow-hidden rounded-2xl border border-line bg-white">
    <div class="flex items-center justify-between px-5 py-4">
        <h2 class="font-semibold text-navy">Menunggu Persetujuan</h2>
        <a href="{{ route('works.index', ['status' => 'pending']) }}" class="text-sm font-semibold text-brand hover:underline">Lihat Semua</a>
    </div>
    @forelse ($pending as $b)
        <a href="{{ route('works.show', $b['id']) }}" class="flex items-center gap-3 border-t border-line px-5 py-3 hover:bg-bg">
            <x-cover :book="$b" />
            <div class="min-w-0 flex-1">
                <div class="truncate font-medium text-navy">{{ $b['title'] }}</div>
                <div class="truncate text-xs text-sub">{{ $b['author'] ?? 'Tanpa nama' }} · dikirim <x-tanggal :nilai="$b['submitted_at'] ?? $b['created_at']" /></div>
            </div>
            <x-kategori :nama="$b['category']" />
        </a>
    @empty
        <p class="border-t border-line px-5 py-10 text-center text-sm text-sub">Tidak ada karya yang menunggu persetujuan.</p>
    @endforelse
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const topLabels = @json($topLabels);
    const topViews = @json($topViews);
    const katLabels = @json($kategoriLabels);
    const katValues = @json($kategoriValues);

    const elTop = document.getElementById('chartTop');
    if (elTop) {
        const maks = Math.max(...topViews);
        new Chart(elTop, {
            type: 'bar',
            data: {
                labels: topLabels,
                datasets: [{
                    data: topViews,
                    backgroundColor: topViews.map(v => v === maks ? '#1D5FBF' : '#7FB2FF'),
                    borderRadius: 6,
                }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { callback(v) { const t = this.getLabelForValue(v); return t.length > 14 ? t.slice(0, 13) + '…' : t; } } },
                    y: { beginAtZero: true, ticks: { callback: v => v >= 1000 ? (v / 1000) + 'k' : v } }
                }
            }
        });
    }

    const elKat = document.getElementById('chartKategori');
    if (elKat) {
        const warna = { Novel: '#152642', Puisi: '#1D5FBF', Cerpen: '#2E9E5B' };
        new Chart(elKat, {
            type: 'doughnut',
            data: {
                labels: katLabels,
                datasets: [{ data: katValues, backgroundColor: katLabels.map(k => warna[k] || '#9CA3AF'), borderWidth: 0 }]
            },
            options: { maintainAspectRatio: false, cutout: '62%', plugins: { legend: { position: 'bottom' } } }
        });
    }
</script>
@endpush
