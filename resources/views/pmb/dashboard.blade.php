@extends('layouts.pmb')
@section('title', 'Dashboard Pendaftar')

@section('content')
@include('pmb.partials.stepper', ['aktif' => $aktif ?? 1])

@if ($guidebook)
{{-- Panel tetap (SOP I.1) --}}
<div class="rounded-2xl border-2 border-brand bg-panel p-5 flex flex-col md:flex-row md:items-center gap-4">
    <div class="w-10 h-14 bg-brand rounded-md hidden md:block shrink-0"></div>
    <div class="flex-1">
        <h2 class="font-bold text-brand">Baca dulu Guidebook PMB UMPAR 2027</h2>
        <p class="text-xs text-brand/80 mt-1">Di dalamnya ada profil lengkap setiap program studi, ke mana alumninya bekerja, serta daftar seluruh reward beserta dokumen yang perlu Anda siapkan. Membacanya lebih dahulu membuat pengisian Menu 1 dan Menu 2 berjalan lebih cepat, karena Anda sudah tahu reward mana yang paling sesuai dengan keadaan Anda dan berkas apa saja yang harus disiapkan.</p>
        <p class="text-xs text-muted mt-1">Perlu sekitar 10 menit membaca. Dapat diunduh dan dibuka kembali kapan saja.</p>
    </div>
    <div class="flex md:flex-col gap-2 shrink-0">
        <a href="{{ route('guidebook.show', ['dari' => 'panel']) }}" class="text-center bg-brand text-white text-xs font-bold rounded-lg px-4 py-2.5">BUKA GUIDEBOOK ({{ strtoupper($guidebook->ekstensi) }})</a>
        <a href="{{ route('guidebook.show', ['dari' => 'reward']) }}#reward" class="text-center border-2 border-brand text-brand text-xs font-bold rounded-lg px-4 py-2">LIHAT DAFTAR REWARD</a>
    </div>
</div>
@endif

<h2 class="text-lg font-bold mt-6">Dashboard Pendaftar</h2>
<p class="text-xs text-muted mb-4">Selesaikan menu secara berurutan. Menu berikutnya terbuka setelah menu sebelumnya tuntas.</p>

<div class="grid md:grid-cols-2 gap-4">
    @foreach ($menus as $n => $m)
        @php
            $statusReward = [
                'belum_diunggah' => 'Berkas belum dikirim',
                'menunggu_verifikasi' => 'Menunggu verifikasi',
                'tidak_terverifikasi' => 'Perlu perbaikan berkas',
                'terverifikasi' => 'Terverifikasi',
            ];
            $ringkas = match ($n) {
                1 => $m['selesai'] ? (($user->programStudiPilihan1->namaProdi ?? $user->pilihan_1) . ' — ' . $user->jenjang) : null,
                2 => $user->reward ? ($user->reward->nama . ' · ' . ($statusReward[$user->reward_status] ?? '')) : null,
                3 => $m['selesai'] ? ('NIM ' . $user->nim) : null,
                4 => $m['selesai'] ? 'Hasil pemetaan tersedia' : null,
            };
            $aktifIni = $m['terbuka'] && ! $m['selesai'];
        @endphp
        <div class="rounded-2xl p-5 bg-white border-2 {{ $m['selesai'] ? 'border-ok' : ($aktifIni ? 'border-brand' : 'border-line opacity-70') }}">
            <div class="flex items-start gap-3">
                <span class="w-9 h-9 rounded-full flex items-center justify-center text-sm font-bold shrink-0
                    {{ $m['selesai'] ? 'bg-ok text-white' : ($aktifIni ? 'bg-brand text-white' : 'bg-line text-muted') }}">
                    {{ $m['selesai'] ? '✓' : ($m['terbuka'] ? $n : '🔒') }}
                </span>
                <div class="flex-1">
                    <h3 class="font-bold {{ $aktifIni ? 'text-brand' : '' }}">Menu {{ $n }} — {{ $m['judul'] }}</h3>
                    <p class="text-xs text-muted mt-1">{{ $m['deskripsi'] }}</p>
                    @if ($ringkas)
                        <span class="inline-block mt-2 text-xs font-semibold px-2.5 py-1 rounded-md {{ $m['selesai'] ? 'bg-okbg text-ok' : 'bg-panel text-brand' }}">{{ $ringkas }}</span>
                    @endif
                </div>
                @if ($m['terbuka'])
                    <a href="{{ route($m['route']) }}" class="shrink-0 text-xs font-bold rounded-lg px-4 py-2 {{ $aktifIni ? 'bg-brand text-white' : 'border border-line text-ink hover:bg-page' }}">
                        {{ $m['selesai'] ? 'LIHAT' : 'BUKA' }}
                    </a>
                @else
                    <span class="shrink-0 text-[11px] font-semibold px-2.5 py-1 rounded-md bg-page text-muted">Terkunci</span>
                @endif
            </div>
        </div>
    @endforeach
</div>

@if ($user->menu3Selesai())
<div class="mt-4 rounded-xl bg-warnbg border border-amber-200 text-warn text-sm px-4 py-3">
    Biaya kuliah semester 1 dibayar melalui <a href="{{ config('pmb.siakad_url') }}" class="font-bold underline">SIAKAD</a> menggunakan NIM {{ $user->nim }}.
</div>
@elseif ($guidebook && $sudahBaca)
<div class="mt-4 rounded-xl bg-warnbg border border-amber-200 text-warn text-sm px-4 py-3">Guidebook sudah Anda buka. Berkas yang perlu disiapkan ada di Bagian 3.</div>
@endif

@if ($tampilPopup)
{{-- Pop-up pertama kali masuk dashboard (SOP I.2): tampil sekali, dapat ditutup --}}
<div x-data="{ buka: true, nanti() { this.buka = false; fetch('{{ route('guidebook.nanti') }}', { method: 'POST', headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'Accept': 'application/json' } }).catch(() => {}); } }"
     x-show="buka" x-cloak @keydown.escape.window="nanti()" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
    <div class="bg-white rounded-2xl max-w-md w-full overflow-hidden shadow-xl">
        <div class="h-2 bg-brand"></div>
        <div class="p-6 text-center">
            <h3 class="text-xl font-bold">Sebentar, siapkan dulu berkasnya</h3>
            <p class="text-sm text-muted mt-3">Sebelum memilih program studi dan mengklaim reward, luangkan sekitar 10 menit membaca Guidebook PMB UMPAR 2027. Di sana Anda akan tahu reward mana yang paling menguntungkan bagi keadaan Anda dan dokumen apa saja yang perlu disiapkan, sehingga pendaftaran tidak terhenti di tengah jalan hanya karena berkas belum lengkap.</p>
            <a href="{{ route('guidebook.baca') }}" class="mt-5 block bg-brand text-white font-bold rounded-xl py-3">BACA SEKARANG</a>
            <button type="button" @click="nanti()" class="mt-3 text-sm text-muted hover:text-ink">Nanti saja</button>
        </div>
    </div>
</div>
@endif
@endsection
