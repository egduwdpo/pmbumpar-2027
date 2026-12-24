@extends('layouts.pmb')
@section('title', 'Masuk')
@section('header_right')
    <a href="{{ route('register.form') }}" class="bg-white/20 hover:bg-white/30 rounded-full px-4 py-1.5 text-sm font-semibold">Daftar</a>
@endsection

@section('content')
<div class="max-w-md mx-auto bg-white rounded-2xl border border-line p-6">
    <h1 class="text-xl font-bold">Masuk</h1>
    <p class="text-xs text-muted mt-1 pb-4 border-b border-line">Gunakan email atau username dan kata sandi akun PMB Anda.</p>

    <form method="POST" action="{{ route('login.process') }}" class="mt-4 space-y-4">
        @csrf
        <div>
            <label class="block text-[11px] font-bold text-muted uppercase tracking-wide">Email atau username</label>
            <input name="login" value="{{ old('login') }}" required autofocus class="mt-1 w-full rounded-lg border border-line px-3 py-2.5 text-sm focus:outline-none focus:border-brand">
        </div>
        <div x-data="{ lihat: false }">
            <label class="block text-[11px] font-bold text-muted uppercase tracking-wide">Kata sandi</label>
            <div class="relative mt-1">
                <input :type="lihat ? 'text' : 'password'" name="password" required
                    class="w-full rounded-lg border border-line px-3 py-2.5 pr-11 text-sm focus:outline-none focus:border-brand">
                <button type="button" @click="lihat = !lihat"
                        :aria-label="lihat ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                        :aria-pressed="lihat"
                        class="absolute inset-y-0 right-0 flex items-center px-3 text-muted hover:text-brand focus:outline-none">
                    {{-- Mata terbuka (tampil saat password disembunyikan) --}}
                    <svg x-show="!lihat" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                        <path d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                    {{-- Mata tertutup/dicoret (tampil saat password terlihat) --}}
                    <svg x-show="lihat" x-cloak xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                    </svg>
                </button>
            </div>
            <a href="{{ route('reset.request') }}" class="text-sm text-brand font-semibold hover:underline">Lupa kata sandi?</a>
        </div>
        <label class="flex items-center gap-2 text-xs text-muted"><input type="checkbox" name="remember" class="accent-brand"> Ingat saya</label>
        <button class="w-full bg-brand text-white font-bold rounded-xl py-3 hover:opacity-90">MASUK</button>
    </form>

    <p class="text-center text-sm mt-5">Belum punya akun? <a href="{{ route('register.form') }}" class="text-brand font-semibold hover:underline">Daftar di sini</a></p>
</div>
@endsection
