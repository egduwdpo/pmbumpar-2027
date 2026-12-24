@extends('layouts.pmb')
@section('title', 'NIM Terbit')

@section('content')
@include('pmb.partials.stepper', ['aktif' => 4])

<div class="bg-white rounded-2xl border border-line p-6 md:p-8 text-center">
    <div class="mx-auto w-16 h-16 rounded-full bg-ok text-white text-3xl flex items-center justify-center">✓</div>
    <h1 class="text-2xl font-bold mt-4">Selamat, Anda Resmi Menjadi Mahasiswa UMPAR</h1>
    <p class="text-sm text-muted mt-1">Registrasi ulang sudah tuntas dan NIM Anda telah terbit.</p>

    <div class="mt-6 mx-auto max-w-md rounded-2xl bg-brand text-white py-6">
        <p class="text-[11px] font-bold tracking-widest text-white/80">NOMOR INDUK MAHASISWA</p>
        <p class="text-4xl font-extrabold mt-1 tracking-wide">{{ $user->nim }}</p>
    </div>

    <dl class="mt-6 grid grid-cols-2 gap-x-6 gap-y-3 text-left text-sm max-w-xl mx-auto">
        @foreach ([
            ['Nama', $user->nama_lengkap], ['Program Studi', $prodi->namaProdi ?? '-'],
            ['Fakultas', $prodi->fakultas ?? '-'], ['Jenjang', ['S1' => 'S1 — Sarjana', 'S2' => 'S2 — Magister', 'S3' => 'S3 — Doktor'][$user->jenjang] ?? $user->jenjang],
            ['Jalur', 'Reguler'], ['Sub-jalur reward', $reward->nama ?? '-'],
            ['Status registrasi', strtoupper($user->status_registrasi)], ['Tahun Akademik', config('pmb.tahun_akademik')],
        ] as [$k, $v])
            <div><dt class="text-xs text-muted">{{ $k }}</dt><dd class="font-bold">{{ $v }}</dd></div>
        @endforeach
    </dl>

    <div class="mt-6 rounded-xl bg-panel border border-brand/20 text-brand text-xs px-4 py-3 max-w-xl mx-auto text-left">
        Satu langkah lagi: Menu 4 Pemetaan Potensi sudah terbuka. Hasilnya dipakai program studi dan Bidang Kemahasiswaan untuk menyiapkan pendampingan yang sesuai bagi Anda.
    </div>

    <div class="mt-6 flex flex-col sm:flex-row gap-3 justify-center">
        <a href="{{ route('registrasi.bukti') }}" target="_blank" class="bg-brand text-white font-bold rounded-xl px-8 py-3 text-sm">UNDUH BUKTI PENERIMAAN</a>
        <a href="{{ route('pemetaan.index') }}" class="border-2 border-brand text-brand font-bold rounded-xl px-8 py-3 text-sm">KERJAKAN PEMETAAN POTENSI</a>
    </div>
</div>
@endsection
