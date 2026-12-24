@extends('layouts.pmb')
@section('title', 'Bukti Penerimaan')

@section('content')
<div class="no-print flex items-center justify-between gap-3 bg-white border border-line rounded-xl px-4 py-3 mb-4">
    <span class="text-sm font-semibold">📄 bukti-penerimaan-{{ $user->nim }}</span>
    <button onclick="window.print()" class="bg-brand text-white text-xs font-bold rounded-lg px-4 py-2">UNDUH / CETAK PDF</button>
</div>

<div class="bg-white border border-line rounded-2xl p-6 md:p-10 max-w-3xl mx-auto">
    <div class="flex items-center gap-4 border-b border-line pb-4">
        <span class="w-14 h-14 rounded-full border-2 border-brand text-brand font-bold flex items-center justify-center">UM</span>
        <div>
            <p class="font-bold">UNIVERSITAS MUHAMMADIYAH PAREPARE</p>
            <p class="text-xs text-muted">Panitia Penerimaan Mahasiswa Baru Tahun Akademik {{ config('pmb.tahun_akademik') }}</p>
        </div>
    </div>

    <h1 class="text-center text-lg font-extrabold text-brand mt-6">BUKTI PENERIMAAN MAHASISWA BARU</h1>
    <p class="text-center text-xs text-muted">Nomor: {{ $user->nomor_bukti }}</p>

    <div class="mx-auto mt-5 max-w-xs rounded-xl border-2 border-brand bg-panel text-center py-3">
        <p class="text-[10px] font-bold text-brand tracking-widest">NOMOR INDUK MAHASISWA</p>
        <p class="text-3xl font-extrabold text-brand">{{ $user->nim }}</p>
    </div>

    <div class="mt-6 flex flex-col-reverse md:flex-row gap-6 justify-between">
        <table class="text-sm">
            @foreach ([
                ['Nama Lengkap', $user->nama_lengkap], ['Asal Sekolah', $asal ?: '-'], ['Program Studi', $prodi->namaProdi ?? '-'],
                ['Fakultas', $prodi->fakultas ?? '-'], ['Jenjang', ['S1' => 'S1 — Sarjana', 'S2' => 'S2 — Magister', 'S3' => 'S3 — Doktor'][$user->jenjang] ?? $user->jenjang],
                ['Jalur Penerimaan', 'Reguler'], ['Sub-jalur Reward', $reward->nama ?? '-'],
                ['Status Registrasi Ulang', $user->status_registrasi === 'dibebaskan' ? 'DIBEBASKAN (gratis registrasi ulang)' : 'LUNAS'],
            ] as [$k, $v])
                <tr><td class="text-muted pr-4 py-1 align-top">{{ $k }}</td><td class="pr-2 py-1 align-top">:</td><td class="font-bold py-1">{{ $v }}</td></tr>
            @endforeach
        </table>
        <div class="text-center shrink-0">
            <div id="qr" class="mx-auto w-28 h-28"></div>
            <p class="text-[10px] text-muted mt-1">Pindai untuk memeriksa keaslian</p>
            <p class="text-xs mt-4">Parepare, {{ $user->registrasi_at->locale('id')->translatedFormat('j F Y') }}</p>
            <p class="text-xs">Ketua Panitia PMB</p>
            <div class="h-12"></div><div class="border-t border-muted w-32 mx-auto"></div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>new QRCode(document.getElementById('qr'), { text: @js($urlVerif), width: 112, height: 112 });</script>
@endpush
@endsection
