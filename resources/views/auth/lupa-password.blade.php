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
    <h1 class="text-xl font-bold">Reset Kata Sandi</h1>
    <p class="text-xs text-muted mt-1 pb-4 border-b border-line">
        Kami kirim kode 6 angka ke WhatsApp dan email akun Anda. Kata sandi lama tidak diperlukan.
    </p>

    <form method="POST" action="{{ route('reset.send') }}" class="mt-4 space-y-4">
        @csrf
        <div>
            <label class="block text-[11px] font-bold text-muted uppercase tracking-wide">Alamat email akun</label>
            <input type="email" name="email" value="{{ $email }}" required
                   @auth readonly @endauth
                   class="mt-1 w-full rounded-lg border border-line px-3 py-2.5 text-sm focus:outline-none focus:border-brand {{ auth()->check() ? 'bg-panel text-muted' : '' }}">
            @error('email')
                <p class="text-[11px] text-bad mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button class="w-full bg-brand text-white font-bold rounded-xl py-3 hover:opacity-90">KIRIM KODE</button>
    </form>
</div>
@endsection