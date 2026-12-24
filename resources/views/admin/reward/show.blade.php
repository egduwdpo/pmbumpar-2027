@extends('admin.layouts.app')

@section('title', 'Periksa Berkas Reward')
@section('page-title', 'Periksa Berkas Reward')

@section('content')
@include('admin.partials.flash')
@php $menunggu = $u->reward_status === 'menunggu_verifikasi'; @endphp


<a href="{{ route('admin.reward.index') }}" class="text-sm text-indigo-600">← Kembali ke antrean</a>

<div class="grid lg:grid-cols-3 gap-5 mt-3">
    <div class="lg:col-span-1 space-y-4">
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-5 text-sm">
            <p class="text-xs font-bold text-gray-400 uppercase">Pendaftar</p>
            <p class="text-lg font-bold mt-1">{{ $u->nama_lengkap }}</p>
            <dl class="mt-3 space-y-1.5">
                <div class="flex justify-between"><dt class="text-gray-500">No. registrasi</dt><dd>{{ $u->nomor_registrasi }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">WhatsApp</dt><dd>{{ $u->no_whatsapp }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Asal</dt><dd class="text-right">{{ $u->asal_institusi_nama }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Jenjang / prodi</dt><dd>{{ $u->jenjang }} · {{ $prodi->namaProdi ?? $u->pilihan_1 }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">NIK</dt><dd>{{ $u->nik }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">NISN</dt><dd>{{ $registrasi->nisn ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Alamat</dt><dd class="text-right">{{ $registrasi->alamat ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-500">Orang tua</dt><dd class="text-right">{{ $registrasi->nama_ayah ?? '-' }} / {{ $registrasi->nama_ibu ?? '-' }}</dd></div>
            </dl>
        </div>
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-5 text-sm">
            <p class="text-xs font-bold text-gray-400 uppercase">Reward yang diklaim</p>
            <p class="font-bold mt-1">{{ $u->reward->nama }}</p>
            <p class="text-xs text-gray-500">{{ $u->reward->sasaran }}</p>
            <div class="flex flex-wrap gap-1.5 mt-3">
                @foreach ($u->reward->apresiasiLabels() as $a)<span class="text-[11px] bg-green-50 text-green-700 rounded px-2 py-0.5 font-semibold">{{ $a }}</span>@endforeach
            </div>
            <p class="text-xs text-gray-500 mt-3">Nilai manfaat: <b>Rp{{ number_format($nilai, 0, ',', '.') }}</b></p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.reward.putuskan', $u) }}" class="lg:col-span-2 bg-white rounded-2xl shadow-lg border border-gray-100 p-5">
        @csrf
        <p class="text-xs font-bold text-gray-400 uppercase mb-3">Berkas ({{ $dokumen->count() }})</p>

        <div class="space-y-3">
            @foreach ($dokumen as $d)
                @php
                    // Tentukan tulisan tombol dari jenis dokumen
                    $jenis = strtolower($d->jenisDokumen);
                    if ($d->kategori === 'reward')              $label = 'Lihat Reward';
                    elseif (str_contains($jenis, 'ijazah'))     $label = 'Lihat Ijazah';
                    elseif (str_contains($jenis, 'rapor'))      $label = 'Lihat Rapor';
                    elseif (str_contains($jenis, 'ktp'))        $label = 'Lihat KTP & KK';
                    else                                        $label = 'Lihat Berkas';
                @endphp

                <div class="rounded-lg border border-gray-200 p-3">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="font-semibold text-sm">{{ $d->jenisDokumen }}
                                @if ($d->kategori === 'reward')<span class="ml-1 text-[10px] bg-amber-100 text-amber-700 rounded px-1.5 py-0.5">khusus reward</span>@endif</p>
                            <p class="text-xs text-gray-500">{{ $d->namaFile }}</p>
                        </div>

                        <div class="flex items-center gap-4 ml-auto">
                            <a href="{{ route('admin.reward.dokumen', $d->idDokumen) }}" target="_blank"
                                class="w-32 text-center whitespace-nowrap px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm">{{ $label }}</a>

                            @if ($menunggu)
                                {{-- Toggle mati = "ditolak" (dari input hidden), toggle hidup = "diterima" --}}
                                <input type="hidden" name="status[{{ $d->idDokumen }}]" value="ditolak">
                                <label class="flex flex-col items-center gap-1 w-20 cursor-pointer">
                                    <input type="checkbox" name="status[{{ $d->idDokumen }}]" value="diterima" class="sr-only peer"
                                           @checked(old("status.{$d->idDokumen}", 'diterima') === 'diterima')>

                                    <span class="text-xs font-bold text-green-600 peer-checked:block hidden">Diterima</span>
                                    <span class="text-xs font-bold text-red-600 peer-checked:hidden">Ditolak</span>

                                    <span class="relative h-6 w-11 rounded-full bg-red-600 peer-checked:bg-green-600 transition-colors
                                                 peer-focus-visible:ring-2 peer-focus-visible:ring-blue-500 peer-focus-visible:ring-offset-2
                                                 after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white
                                                 after:transition-transform peer-checked:after:translate-x-5"></span>
                                </label>
                            @else
                                <span class="text-xs font-bold {{ $d->status_berkas === 'ditolak' ? 'text-red-600' : 'text-green-600' }}">{{ strtoupper($d->status_berkas) }}</span>
                            @endif
                        </div>
                    </div>

                    @if ($menunggu)
                        <input name="catatan[{{ $d->idDokumen }}]" value="{{ old("catatan.{$d->idDokumen}") }}" placeholder="Catatan perbaikan (wajib bila ditolak: sebutkan apa yang kurang)"
                               class="mt-2 w-full rounded-lg border border-gray-200 px-3 py-1.5 text-sm">
                    @elseif ($d->catatanVerifikasi)
                        <p class="text-xs text-red-600 mt-1">{{ $d->catatanVerifikasi }}</p>
                    @endif
                </div>
            @endforeach
        </div>

        @if ($menunggu)
            @if ($u->reward->manual_approval)
                <div class="mt-4">
                    <label class="text-xs font-bold text-gray-500 uppercase">Potongan khusus biaya pendidikan semester 1 (%) — reward ditentukan panitia</label>
                    <input type="number" min="0" max="100" name="potongan_khusus" value="{{ old('potongan_khusus', $u->reward_potongan_override) }}" class="mt-1 w-32 rounded-lg border border-gray-200 px-3 py-1.5 text-sm" placeholder="mis. 25">
                </div>
            @endif

            <div class="mt-5 flex flex-wrap gap-3 justify-end">
                <button name="keputusan" value="tidak_terverifikasi" class="px-5 py-2.5 rounded-lg bg-red-600 text-white font-semibold text-sm">Tidak terverifikasi (kirim catatan)</button>
                <button name="keputusan" value="terverifikasi" class="px-5 py-2.5 rounded-lg bg-green-600 text-white font-semibold text-sm"
                        onclick="return confirm('Reward akan terkunci dan tidak dapat diganti. Lanjutkan?')">Terverifikasi</button>
            </div>
        @else
            <p class="mt-4 text-sm text-gray-500">Status: <b>{{ $u->reward_status }}</b>{{ $u->reward_diverifikasi_at ? ' · ' . $u->reward_diverifikasi_at->format('d M Y H:i') : '' }}</p>
        @endif
    </form>
</div>
@endsection
