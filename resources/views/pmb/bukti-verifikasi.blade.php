@extends('layouts.pmb')
@section('title', 'Verifikasi Bukti')
@section('header_right') @endsection

@section('content')
<div class="max-w-md mx-auto bg-white rounded-2xl border border-line p-6 text-center">
    @if ($valid)
        <div class="mx-auto w-14 h-14 rounded-full bg-ok text-white text-2xl flex items-center justify-center">✓</div>
        <h1 class="text-lg font-bold mt-3 text-ok">Bukti penerimaan ASLI</h1>
        <dl class="mt-4 text-sm text-left space-y-2">
            <div><dt class="text-xs text-muted">NIM</dt><dd class="font-bold">{{ $user->nim }}</dd></div>
            <div><dt class="text-xs text-muted">Nama</dt><dd class="font-bold">{{ $user->nama_lengkap }}</dd></div>
            <div><dt class="text-xs text-muted">Program studi</dt><dd class="font-bold">{{ $prodi->namaProdi ?? '-' }}</dd></div>
            <div><dt class="text-xs text-muted">Nomor bukti</dt><dd class="font-bold">{{ $user->nomor_bukti }}</dd></div>
        </dl>
    @else
        <div class="mx-auto w-14 h-14 rounded-full bg-bad text-white text-2xl flex items-center justify-center">✕</div>
        <h1 class="text-lg font-bold mt-3 text-bad">Dokumen tidak dikenali</h1>
        <p class="text-sm text-muted mt-2">Kode verifikasi tidak cocok dengan data kami. Dokumen ini patut diragukan keasliannya.</p>
    @endif
</div>
@endsection
