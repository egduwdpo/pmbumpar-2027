@extends('layouts.pmb')
@section('title', 'Aktivasi Akun')
@section('header_right') @endsection

@section('content')
<div class="max-w-md mx-auto bg-white rounded-2xl border border-line p-6 text-center"
     x-data="{ sisa: {{ (int) $sisaJeda }}, kode: '' }" x-init="setInterval(() => { if (sisa > 0) sisa-- }, 1000)">
    <h1 class="text-xl font-bold">Aktivasi Akun</h1>
    <p class="text-xs text-muted mt-2">
        Kode 6 angka dikirim ke WhatsApp {{ $wa }}<br>dan ke email {{ $email }}
    </p>

    <form method="POST" action="{{ route('aktivasi.verify') }}" class="mt-5">
        @csrf
        <input type="text" name="kode" x-model="kode" maxlength="6" inputmode="numeric" autocomplete="one-time-code" autofocus
               class="w-full text-center tracking-[0.6em] text-3xl font-bold text-brand rounded-xl border-2 border-brand/40 py-3 focus:outline-none focus:border-brand"
               placeholder="••••••">
        <p class="text-[11px] text-muted mt-2">Kode berlaku {{ $menit }} menit.</p>
        <button class="mt-4 w-full bg-brand text-white font-bold rounded-xl py-3 hover:opacity-90">VERIFIKASI &amp; MASUK</button>
    </form>

    <form method="POST" action="{{ route('aktivasi.resend') }}" class="mt-4">
        @csrf
        <button :disabled="sisa > 0" class="text-sm font-semibold text-brand disabled:text-muted disabled:cursor-not-allowed">
            Kirim ulang kode <span x-show="sisa > 0" x-text="'(' + sisa + ' dtk)'"></span>
        </button>
    </form>

    <a href="{{ route('register.form', ['baru' => 1]) }}" class="block mt-3 text-xs text-muted hover:underline">Daftar dengan data lain</a>
</div>
@endsection