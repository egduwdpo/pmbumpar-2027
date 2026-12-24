@extends('layouts.pmb')
@section('title', 'Registrasi Ulang')

@php use App\Services\TagihanService as T; @endphp

@section('content')
@include('pmb.partials.stepper', ['aktif' => 3])

<div class="bg-white rounded-2xl border border-line p-6">
    <h1 class="text-lg font-bold">Menu 3 — Bayar Registrasi Ulang</h1>
    <p class="text-xs text-muted">Tagihan dihitung otomatis dari jenjang yang Anda pilih dan reward yang sudah terverifikasi.</p>

    <div class="mt-4 rounded-xl border-2 border-brand bg-panel px-4 py-3 flex flex-wrap justify-between gap-2 text-sm">
        <span class="font-bold text-brand">Reward terverifikasi: {{ $reward->nama ?? '-' }}</span>
        <span class="text-xs text-brand">{{ $user->programStudiPilihan1->namaProdi ?? '' }} — {{ $user->jenjang }}</span>
    </div>

    <div class="mt-5 rounded-2xl border border-line p-5">
        <div class="flex justify-between text-[11px] font-bold text-muted uppercase tracking-wide border-b border-line pb-2"><span>Rincian tagihan</span><span>Nominal</span></div>

        <div class="flex justify-between items-center py-3 text-sm">
            <span>Biaya formulir pendaftaran</span>
            <span class="flex items-center gap-3">
                @if ($tagihan['formulir']['dibebaskan']) <span class="text-ok text-xs">dibebaskan reward</span>
                @elseif (! $tagihan['formulir']['ditetapkan']) <span class="text-muted text-xs">belum ditetapkan</span> @endif
                <span class="font-bold">{{ T::rupiah($tagihan['formulir']['bayar']) }}</span>
            </span>
        </div>
        <div class="flex justify-between items-center py-3 text-sm bg-page -mx-2 px-2 rounded">
            <span>Biaya registrasi ulang</span>
            <span class="flex items-center gap-3">
                @if ($tagihan['registrasi']['dibebaskan'])
                    <span class="text-ok text-xs">dibebaskan reward</span>
                    <span class="text-muted text-xs line-through">{{ T::rupiah($tagihan['registrasi']['tarif']) }}</span>
                @endif
                <span class="font-bold">{{ T::rupiah($tagihan['registrasi']['bayar']) }}</span>
            </span>
        </div>
        @if ($tagihan['total'] > 0)
        <div class="flex justify-between py-3 text-sm">
            <span>Biaya admin pembayaran</span>
            <span id="nilaiAdmin" class="font-bold"></span>
        </div>
        @endif
        <div class="flex justify-between items-center pt-3 mt-2 border-t border-line font-extrabold text-ok">
            <span class="text-sm">TOTAL YANG HARUS DIBAYAR SEKARANG</span>
            <span id="nilaiTotal">{{ T::rupiah($tagihan['total']) }}</span>
        </div>
    </div>

    @if ($tagihan['semester1']['persen'] > 0 && $tagihan['semester1']['biaya'] !== null)
    <div class="mt-4 rounded-xl bg-panel border border-brand/20 text-brand text-xs px-4 py-3">
        ⓘ Potongan {{ $tagihan['semester1']['persen'] }}% biaya pendidikan semester 1 belum muncul di sini. Potongan itu diteruskan ke sistem keuangan dan akan tampil pada tagihan semester 1 di SIAKAD: {{ T::rupiah($tagihan['semester1']['biaya']) }} menjadi {{ T::rupiah($tagihan['semester1']['bayar']) }}.
    </div>
    @endif

    <div class="mt-6 text-right">
        @if ($tagihan['total'] <= 0)
            <form method="POST" action="{{ route('registrasi.konfirmasi') }}">
                @csrf
                <button class="bg-brand text-white font-bold rounded-xl px-8 py-3 text-sm hover:opacity-90">KONFIRMASI &amp; SELESAIKAN PENDAFTARAN</button>
            </form>
        @else
            @php $aktif = app(\App\Services\PembayaranService::class)->daftarAktif($user, (int) round($tagihan['total'])); @endphp
            <label for="metode" class="block text-xs text-muted mb-1">Metode pembayaran</label>
            <select id="metode" class="border border-line rounded-xl px-3 py-3 text-sm mb-3 w-full sm:w-auto">
                @foreach (config('biaya_admin') as $kode => $m)
                    @php
                        $adm = app(\App\Services\PembayaranService::class)->admin((int) round($tagihan['total']), $kode);
                    @endphp
                    <option value="{{ $kode }}" data-aktif="{{ $aktif[$kode] ?? 0 }}" @selected($kode === array_key_last($aktif)) data-admin="{{ T::rupiah($adm) }}" data-total="{{ T::rupiah($tagihan['total'] + $adm) }}">{{ $m['label'] }}</option>
                @endforeach
            </select>
            <div>
                <button id="btnBayar" class="bg-brand text-white font-bold rounded-xl px-8 py-3 text-sm hover:opacity-90 disabled:opacity-50">BAYAR SEKARANG</button>
            </div>
            <p id="pesanBayar" class="text-xs text-muted mt-2"></p>
        @endif
    </div>
