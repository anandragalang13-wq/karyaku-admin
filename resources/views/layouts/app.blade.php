<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') · KARYAKU</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Merriweather:wght@700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: { DEFAULT: '#152642', light: '#1F3A5F' },
                        brand: '#1D5FBF', gold: '#E0A544', ok: '#2E9E5B', danger: '#D64545',
                        bg: '#F6F7FB', line: '#E7E9F0', ink: '#152642', sub: '#6B7280', mute: '#9CA3AF'
                    },
                    fontFamily: { sans: ['Inter', 'sans-serif'], serif: ['Merriweather', 'serif'] }
                }
            }
        }
    </script>
</head>
<body class="bg-bg font-sans text-ink antialiased">
@hasSection('bare')
    @yield('content')
@else
    @php
        $nav = [
            ['dashboard', 'Dashboard', 'M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10'],
            ['works.index', 'Moderasi Karya', 'M4 4h12a2 2 0 012 2v14H6a2 2 0 01-2-2V4zm0 0v14M8 8h6M8 12h6'],
            ['users.index', 'Pengguna', 'M16 14a4 4 0 10-8 0m8 0v1a3 3 0 01-3 3h-2a3 3 0 01-3-3v-1m4-8a3 3 0 110 6 3 3 0 010-6z'],
            ['reviews.index', 'Ulasan', 'M8 10h8M8 14h5m-9 6l3-3h11a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v14z'],
        ];
    @endphp
    <div class="min-h-screen lg:flex">
        {{-- Sidebar --}}
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 hidden w-64 flex-col bg-navy text-white lg:static lg:flex">
            <div class="px-6 pb-6 pt-7">
                <div class="font-serif text-2xl font-black tracking-wide">KARYAKU</div>
                <div class="mt-1 text-xs text-white/60">Panel Admin</div>
            </div>
            <nav class="flex-1 space-y-1 px-3">
                @foreach ($nav as [$rute, $label, $ikon])
                    @php $aktif = request()->routeIs(explode('.', $rute)[0] . '*'); @endphp
                    <a href="{{ route($rute) }}"
                       class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ $aktif ? 'bg-white text-navy' : 'text-white/75 hover:bg-white/10 hover:text-white' }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="{{ $ikon }}"/></svg>
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="p-4">
                @csrf
                <button class="w-full rounded-xl border border-white/20 px-3 py-2.5 text-sm font-medium text-white/80 hover:bg-white/10">Keluar</button>
            </form>
        </aside>

        <div class="min-w-0 flex-1">
            {{-- Topbar mobile --}}
            <header class="flex items-center justify-between border-b border-line bg-white px-4 py-3 lg:hidden">
                <button onclick="document.getElementById('sidebar').classList.toggle('hidden')" class="rounded-lg p-2 hover:bg-bg" aria-label="Menu">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <span class="font-serif text-lg font-black">KARYAKU</span>
                <span class="w-10"></span>
            </header>

            <main class="mx-auto max-w-6xl px-4 py-6 sm:px-6 lg:py-8">
                @if (session('ok'))
                    <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700">{{ session('ok') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
@endif
@stack('scripts')
</body>
</html>
