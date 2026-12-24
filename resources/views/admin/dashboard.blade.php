@extends('admin.layouts.app')
@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@section('content')
@include('admin.partials.flash')
@php
    $kartu = [
        ['Total Akun Pendaftar', $stat['total'], $stat['aktif'] . ' sudah aktivasi', 'from-blue-500 to-blue-600', 'shadow-blue-500/30', 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', 'admin.pendaftar.index', []],
        ['Menunggu Verifikasi', $stat['menunggu'], 'berkas reward diperiksa 1 × 24 jam', 'from-amber-500 to-orange-600', 'shadow-amber-500/30', 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'admin.reward.index', []],
        ['Perlu Perbaikan', $stat['ditolak'], 'menunggu pendaftar mengirim ulang', 'from-rose-500 to-red-600', 'shadow-rose-500/30', 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z', 'admin.pendaftar.index', ['tahap' => 'ditolak']],
        ['Terverifikasi', $stat['terverifikasi'], 'belum menyelesaikan registrasi', 'from-teal-500 to-emerald-600', 'shadow-emerald-500/30', 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', 'admin.pendaftar.index', ['tahap' => 'terverifikasi']],
        ['NIM Terbit', $stat['nim'], $stat['pemetaan'] . ' sudah isi pemetaan potensi', 'from-indigo-500 to-purple-600', 'shadow-indigo-500/30', 'M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2', 'admin.pendaftar.index', ['tahap' => 'nim']],
        ['Pendapatan Registrasi', 'Rp' . number_format($pendapatan, 0, ',', '.'), 'transaksi lunas via Midtrans', 'from-green-500 to-green-600', 'shadow-green-500/30', 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'admin.pembayaran', []],
    ];
    $grafik = [
        ['regionChart', 'Statistik Asal Daerah (Semua Pendaftar)', $regionStats, 'M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7', 'pendaftar'],
        ['genderChart', 'Statistik Jenis Kelamin (Semua Pendaftar)', $genderStats, 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z', 'pendaftar'],
        ['prodiChart1', 'Program Studi Pilihan 1', $prodiStats, 'M12 14l9-5-9-5-9 5 9 5z', 'pendaftar'],
        ['prodiChart2', 'Program Studi Pilihan 2', $prodiStats2, 'M12 14l9-5-9-5-9 5 9 5z', 'pendaftar'],
        ['fakultasChart', 'Fakultas (Pilihan 1)', $fakultasStats, 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4', 'pendaftar'],
        ['rewardChart', 'Reward yang Paling Banyak Diklaim', $rewardStats, 'M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7', 'pendaftar'],
        ['asalChart', 'Asal Sekolah / Universitas (10 Teratas)', $asalStats, 'M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z', 'pendaftar'],
        ['mahasiswaProdiChart', 'Mahasiswa ber-NIM per Program Studi', $mahasiswaPerProdi, 'M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0', 'mahasiswa'],
        ['mahasiswaRegionChart', 'Asal Daerah (Mahasiswa ber-NIM)', $mahasiswaRegionStats, 'M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7', 'mahasiswa'],
        ['mahasiswaGenderChart', 'Jenis Kelamin (Mahasiswa ber-NIM)', $mahasiswaGenderStats, 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z', 'mahasiswa'],
    ];
@endphp

<div class="space-y-6">

    {{-- Banner --}}
    <div class="bg-gradient-to-r from-blue-600 to-blue-700 rounded-2xl shadow-lg p-6 sm:p-8 text-white border border-blue-500/20 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl sm:text-3xl font-bold mb-2">Selamat Datang, {{ auth()->user()->nama_lengkap }}!</h2>
            <p class="text-blue-100 text-sm sm:text-base">Pantau statistik pendaftar PMB {{ config('pmb.tahun_akademik') }} dan kelola proses penerimaan dengan mudah.</p>
        </div>
        <a href="{{ route('admin.pengaturan.index') }}" class="inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-bold {{ $pendaftaranDibuka ? 'bg-white/15 hover:bg-white/25' : 'bg-red-500 hover:bg-red-600' }} transition-colors">
            @if ($pendaftaranDibuka)
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                Pendaftaran DIBUKA
            @else
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                Pendaftaran DITUTUP
            @endif
        </a>
    </div>

    @if ($terlama)
        @php $lewat = $terlama->copy()->addHours(config('pmb.verifikasi_jam'))->isPast(); @endphp
        <a href="{{ route('admin.reward.index') }}" class="block rounded-2xl px-5 py-4 text-sm font-medium border shadow-sm {{ $lewat ? 'bg-red-50 border-red-200 text-red-700' : 'bg-amber-50 border-amber-200 text-amber-800' }}">
            Berkas terlama menunggu verifikasi sejak {{ $terlama->format('d M Y H:i') }}
            {{ $lewat ? '— sudah melewati batas ' . config('pmb.verifikasi_jam') . ' jam!' : '(batas ' . config('pmb.verifikasi_jam') . ' jam)' }}
        </a>
    @endif

    {{-- Kartu statistik --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($kartu as [$judul, $nilai, $ket, $grad, $bayang, $ikon, $rute, $query])
            <a href="{{ route($rute, $query) }}" class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100 hover:shadow-xl transition-all duration-200 group block">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br {{ $grad }} flex items-center justify-center shadow-lg {{ $bayang }} group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $ikon }}"/></svg>
                    </div>
                </div>
                <h3 class="text-gray-600 text-sm font-medium mb-1">{{ $judul }}</h3>
                <p class="text-3xl sm:text-4xl font-bold text-gray-900 mb-2">{{ is_numeric($nilai) ? number_format($nilai) : $nilai }}</p>
                <p class="text-xs text-gray-500">{{ $ket }}</p>
            </a>
        @endforeach
    </div>

    {{-- Grafik --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        @foreach ($grafik as [$id, $judul, $data, $ikon, $jenis])
            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-100">
                <div class="{{ $jenis === 'mahasiswa' ? 'bg-emerald-500' : 'bg-blue-500' }} px-8 py-6 flex items-center gap-4">
                    <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="{{ $ikon }}"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-white leading-snug">{{ $judul }}</h3>
                </div>
                <div class="p-8">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
                        <div class="flex justify-center"><div class="w-full max-w-xs"><canvas id="{{ $id }}" class="max-h-72"></canvas></div></div>
                        <div id="{{ $id }}Legend" class="space-y-2 max-h-72 overflow-y-auto pr-2"></div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
<script>
const DATA = {
@foreach ($grafik as [$id, $judul, $data, $ikon, $jenis])
    '{{ $id }}': { data: @json($data), mahasiswa: {{ $jenis === 'mahasiswa' ? 'true' : 'false' }} },
@endforeach
};
const palet = ['#6366f1','#8b5cf6','#ec4899','#f43f5e','#f97316','#f59e0b','#84cc16','#22c55e','#14b8a6','#06b6d4','#3b82f6','#a855f7','#d946ef','#0ea5e9','#10b981'];
const paletHijau = ['#10b981','#34d399','#6ee7b7','#a7f3d0','#059669','#047857','#065f46','#064e3b'];
const paletGender = ['#6366f1','#ec4899','#cbd5e0'];

function buatGrafik(id, info) {
    const legend = document.getElementById(id + 'Legend');
    const label = Object.keys(info.data), nilai = Object.values(info.data);
    if (!label.length) { legend.innerHTML = '<p class="text-sm text-gray-400 text-center py-8">Belum ada data</p>'; return; }

    const warna = id.toLowerCase().includes('gender') ? paletGender : (info.mahasiswa ? paletHijau : palet);
    const total = nilai.reduce((a, b) => a + b, 0);

    new Chart(document.getElementById(id).getContext('2d'), {
        type: 'doughnut',
        data: { labels: label, datasets: [{ data: nilai, backgroundColor: label.map((_, i) => warna[i % warna.length]), borderWidth: 0, hoverOffset: 12 }] },
        options: { responsive: true, maintainAspectRatio: true, cutout: '72%', plugins: { legend: { display: false }, tooltip: {
            backgroundColor: 'rgba(17,24,39,0.95)', padding: 14, cornerRadius: 12, displayColors: false,
            callbacks: { label: c => c.label + ': ' + c.parsed + ' (' + (total ? (c.parsed / total * 100).toFixed(1) : 0) + '%)' } } } }
    });

    legend.innerHTML = label.map((l, i) => `
        <div class="flex items-center justify-between p-3 rounded-xl hover:bg-gray-50 transition-colors">
            <div class="flex items-center gap-3 min-w-0"><span class="w-3 h-3 rounded-md shrink-0" style="background:${warna[i % warna.length]}"></span><span class="text-sm text-gray-700 truncate">${l}</span></div>
            <div class="flex items-baseline gap-2 ml-2"><strong class="text-gray-900">${nilai[i]}</strong><span class="text-xs text-gray-400">${total ? (nilai[i] / total * 100).toFixed(1) + '%' : ''}</span></div>
        </div>`).join('');
}
document.addEventListener('DOMContentLoaded', () => Object.entries(DATA).forEach(([id, info]) => buatGrafik(id, info)));
</script>
@endpush
