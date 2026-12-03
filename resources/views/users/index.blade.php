@extends('layouts.app')
@section('title', 'Pengguna')

@section('content')
<div class="mb-5">
    <h1 class="font-serif text-2xl font-black text-navy">Pengguna</h1>
    <p class="mt-1 text-sm text-sub">Daftar akun pembaca dan penulis.</p>
</div>

<form method="GET" class="mb-4 flex flex-wrap gap-2">
    <input name="q" value="{{ $q }}" placeholder="Cari nama, email, atau nama pena…"
           class="min-w-0 flex-1 rounded-xl border border-line bg-white px-3.5 py-2 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/20">
    <select name="peran" class="rounded-xl border border-line bg-white px-3 py-2 text-sm">
        <option value="">Semua peran</option>
        <option value="penulis" @selected($peran === 'penulis')>Penulis</option>
        <option value="pembaca" @selected($peran === 'pembaca')>Pembaca</option>
    </select>
    <button class="rounded-xl bg-navy px-5 py-2 text-sm font-semibold text-white hover:bg-navy-light">Cari</button>
</form>

<div class="overflow-hidden rounded-2xl border border-line bg-white">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[720px] text-left text-sm">
            <thead class="bg-bg text-xs uppercase tracking-wide text-sub">
                <tr>
                    <th class="px-4 py-3 font-semibold">Pengguna</th>
                    <th class="px-4 py-3 font-semibold">Peran</th>
                    <th class="px-4 py-3 font-semibold">Lencana</th>
                    <th class="px-4 py-3 text-right font-semibold">Dibaca</th>
                    <th class="px-4 py-3 text-right font-semibold">Koleksi</th>
                    <th class="px-4 py-3 font-semibold">Bergabung</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse ($users as $u)
                    <tr class="hover:bg-bg/60">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-navy text-sm font-bold text-white">{{ strtoupper(mb_substr($u['name'] ?? $u['email'] ?? '?', 0, 1)) }}</div>
                                <div class="min-w-0">
                                    <div class="truncate font-medium text-navy">{{ $u['name'] ?? '-' }}</div>
                                    <div class="truncate text-xs text-sub">{{ $u['email'] ?? '-' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            @if (!empty($u['is_writer']))
                                <span class="rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-semibold text-blue-700">Penulis</span>
                                @if (!empty($u['pen_name']))<div class="mt-1 text-xs text-sub">{{ $u['pen_name'] }}</div>@endif
                            @else
                                <span class="rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-semibold text-gray-600">Pembaca</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sub">{{ $u['badge'] ?? '-' }}</td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ number_format($u['karya_dibaca'] ?? 0, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right tabular-nums">{{ number_format($u['koleksi'] ?? 0, 0, ',', '.') }}</td>
                        <td class="px-4 py-3 text-sub"><x-tanggal :nilai="$u['created_at'] ?? null" /></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-14 text-center text-sub">Tidak ada pengguna ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <x-paging :page="$page" :pages="$pages" :total="$total" />
</div>
@endsection
