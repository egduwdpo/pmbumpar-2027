@extends('layouts.pmb')
@section('title', 'Pemetaan Potensi')

@section('content')
@include('pmb.partials.stepper', ['aktif' => 4])

<div class="bg-white rounded-2xl border border-line p-6">
    <h1 class="text-lg font-bold">Menu 4 — Pemetaan Potensi</h1>
    <p class="text-xs text-muted">Bacalah ketentuan berikut sebelum memulai.</p>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mt-4 text-center">
        @foreach ([[$jumlah, 'Pernyataan'], [$menit, 'Menit'], [count($aspek), 'Aspek'], ['✓', 'Hasil seketika']] as [$angka, $label])
            <div class="rounded-xl border border-line py-4"><p class="text-2xl font-extrabold text-brand">{{ $angka }}</p><p class="text-xs text-muted">{{ $label }}</p></div>
        @endforeach
    </div>

    <div class="mt-5 rounded-xl border border-ok/30 bg-okbg p-4 flex gap-3">
        <span class="w-9 h-9 rounded-full bg-ok text-white flex items-center justify-center shrink-0">✓</span>
        <div>
            <p class="font-bold text-ok">Ini bukan ujian</p>
            <p class="text-sm text-ok mt-0.5">Status Anda sebagai mahasiswa UMPAR sudah sah dan tidak bergantung pada hasil ini. Jawablah apa adanya, karena hasilnya dipakai untuk menyiapkan pendampingan yang sesuai.</p>
        </div>
    </div>

    <p class="text-[11px] font-bold text-muted uppercase tracking-wide mt-5">Aspek yang dipetakan</p>
    <ul class="mt-2 grid md:grid-cols-2 gap-x-6 gap-y-1 text-sm">
        @foreach ($aspek as $label)<li class="flex gap-2"><span class="text-brand">●</span>{{ $label }}</li>@endforeach
    </ul>

    <form method="POST" action="{{ route('pemetaan.mulai') }}" class="mt-6">
        @csrf
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="jujur" value="1" class="accent-brand" required> Saya akan menjawab sesuai keadaan saya yang sebenarnya
        </label>
        <div class="flex justify-between mt-5">
            <a href="{{ route('mahasiswa.dashboard') }}" class="border-2 border-line text-muted font-bold rounded-xl px-6 py-3 text-sm">KEMBALI</a>
            <button class="bg-brand text-white font-bold rounded-xl px-8 py-3 text-sm hover:opacity-90">{{ $berjalan ? 'LANJUTKAN PEMETAAN' : 'MULAI PEMETAAN' }}</button>
        </div>
    </form>
</div>
@endsection
