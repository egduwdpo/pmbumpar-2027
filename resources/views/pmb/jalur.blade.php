@extends('layouts.pmb')
@section('title', 'Pendaftaran Online')
@section('header_right')
    <span class="bg-white/20 rounded-full px-4 py-1.5 text-sm font-semibold">{{ config('pmb.gelombang') }}</span>
@endsection

@section('content')
<div class="bg-white rounded-2xl border border-line p-6 md:p-10">
    <h1 class="text-center text-2xl font-bold">Selamat Datang di Pendaftaran Online</h1>
    <p class="text-center text-muted text-sm mt-1">Pilih jalur pendaftaran yang sesuai dengan keadaan Anda</p>

    <div class="grid md:grid-cols-2 gap-5 mt-8">
        <div class="rounded-2xl border-2 border-brand p-6 flex flex-col">
            <h2 class="text-xl font-extrabold text-brand">REGULER</h2>
            <p class="text-sm text-muted mt-2">Untuk lulusan SMA/SMK/MA sederajat dan lulusan S1/S2 yang mendaftar secara umum.</p>
            <ul class="mt-4 space-y-2 text-sm flex-1">
                <li class="flex gap-2"><span class="text-brand">●</span> Tersedia untuk jenjang S1, S2, dan S3</li>
                <li class="flex gap-2"><span class="text-brand">●</span> Dapat mengklaim 1 reward potongan biaya</li>
                <li class="flex gap-2"><span class="text-brand">●</span> Pemetaan potensi setelah NIM terbit</li>
            </ul>
            <a href="{{ route('register.reguler') }}" class="mt-6 block text-center bg-brand text-white font-bold rounded-xl py-3 hover:opacity-90">DAFTAR REGULER</a>
        </div>

        <div class="rounded-2xl border border-line p-6 flex flex-col">
            <h2 class="text-xl font-extrabold text-muted">RPL</h2>
            <p class="text-sm text-muted mt-2">Rekognisi Pembelajaran Lampau, untuk pekerja dan profesional yang mengonversi pengalaman.</p>
            <ul class="mt-4 space-y-2 text-sm flex-1">
                <li class="flex gap-2"><span class="text-muted">●</span> Pengalaman kerja dikonversi menjadi SKS</li>
                <li class="flex gap-2"><span class="text-muted">●</span> Minimal 2 tahun pengalaman kerja</li>
                <li class="flex gap-2"><span class="text-muted">●</span> Masa studi berpotensi lebih singkat</li>
            </ul>
            @if (config('pmb.rpl_url'))
                <a href="{{ config('pmb.rpl_url') }}" class="mt-6 block text-center border-2 border-line font-bold rounded-xl py-3 hover:bg-page">DAFTAR RPL</a>
            @else
                <span class="mt-6 block text-center border-2 border-line text-muted font-bold rounded-xl py-3">DAFTAR RPL (SEGERA)</span>
            @endif
        </div>
    </div>

    <div class="border-t border-line mt-8 pt-5 text-center text-sm">
        Sudah punya akun? <a href="{{ route('login') }}" class="text-brand font-semibold hover:underline">Masuk di sini</a>
    </div>
</div>
@endsection
