@extends('admin.layouts.app')
@section('title', $u->nama_lengkap)
@section('page-title', 'Detail Pendaftar')

@section('content')
@include('admin.partials.flash')
<div class="flex items-center justify-between gap-3">
    <a href="{{ route('admin.pendaftar.index') }}" class="text-sm text-primary-600">← Kembali</a>
    @if (auth()->user()->bolehHapusPendaftar($u))
        <form method="POST" action="{{ route('admin.pendaftar.destroy', $u->id) }}" data-confirm="Hapus pendaftar {{ $u->nama_lengkap }}{{ $u->nim ? ' (NIM ' . $u->nim . ')' : '' }}? Semua data, berkas, pembayaran, dan hasil pemetaan pendaftar ini akan ikut terhapus." onsubmit="return confirm(this.dataset.confirm)">
            @csrf
            @method('DELETE')
            <input type="hidden" name="redirect_index" value="1">
            <button type="submit" class="px-3.5 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white text-sm font-semibold">Hapus Pendaftar</button>
        </form>
    @endif
</div>
@php $d = $u->dataPokok; @endphp

<div class="grid lg:grid-cols-2 gap-4 mt-3 text-sm">
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-5">
        <p class="text-lg font-bold">{{ $u->nama_lengkap }}</p>
        <p class="text-xs text-gray-500 mb-3">{{ $u->tahap() }}</p>
        <dl class="space-y-1.5">
            @foreach ([
                ['No. registrasi', $u->nomor_registrasi], ['Email', $u->email], ['WhatsApp', $u->no_whatsapp],
                ['Asal ' . ($u->jenjang === 'S1' ? 'sekolah' : 'universitas'), $u->asal_institusi_nama . ($u->asal_institusi_manual ? ' (diketik manual)' : '')],
                ['Jenjang', $u->jenjang], ['Prodi pilihan 1', $u->programStudiPilihan1?->namaProdi], ['Prodi pilihan 2', $u->programStudiPilihan2?->namaProdi],
                ['NIK', $u->nik], ['NISN', $d?->nisn], ['Jenis kelamin', match ($d?->jenis_kelamin) { 'L' => 'Laki-laki', 'P' => 'Perempuan', default => null }], ['Alamat', $d?->alamat],
                ['Ayah', trim(($d?->nama_ayah ?? '-') . ' / ' . ($d?->pekerjaan_ayah ?? '-'))], ['Ibu', trim(($d?->nama_ibu ?? '-') . ' / ' . ($d?->pekerjaan_ibu ?? '-'))], ['HP orang tua', $d?->no_hp_ortu],
                ['Terdaftar', $u->created_at?->format('d M Y H:i')],
            ] as [$k, $v])
                <div class="flex justify-between gap-4"><dt class="text-gray-500 shrink-0">{{ $k }}</dt><dd class="text-right">{{ $v ?: '-' }}</dd></div>
            @endforeach
        </dl>
    </div>

    <div class="space-y-4">
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-5">
            <p class="font-bold mb-2">Reward</p>
            <p>{{ $u->reward?->nama ?? 'Belum mengklaim' }} <span class="text-xs text-gray-500">({{ $u->reward_status ?? '-' }})</span></p>
            @if ($u->reward_id)
                <a href="{{ route('admin.reward.show', $u->id) }}" class="text-primary-600 text-xs font-semibold">Buka halaman verifikasi →</a>
            @endif
            @if ($u->reward_catatan)<p class="text-xs text-red-600 mt-2 whitespace-pre-line">{{ $u->reward_catatan }}</p>@endif
            <ul class="mt-3 space-y-1">
                @foreach ($u->dokumens->whereNotNull('kode') as $dk)
                    <li class="flex justify-between gap-3 text-xs">
                        <a href="{{ route('admin.reward.dokumen', $dk->idDokumen) }}" target="_blank" class="text-primary-600 truncate">{{ $dk->jenisDokumen }}</a>
                        <span class="{{ $dk->status_berkas === 'ditolak' ? 'text-red-600' : ($dk->status_berkas === 'diterima' ? 'text-green-600' : 'text-gray-500') }}">{{ $dk->status_berkas }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-5">
            <p class="font-bold mb-2">Registrasi & NIM</p>
            <p>Status: <b>{{ $u->status_registrasi ?? 'belum' }}</b> · NIM: <b class="font-mono">{{ $u->nim ?? '-' }}</b></p>
            <ul class="mt-2 text-xs space-y-1">
                @forelse ($u->payments as $p)
                    <li class="flex justify-between"><span>{{ $p->order_id }}</span><span>Rp{{ number_format($p->jumlah, 0, ',', '.') }} · {{ $p->status_transaksi }}</span></li>
                @empty
                    <li class="text-gray-400">Tidak ada transaksi (registrasi dibebaskan atau belum sampai tahap ini).</li>
                @endforelse
            </ul>
        </div>

        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-5">
            <p class="font-bold mb-2">Pemetaan potensi</p>
            @if ($u->pemetaan && $u->pemetaan->status === 'selesai')
                <ul class="text-xs space-y-1">
                    @foreach (collect($u->pemetaan->skor)->sortDesc() as $k => $v)
                        <li class="flex justify-between"><span>{{ $aspek[$k] ?? $k }}</span><b>{{ $v ?? '-' }}</b></li>
                    @endforeach
                </ul>
            @else
                <p class="text-xs text-gray-400">Belum selesai.</p>
            @endif
        </div>
    </div>
</div>
@endsection
