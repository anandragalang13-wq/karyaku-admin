@props(['page', 'pages', 'total' => null])
@if ($pages > 1)
    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-line px-4 py-3 text-sm text-sub">
        <span>Halaman {{ $page }} dari {{ $pages }}@if ($total !== null) · {{ number_format($total, 0, ',', '.') }} data @endif</span>
        <div class="flex gap-2">
            @if ($page > 1)
                <a href="{{ request()->fullUrlWithQuery(['page' => $page - 1]) }}" class="rounded-lg border border-line bg-white px-3 py-1.5 font-medium text-navy hover:bg-bg">Sebelumnya</a>
            @endif
            @if ($page < $pages)
                <a href="{{ request()->fullUrlWithQuery(['page' => $page + 1]) }}" class="rounded-lg border border-line bg-white px-3 py-1.5 font-medium text-navy hover:bg-bg">Berikutnya</a>
            @endif
        </div>
    </div>
@endif
