@extends('layouts.pmb')
@section('title', 'Hasil Pemetaan Potensi')

@section('content')
@include('pmb.partials.stepper', ['aktif' => 4])

<div class="bg-white rounded-2xl border border-line p-6">
    <div class="rounded-2xl border border-ok/30 bg-okbg p-5 flex gap-4 items-start">
        <span class="w-12 h-12 rounded-full bg-ok text-white text-xl flex items-center justify-center shrink-0">✓</span>
        <div>
            <h1 class="text-lg font-bold text-ok">Pemetaan Potensi Selesai</h1>
            <p class="text-sm text-ok mt-0.5">Profil Anda tersimpan dan salinannya diteruskan ke Program Studi {{ $prodi->namaProdi ?? '' }} serta Bidang Kemahasiswaan.</p>
        </div>
    </div>

    <p class="text-[11px] font-bold text-muted uppercase tracking-wide mt-6 mb-3">Profil potensi Anda</p>
    <div class="space-y-3">
        @foreach ($skor as $kunci => $nilai)
            <div class="flex items-center gap-3 text-sm">
                <span class="w-44 shrink-0">{{ $aspek[$kunci] }}</span>
                <div class="flex-1 h-3.5 rounded-full bg-page overflow-hidden">
                    <div class="h-full rounded-full {{ $loop->index < 3 ? 'bg-brand' : 'bg-brand2' }}" style="width: {{ $nilai }}%"></div>
                </div>
                <span class="w-8 text-right font-bold">{{ $nilai }}</span>
            </div>
        @endforeach
    </div>

    @if (! empty($rekomendasi['perlu_dikembangkan']))
        <p class="mt-4 text-xs text-muted">Aspek yang masih dapat dikembangkan: <b>{{ $rekomendasi['perlu_dikembangkan']['label'] }}</b> ({{ $rekomendasi['perlu_dikembangkan']['skor'] }}). {{ $rekomendasi['perlu_dikembangkan']['saran'] }}</p>
    @endif

    <p class="text-[11px] font-bold text-muted uppercase tracking-wide mt-6 mb-3">Rekomendasi pengembangan</p>
    <div class="grid md:grid-cols-2 gap-4">
        <div class="rounded-xl border border-brand p-4 bg-panel">
            <p class="text-xs font-bold text-brand uppercase">Jalur akademik</p>
            <ul class="mt-2 space-y-1.5 text-sm">@foreach ($rekomendasi['akademik'] as $r)<li class="flex gap-2"><span class="text-brand">●</span>{{ $r }}</li>@endforeach</ul>
        </div>
        <div class="rounded-xl border border-ok p-4 bg-okbg/50">
            <p class="text-xs font-bold text-ok uppercase">Jalur non-akademik</p>
            <ul class="mt-2 space-y-1.5 text-sm">@foreach ($rekomendasi['non_akademik'] as $r)<li class="flex gap-2"><span class="text-ok">●</span>{{ $r }}</li>@endforeach</ul>
        </div>
    </div>

    <div class="mt-6 text-right">
        <a href="{{ config('pmb.siakad_url') }}" class="inline-block bg-brand text-white font-bold rounded-xl px-8 py-3 text-sm hover:opacity-90">LANJUT KE SIAKAD UNTUK BAYAR SPP</a>
    </div>
</div>
<div class="text-center mt-6">
    <a href="{{ route('mahasiswa.dashboard') }}" class="inline-block bg-brand text-white font-bold rounded-xl px-6 py-3">Kembali ke Dashboard</a>
</div>
<script>
    // Tombol back di halaman hasil langsung ke dashboard
    history.pushState(null, '', location.href);
    window.addEventListener('popstate', () => location.replace(@js(route('mahasiswa.dashboard'))));
</script>
@endsection
