@extends('layouts.pmb')
@section('title', 'Reset Kata Sandi')

@php
    $kembali = auth()->check()
        ? (auth()->user()->isStaf() ? route('admin.dashboard') : route('mahasiswa.dashboard'))
        : route('login');
@endphp

@section('header_right')
    <a href="{{ $kembali }}" class="bg-white/20 hover:bg-white/30 rounded-full px-4 py-1.5 text-sm font-semibold">Kembali</a>
@endsection

@section('content')
<div class="max-w-md mx-auto bg-white rounded-2xl border border-line p-6">
    <h1 class="text-xl font-bold">Buat Kata Sandi Baru</h1>
    <p class="text-xs text-muted mt-1 pb-4 border-b border-line">
        Masukkan kode 6 angka yang dikirim untuk akun <span class="font-semibold">{{ $emailTersamar }}</span>.
    </p>

    <form method="POST" action="{{ route('reset.update') }}" class="mt-4 space-y-4">
        @csrf

        <div>
            <label class="block text-[11px] font-bold text-muted uppercase tracking-wide">Kode OTP (6 angka)</label>
            <input name="kode" value="{{ old('kode') }}" required inputmode="numeric" maxlength="6" autocomplete="one-time-code"
                   placeholder="000000"
                   class="mt-1 w-full rounded-lg border border-line px-3 py-2.5 text-center text-lg font-bold tracking-[0.5em] focus:outline-none focus:border-brand">
            @error('kode')
                <p class="text-[11px] text-bad mt-1">{{ $message }}</p>
            @enderror
        </div>

        <x-password-input name="password" label="Kata sandi baru" hint="Minimal 8 karakter" />
        <x-password-input name="password_confirmation" label="Ulangi kata sandi baru" />

        <button class="w-full bg-brand text-white font-bold rounded-xl py-3 hover:opacity-90">SIMPAN KATA SANDI</button>
    </form>

    <form method="POST" action="{{ route('reset.resend') }}" class="text-center text-sm mt-5">
        @csrf
        Belum menerima kode?
        <button class="text-brand font-semibold hover:underline">Kirim ulang</button>
    </form>
</div>
@endsection