@extends('layouts.app')
@section('title', 'Masuk')
@section('bare', '1')

@section('content')
<div class="flex min-h-screen items-center justify-center bg-bg px-4">
    <div class="w-full max-w-sm">
        <div class="mb-8 text-center">
            <div class="font-serif text-4xl font-black tracking-wide text-navy">KARYAKU</div>
            <p class="mt-2 text-sm text-sub">Masuk ke panel admin</p>
        </div>

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4 rounded-2xl border border-line bg-white p-6 shadow-sm">
            @csrf
            <div>
                <label class="mb-1 block text-sm font-medium text-navy" for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-xl border border-line px-3.5 py-2.5 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/20">
            </div>
            <div>
                <label class="mb-1 block text-sm font-medium text-navy" for="password">Kata sandi</label>
                <input id="password" name="password" type="password" required
                       class="w-full rounded-xl border border-line px-3.5 py-2.5 text-sm outline-none focus:border-brand focus:ring-2 focus:ring-brand/20">
            </div>
            @error('email')
                <p class="text-sm font-medium text-danger">{{ $message }}</p>
            @enderror
            <button class="w-full rounded-xl bg-navy py-2.5 text-sm font-semibold text-white hover:bg-navy-light">Masuk</button>
        </form>
    </div>
</div>
@endsection