</div>

@if ($tagihan['total'] > 0)
@push('scripts')
<script src="{{ $snapUrl }}" data-client-key="{{ $clientKey }}"></script>
<script>
const btn = document.getElementById('btnBayar'),
      pesan = document.getElementById('pesanBayar'),
      metode = document.getElementById('metode');

// tampilkan admin & total sesuai metode yang dipilih
function tampilTotal() {
    const o = metode.selectedOptions[0];
    document.getElementById('nilaiAdmin').textContent = o.dataset.admin;
    document.getElementById('nilaiTotal').textContent = o.dataset.total;
    tampilTombol();
}

// "Lanjutkan" selama tagihan metode itu belum kedaluwarsa
function tampilTombol() {
    const masih = Number(metode.selectedOptions[0].dataset.aktif) * 1000 > Date.now();
    btn.textContent = masih ? 'LANJUTKAN PEMBAYARAN' : 'BAYAR SEKARANG';
}
function setAktif(daftar) {
    for (const o of metode.options) o.dataset.aktif = daftar[o.value] || 0;
    tampilTombol();
}
metode.addEventListener('change', tampilTotal);
tampilTotal();
setInterval(tampilTombol, 5000);

async function cekStatus(ulang = 0) {
    try {
        const r = await fetch('{{ route('registrasi.status') }}', { headers: { 'Accept': 'application/json' } });
        const d = await r.json();
        if (d.paid) { location.href = d.redirect; return; }
        if (d.aktif) setAktif(d.aktif);
    } catch (e) { /* koneksi putus: coba lagi */ }
    if (ulang < 20) setTimeout(() => cekStatus(ulang + 1), 3000);
    else pesan.textContent = 'Pembayaran belum terkonfirmasi. Jika sudah membayar, jangan bayar lagi. Muat ulang halaman ini beberapa saat lagi.';
}

async function bayar() {
    btn.disabled = true; pesan.textContent = 'Menyiapkan pembayaran...';
    try {
        const r = await fetch('{{ route('registrasi.bayar') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ metode: metode.value })
        });
        const d = await r.json();
        if (!d.success) {
            pesan.textContent = d.message || 'Gagal membuat pembayaran.';
            btn.disabled = false;
            cekStatus(18); // siapa tahu ternyata sudah lunas
            return;
        }
        pesan.textContent = '';
        metode.selectedOptions[0].dataset.aktif = d.expired;
        tampilTombol();
        window.snap.pay(d.snap_token, {
            onSuccess: () => { pesan.textContent = 'Memeriksa pembayaran...'; cekStatus(); },
            onPending: () => { btn.disabled = false; pesan.textContent = 'Menunggu pembayaran Anda. Halaman ini akan berpindah otomatis setelah lunas.'; cekStatus(); },
            onError:   () => { pesan.textContent = 'Pembayaran gagal. Silakan coba lagi.'; btn.disabled = false; },
            onClose:   () => { btn.disabled = false; cekStatus(18); }
        });
    } catch (e) {
        pesan.textContent = 'Terjadi gangguan. Silakan coba lagi.';
        btn.disabled = false;
    }
}
btn.addEventListener('click', () => bayar());
</script>
@endpush
@endif
@endsection