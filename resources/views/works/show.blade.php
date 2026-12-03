@extends('layouts.app')
@section('title', $b['title'])

@section('content')
<a href="{{ route('works.index') }}" class="mb-4 inline-flex items-center gap-1 text-sm font-medium text-sub hover:text-navy">← Kembali ke daftar</a>

<div class="grid gap-5 lg:grid-cols-3">
    {{-- Kiri: info + aksi --}}
    <div class="space-y-5">
        <div class="rounded-2xl border border-line bg-white p-5">
            <div class="flex gap-4">
                <x-cover :book="$b" size="w-24 h-36" />
                <div class="min-w-0">
                    <x-kategori :nama="$b['category']" />
                    <h1 class="mt-2 font-serif text-lg font-black leading-snug text-navy">{{ $b['title'] }}</h1>
                    <div class="mt-1 text-sm text-sub">{{ $b['author'] ?? 'Tanpa nama' }}</div>
                    <div class="mt-3"><x-status :nilai="$b['approval_status']" /></div>
                </div>
            </div>

            <dl class="mt-5 space-y-2 border-t border-line pt-4 text-sm">
                <div class="flex justify-between"><dt class="text-sub">Pembaca</dt><dd class="font-medium">{{ number_format($b['views_count'] ?? 0, 0, ',', '.') }}</dd></div>
                <div class="flex justify-between"><dt class="text-sub">Rating</dt><dd class="font-medium">{{ number_format($b['rating'] ?? 0, 1) }} ★</dd></div>
                <div class="flex justify-between"><dt class="text-sub">Bab</dt><dd class="font-medium">{{ $b['total_chapters'] ?? 1 }}</dd></div>
                <div class="flex justify-between"><dt class="text-sub">Dibuat</dt><dd class="font-medium"><x-tanggal :nilai="$b['created_at']" /></dd></div>
                <div class="flex justify-between"><dt class="text-sub">Dikirim</dt><dd class="font-medium"><x-tanggal :nilai="$b['submitted_at']" /></dd></div>
                <div class="flex justify-between"><dt class="text-sub">Disetujui</dt><dd class="font-medium"><x-tanggal :nilai="$b['approved_at']" /></dd></div>
            </dl>
        </div>

        <div class="rounded-2xl border border-line bg-white p-5">
            <h2 class="mb-3 font-semibold text-navy">Keputusan</h2>

            @if ($b['approval_status'] === 'rejected' && !empty($b['rejection_reason']))
                <div class="mb-4 rounded-xl bg-red-50 p-3 text-sm text-red-700">
                    <div class="font-semibold">Alasan penolakan</div>
                    <div class="mt-1">{{ $b['rejection_reason'] }}</div>
                </div>
            @endif

            @if ($b['approval_status'] !== 'approved')
                <form method="POST" action="{{ route('works.approve', $b['id']) }}">
                    @csrf
                    <button class="w-full rounded-xl bg-ok py-2.5 text-sm font-semibold text-white hover:opacity-90">Setujui &amp; Tayangkan</button>
                </form>
            @endif

            @if ($b['approval_status'] !== 'rejected')
                <form method="POST" action="{{ route('works.reject', $b['id']) }}" class="mt-3">
                    @csrf
                    <label class="mb-1 block text-sm font-medium text-navy" for="alasan">Alasan penolakan</label>
                    <textarea id="alasan" name="alasan" rows="3" placeholder="Jelaskan agar penulis bisa memperbaiki karyanya…"
                              class="w-full rounded-xl border border-line px-3.5 py-2.5 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/20">{{ old('alasan') }}</textarea>
                    @error('alasan')<p class="mt-1 text-sm font-medium text-danger">{{ $message }}</p>@enderror
                    <button class="mt-2 w-full rounded-xl border border-danger py-2.5 text-sm font-semibold text-danger hover:bg-red-50">Tolak Karya</button>
                </form>
            @endif

            <form method="POST" action="{{ route('works.destroy', $b['id']) }}" class="mt-5 border-t border-line pt-4"
                  onsubmit="return confirm('Hapus karya ini beserta ulasannya? Tindakan ini tidak bisa dibatalkan.')">
                @csrf @method('DELETE')
                <button class="w-full text-sm font-medium text-sub hover:text-danger">Hapus karya</button>
            </form>
        </div>
    </div>

    {{-- Kanan: konten + ulasan --}}
    <div class="space-y-5 lg:col-span-2">
        <div class="rounded-2xl border border-line bg-white p-5">
            <h2 class="font-semibold text-navy">Sinopsis</h2>
            <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-sub">{{ $b['synopsis'] ?: 'Tidak ada sinopsis.' }}</p>

            @if (!empty($b['tags']))
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach ($b['tags'] as $t)
                        <span class="rounded-full border border-line px-3 py-1 text-xs text-sub">#{{ $t }}</span>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="rounded-2xl border border-line bg-white p-5">
            <h2 class="font-semibold text-navy">Isi Karya</h2>
            <div class="mt-3 max-h-[28rem] overflow-y-auto whitespace-pre-line rounded-xl bg-bg p-4 font-serif text-sm leading-7">{{ \Illuminate\Support\Str::limit($b['content'] ?? '', 6000) ?: 'Belum ada isi.' }}</div>
            @if (mb_strlen($b['content'] ?? '') > 6000)
                <p class="mt-2 text-xs text-sub">Menampilkan 6.000 karakter pertama.</p>
            @endif
        </div>

        <div class="overflow-hidden rounded-2xl border border-line bg-white">
            <h2 class="px-5 py-4 font-semibold text-navy">Ulasan ({{ count($reviews) }})</h2>
            @forelse ($reviews as $r)
                <div class="flex items-start gap-3 border-t border-line px-5 py-3">
                    <div class="min-w-0 flex-1">
                        <div class="text-sm font-medium text-navy">{{ $r['user_name'] ?? 'Anonim' }} <span class="text-gold">{{ str_repeat('★', (int) ($r['rating'] ?? 0)) }}</span></div>
                        <p class="mt-1 text-sm text-sub">{{ $r['comment'] }}</p>
                    </div>
                    <form method="POST" action="{{ route('reviews.destroy', $r['id']) }}" onsubmit="return confirm('Hapus ulasan ini?')">
                        @csrf @method('DELETE')
                        <button class="text-xs font-medium text-sub hover:text-danger">Hapus</button>
                    </form>
                </div>
            @empty
                <p class="border-t border-line px-5 py-8 text-center text-sm text-sub">Belum ada ulasan.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
