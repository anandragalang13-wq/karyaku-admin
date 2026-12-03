@extends('layouts.app')
@section('title', 'Ulasan')

@section('content')
<div class="mb-5">
    <h1 class="font-serif text-2xl font-black text-navy">Ulasan</h1>
    <p class="mt-1 text-sm text-sub">Moderasi ulasan yang ditulis pembaca.</p>
</div>

<form method="GET" class="mb-4 flex gap-2">
    <input name="q" value="{{ $q }}" placeholder="Cari isi ulasan atau nama…"
           class="min-w-0 flex-1 rounded-xl border border-line bg-white px-3.5 py-2 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/20">
    <button class="rounded-xl bg-navy px-5 py-2 text-sm font-semibold text-white hover:bg-navy-light">Cari</button>
</form>

<div class="overflow-hidden rounded-2xl border border-line bg-white">
    @forelse ($reviews as $r)
        <div class="flex items-start gap-3 px-5 py-4 {{ $loop->first ? '' : 'border-t border-line' }}">
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-x-2 text-sm">
                    <span class="font-medium text-navy">{{ $r['user_name'] ?? 'Anonim' }}</span>
                    <span class="text-gold">{{ str_repeat('★', (int) ($r['rating'] ?? 0)) }}</span>
                    <span class="text-xs text-mute">· <x-tanggal :nilai="$r['created_at']" /></span>
                </div>
                <div class="mt-0.5 text-xs text-sub">pada
                    @if (isset($titles[$r['book_id'] ?? '']))
                        <a class="font-medium text-brand hover:underline" href="{{ route('works.show', $r['book_id']) }}">{{ $titles[$r['book_id']] }}</a>
                    @else
                        karya yang sudah dihapus
                    @endif
                </div>
                <p class="mt-2 text-sm text-ink">{{ $r['comment'] }}</p>
            </div>
            <form method="POST" action="{{ route('reviews.destroy', $r['id']) }}" onsubmit="return confirm('Hapus ulasan ini?')">
                @csrf @method('DELETE')
                <button class="rounded-lg border border-line px-3 py-1.5 text-xs font-semibold text-danger hover:bg-red-50">Hapus</button>
            </form>
        </div>
    @empty
        <p class="px-5 py-14 text-center text-sm text-sub">Belum ada ulasan.</p>
    @endforelse
    <x-paging :page="$page" :pages="$pages" :total="$total" />
</div>
@endsection
