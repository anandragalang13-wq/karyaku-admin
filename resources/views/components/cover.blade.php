@props(['book', 'size' => 'w-10 h-14'])
@php $c = $book['cover_asset'] ?? null; @endphp
@if ($c && str_starts_with($c, 'http'))
    <img src="{{ $c }}" alt="" class="{{ $size }} shrink-0 rounded-md border border-line bg-white object-cover">
@else
    <div class="{{ $size }} flex shrink-0 items-center justify-center rounded-md bg-navy font-serif font-bold text-white">{{ strtoupper(mb_substr($book['title'] ?? '?', 0, 1)) }}</div>
@endif
