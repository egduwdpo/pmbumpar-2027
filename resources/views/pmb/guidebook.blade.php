@extends('layouts.pmb')
@section('title', 'Guidebook')

@section('content')
@if ($guidebook)
<div class="flex flex-wrap items-center justify-between gap-3 bg-white border border-line rounded-xl px-4 py-3 mb-4">
    <span class="text-sm font-semibold truncate">📕 {{ $guidebook->judul }}
        <span class="text-xs font-normal text-muted">· {{ strtoupper($guidebook->ekstensi) }} · {{ $guidebook->ukuranBaca() }}</span></span>
    <span class="flex gap-2">
        @if ($guidebook->adalahPdf())
            <a href="{{ route('guidebook.berkas') }}" target="_blank" rel="noopener" class="border-2 border-brand text-brand text-xs font-bold rounded-lg px-4 py-2">BUKA DI TAB BARU</a>
        @endif
        <a href="{{ route('guidebook.unduh') }}" class="bg-brand text-white text-xs font-bold rounded-lg px-4 py-2">UNDUH</a>
    </span>
</div>

@if ($guidebook->adalahPdf())
    <div class="bg-white border border-line rounded-2xl overflow-hidden mb-6 hidden md:block">
        <iframe src="{{ route('guidebook.berkas') }}" class="w-full" style="height: 72vh" title="{{ $guidebook->judul }}"></iframe>
    </div>
    <p class="md:hidden text-sm text-muted mb-6">Di ponsel, ketuk <b>Buka di tab baru</b> untuk membaca guidebook.</p>
@else
    <div class="bg-white border border-line rounded-2xl p-6 mb-6 text-center">
        <p class="font-semibold">Guidebook tersedia dalam format {{ strtoupper($guidebook->ekstensi) }}.</p>
        <p class="text-sm text-muted mt-1">Unduh berkasnya untuk membaca, lalu kembali ke daftar reward di bawah bila perlu.</p>
        <a href="{{ route('guidebook.unduh') }}" class="inline-block mt-4 bg-brand text-white font-bold rounded-xl px-6 py-2.5 text-sm">UNDUH GUIDEBOOK</a>
    </div>
@endif
@else
<div class="bg-white border border-line rounded-xl px-4 py-3 mb-4 text-sm text-muted">Guidebook belum diterbitkan. Daftar reward tetap dapat dilihat di bawah.</div>
@endif

<div id="reward" class="bg-white border border-line rounded-2xl p-6">
    <p class="text-[11px] font-bold text-brand uppercase tracking-wide">Bagian 3 — Daftar Reward Jenjang {{ $jenjang }}</p>

    <div class="flex gap-2 mt-3">
        @foreach (config('pmb.jenjang') as $j)
            <a href="{{ route('guidebook.show', ['jenjang' => $j, 'dari' => 'reward']) }}#reward"
               class="px-4 py-1.5 rounded-lg text-sm font-semibold border {{ $j === $jenjang ? 'bg-brand text-white border-brand' : 'border-line text-muted' }}">{{ $j }}</a>
        @endforeach
    </div>

    <div class="mt-5 space-y-5">
        @foreach ($rewards as $r)
            <section class="border-t border-line pt-4 first:border-t-0 first:pt-0">
                <h3 class="font-bold text-lg">{{ $r->nama }}</h3>
                <p class="text-[11px] font-bold text-muted uppercase mt-2">Siapa yang berhak</p>
                <p class="text-sm">{{ $r->sasaran }}</p>

                <p class="text-[11px] font-bold text-muted uppercase mt-3">Dokumen yang perlu disiapkan</p>
                <ul class="text-sm mt-1 space-y-1">
                    @foreach (\App\Models\Reward::dokumenUmum($jenjang) as $d)
                        <li class="flex gap-2"><span class="text-brand">●</span>{{ $d['label'] }}</li>
                    @endforeach
                    @foreach ($r->dokumenKhusus() as $d)
                        <li class="flex gap-2"><span class="text-amber-600">●</span>{{ $d['label'] }}
                            <span class="text-[10px] font-bold text-amber-700 bg-amber-100 rounded px-1.5 py-0.5 self-center">khusus reward</span></li>
                    @endforeach
                </ul>

                <p class="text-[11px] font-bold text-muted uppercase mt-3">Apresiasi yang diperoleh</p>
                <div class="flex flex-wrap gap-2 mt-1">
                    @foreach ($r->apresiasiLabels() as $a)
                        <span class="text-xs font-semibold bg-okbg text-ok rounded-md px-2.5 py-1">{{ $a }}</span>
                    @endforeach
                </div>
                @if ($r->bintang)
                    <p class="text-[11px] text-muted mt-1">* ketentuan rinci ditetapkan panitia.</p>
                @endif
            </section>
        @endforeach
    </div>
</div>

<div class="h-14 sm:h-16 no-print"></div>
<div class="fixed bottom-4 sm:bottom-5 inset-x-0 px-4 z-40 pointer-events-none no-print">
    <div class="max-w-4xl mx-auto flex justify-end">
        <a href="{{ route('mahasiswa.dashboard') }}" class="pointer-events-auto inline-flex items-center bg-brand text-white font-bold text-xs sm:text-sm rounded-full sm:rounded-xl px-4 py-2.5 sm:px-6 sm:py-3 shadow-lg hover:opacity-95 transition">KEMBALI KE DASHBOARD</a>
    </div>
</div>
@endsection
