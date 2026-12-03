@extends('layouts.app')
@section('title', 'Moderasi Karya')

@section('content')
@php
    $tab = [
        'pending' => 'Menunggu',
        'approved' => 'Approved',
        'rejected' => 'Ditolak',
        'draft' => 'Draft',
        'semua' => 'Semua',
    ];
@endphp

<div class="mb-5">
    <h1 class="font-serif text-2xl font-black text-navy">Moderasi Karya</h1>
    <p class="mt-1 text-sm text-sub">Tinjau karya yang dikirim penulis sebelum tayang di aplikasi.</p>
</div>

<div class="mb-4 flex gap-2 overflow-x-auto pb-1">
    @foreach ($tab as $kunci => $label)
        <a href="{{ route('works.index', array_filter(['status' => $kunci, 'category' => $category, 'q' => $q])) }}"
           class="whitespace-nowrap rounded-full border px-4 py-1.5 text-sm font-medium {{ $status === $kunci ? 'border-navy bg-navy text-white' : 'border-line bg-white text-navy hover:bg-bg' }}">
            {{ $label }} <span class="{{ $status === $kunci ? 'text-white/70' : 'text-mute' }}">{{ $counts[$kunci] }}</span>
        </a>
    @endforeach
</div>

<form method="GET" class="mb-4 flex flex-wrap gap-2">
    <input type="hidden" name="status" value="{{ $status }}">
    <input name="q" value="{{ $q }}" placeholder="Cari judul atau penulis…"
           class="min-w-0 flex-1 rounded-xl border border-line bg-white px-3.5 py-2 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/20">
    <select name="category" class="rounded-xl border border-line bg-white px-3 py-2 text-sm">
        <option value="">Semua kategori</option>
        @foreach (['Novel', 'Puisi', 'Cerpen'] as $k)
            <option value="{{ $k }}" @selected($category === $k)>{{ $k }}</option>
        @endforeach
    </select>
    <button class="rounded-xl bg-navy px-5 py-2 text-sm font-semibold text-white hover:bg-navy-light">Cari</button>
</form>

<div class="overflow-hidden rounded-2xl border border-line bg-white">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[720px] text-left text-sm">
            <thead class="bg-bg text-xs uppercase tracking-wide text-sub">
                <tr>
                    <th class="px-4 py-3 font-semibold">Karya</th>
                    <th class="px-4 py-3 font-semibold">Kategori</th>
                    <th class="px-4 py-3 font-semibold">Status</th>
                    <th class="px-4 py-3 text-right font-semibold">Pembaca</th>
                    <th class="px-4 py-3 font-semibold">Dikirim</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse ($works as $b)
                    <tr class="hover:bg-bg/60">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <x-cover :book="$b" />
                                <div class="min-w-0">
                                    <div class="truncate font-medium text-navy">{{ $b['title'] }}</div>
                                    <div class="truncate text-xs text-sub">{{ $b['author'] ?? 'Tanpa nama' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3"><x-kategori :nama="$b['category']" /></td>
                        <td class="px-4 py-3"><x-status :nilai="$b['approval_status']" /></td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ number_format($b['views_count'] ?? 0, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-sub"><x-tanggal :nilai="$b['submitted_at'] ?? $b['created_at']" /></td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('works.show', $b['id']) }}" class="rounded-lg border border-line px-3 py-1.5 text-xs font-semibold text-brand hover:bg-bg">Tinjau</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-14 text-center text-sub">Tidak ada karya pada filter ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-paging :page="$page" :pages="$pages" :total="$total" />
</div>
@endsection
