@extends('layouts.pmb')
@section('title', 'Status Verifikasi')

@php use App\Services\TagihanService as T; $tz = fn ($d) => $d ? $d->copy()->locale('id')->translatedFormat('l, j F Y • H.i') : null; @endphp

@section('content')
@include('pmb.partials.stepper', ['aktif' => 2])

<div class="bg-white rounded-2xl border border-line p-6">

@if ($user->reward_status === 'menunggu_verifikasi')
    <div class="rounded-2xl border border-amber-300 bg-warnbg p-5 flex gap-4 items-start" x-data x-init="setTimeout(() => location.reload(), 60000)">
        <span class="w-12 h-12 rounded-full bg-amber-600 text-white flex items-center justify-center text-xl shrink-0">⏱</span>
        <div>
            <h1 class="text-lg font-bold text-warn">Berkas Anda Sedang Diverifikasi</h1>
            <p class="text-sm text-warn mt-1">Panitia memeriksa berkas paling lambat {{ config('pmb.verifikasi_jam') }} jam. Hasilnya dikirim ke WhatsApp {{ $user->no_whatsapp }} dan email Anda.</p>
        </div>
    </div>

    <p class="text-[11px] font-bold text-muted uppercase tracking-wide mt-6 mb-3">Riwayat proses</p>
    <ol class="space-y-4">
        @foreach ([
            ['Guidebook dibuka', 'Bagian 3 — Daftar Reward ' . $user->jenjang, $user->guidebook_opened_at, true],
            ['Reward diklaim', $reward->nama, $user->reward_diklaim_at, true],
            ['Berkas dikirim', 'Berkas terunggah, data pokok lengkap', $user->reward_dikirim_at, true],
        ] as [$judul, $ket, $waktu, $selesai])
            @if ($waktu || $judul !== 'Guidebook dibuka')
            <li class="flex gap-3 items-start">
                <span class="w-6 h-6 rounded-full bg-ok text-white text-xs flex items-center justify-center shrink-0 mt-0.5">✓</span>
                <div class="flex-1 flex flex-wrap justify-between gap-2">
                    <div><p class="text-sm font-bold">{{ $judul }}</p><p class="text-xs text-muted">{{ $ket }}</p></div>
                    <p class="text-xs text-muted">{{ $tz($waktu) }}</p>
                </div>
            </li>
            @endif
        @endforeach
        <li class="flex gap-3 items-start">
            <span class="w-6 h-6 rounded-full border-2 border-amber-500 flex items-center justify-center shrink-0 mt-0.5"><span class="w-2 h-2 rounded-full bg-amber-500"></span></span>
            <div class="flex-1 flex flex-wrap justify-between gap-2">
                <div><p class="text-sm font-bold">Menunggu verifikasi</p><p class="text-xs text-muted">Nomor antrean {{ $antrean }}</p></div>
                <p class="text-xs text-muted">Diperkirakan selesai sebelum {{ $tz($estimasi) }}</p>
            </div>
        </li>
        <li class="flex gap-3 items-start opacity-60">
            <span class="w-6 h-6 rounded-full border-2 border-line shrink-0 mt-0.5"></span>
            <div><p class="text-sm font-bold">Hasil verifikasi</p><p class="text-xs text-muted">Belum tersedia</p></div>
        </li>
    </ol>

@elseif ($user->reward_status === 'tidak_terverifikasi')
    <div class="rounded-2xl border border-bad/30 bg-red-50 p-5">
        <h1 class="text-lg font-bold text-bad">Berkas Belum Dapat Diverifikasi</h1>
        <p class="text-sm text-bad mt-1">Perbaiki berkas yang disebut di bawah, lalu kirim ulang. Anda juga dapat mengganti reward bila diperlukan.</p>
    </div>
    <div class="mt-5 space-y-2">
        @foreach ($dokumen->where('status_berkas', 'ditolak') as $d)
            <div class="rounded-xl border border-bad/30 px-4 py-3">
                <p class="text-sm font-bold">{{ $d->jenisDokumen }}</p>
                <p class="text-sm text-bad">{{ $d->catatanVerifikasi }}</p>
            </div>
        @endforeach
    </div>
    <div class="mt-6 flex flex-wrap gap-3 justify-end">
        <a href="{{ route('reward.index') }}" class="border-2 border-line text-muted font-bold rounded-xl px-6 py-3 text-sm">GANTI REWARD</a>
        <a href="{{ route('reward.berkas') }}" class="bg-brand text-white font-bold rounded-xl px-8 py-3 text-sm">PERBAIKI BERKAS</a>
    </div>

@else
    <div class="rounded-2xl border border-ok/30 bg-okbg p-5 flex gap-4 items-start">
        <span class="w-12 h-12 rounded-full bg-ok text-white flex items-center justify-center text-2xl shrink-0">✓</span>
        <div>
            <h1 class="text-lg font-bold text-ok">Berkas Terverifikasi</h1>
            <p class="text-sm text-ok mt-1">Reward {{ $reward->nama }} resmi melekat pada pendaftaran Anda dan tidak dapat diganti. Menu 3 sudah terbuka.</p>
        </div>
    </div>

    <p class="text-[11px] font-bold text-muted uppercase tracking-wide mt-6 mb-2">Manfaat yang Anda peroleh</p>
    <div class="space-y-2">
        <div class="rounded-xl border border-line px-4 py-3 flex items-center justify-between text-sm">
            <span>Biaya formulir pendaftaran</span>
            @if ($tagihan['formulir']['dibebaskan']) <span class="text-[11px] font-bold bg-okbg text-ok rounded px-2 py-1">GRATIS</span>
            @elseif (! $tagihan['formulir']['ditetapkan']) <span class="text-xs text-muted">Belum ditetapkan</span>
            @else <span class="font-bold">{{ T::rupiah($tagihan['formulir']['tarif']) }}</span> @endif
        </div>
        <div class="rounded-xl border border-line px-4 py-3 flex items-center justify-between text-sm">
            <span>Biaya registrasi ulang</span>
            <span class="flex items-center gap-3">
                <span class="text-xs text-muted">{{ T::rupiah($tagihan['registrasi']['tarif']) }}</span>
                @if ($tagihan['registrasi']['dibebaskan']) <span class="text-[11px] font-bold bg-okbg text-ok rounded px-2 py-1">GRATIS</span>
                @else <span class="font-bold">Dibayar</span> @endif
            </span>
        </div>
        <div class="rounded-xl border border-line px-4 py-3 flex items-center justify-between text-sm">
            <span>Biaya pendidikan semester 1</span>
            <span class="flex items-center gap-3">
                <span class="text-xs text-muted">{{ $tagihan['semester1']['biaya'] !== null ? T::rupiah($tagihan['semester1']['biaya']) : '-' }}</span>
                @if ($tagihan['semester1']['persen'] > 0) <span class="text-[11px] font-bold bg-okbg text-ok rounded px-2 py-1">POTONGAN {{ $tagihan['semester1']['persen'] }}%</span>
                @else <span class="text-xs text-muted">Tanpa potongan</span> @endif
            </span>
        </div>
    </div>
    <div class="mt-6 text-right">
        <a href="{{ route('registrasi.index') }}" class="inline-block bg-brand text-white font-bold rounded-xl px-8 py-3 text-sm">LANJUT KE PEMBAYARAN</a>
    </div>
@endif

    <div class="mt-6"><a href="{{ route('mahasiswa.dashboard') }}" class="text-sm text-brand font-semibold">← Kembali ke dashboard</a></div>
</div>
@endsection
