@extends('admin.layouts.app')
@section('title', 'Pengaturan')
@section('page-title', 'Pengaturan PMB')

@section('content')
@include('admin.partials.flash')
<div x-data="{ tab: 'pendaftaran' }">
    <div class="flex flex-wrap gap-2 mb-4">
        @foreach (['pendaftaran' => 'Status pendaftaran', 'tarif' => 'Tarif jenjang', 'reward' => 'Matriks reward', 'antrean' => 'Sekolah manual (' . $antrean->count() . ')'] as $k => $l)
            <button type="button" @click="tab = '{{ $k }}'" :class="tab === '{{ $k }}' ? 'bg-primary-600 text-white' : 'bg-white border border-gray-200 text-gray-600'" class="px-4 py-2 rounded-lg text-sm font-semibold">{{ $l }}</button>
        @endforeach
    </div>

    {{-- 0. STATUS PENDAFTARAN --}}
    <div x-show="tab === 'pendaftaran'" class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
        <div class="flex flex-wrap items-center justify-between gap-5">
            <div class="flex items-start gap-4 max-w-2xl">
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center shrink-0 {{ $pendaftaranDibuka ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        @if ($pendaftaranDibuka)<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/>
                        @else<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>@endif
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Pendaftaran {{ $pendaftaranDibuka ? 'sedang DIBUKA' : 'sedang DITUTUP' }}</h3>
                    <p class="text-sm text-gray-600 mt-1">
                        Bila ditutup, tidak ada akun baru yang dapat dibuat: tombol Daftar di halaman utama menampilkan pop-up
                        "Pendaftaran Telah Ditutup". Pendaftar yang sudah punya akun tetap dapat masuk dan melanjutkan prosesnya.
                    </p>
                    @unless ($bolehUbahSaklar)
                        <p class="text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2 mt-3">Hanya akun <b>super-admin</b> yang dapat mengubah pengaturan ini.</p>
                    @endunless
                </div>
            </div>

            <form method="POST" action="{{ route('admin.pengaturan.pendaftaran') }}" x-data="{ buka: {{ $pendaftaranDibuka ? 'true' : 'false' }} }">
                @csrf
                <input type="hidden" name="dibuka" :value="buka ? 1 : 0">
                <button type="button" role="switch" :aria-checked="buka" @if (! $bolehUbahSaklar) disabled @endif
                        @click="if (confirm(buka ? 'Tutup pendaftaran? Akun baru tidak dapat dibuat sampai dibuka kembali.' : 'Buka kembali pendaftaran?')) { buka = !buka; $nextTick(() => $el.closest('form').submit()); }"
                        class="relative inline-flex h-9 w-16 items-center rounded-full transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
                        :class="buka ? 'bg-green-500' : 'bg-gray-300'">
                    <span class="inline-block h-7 w-7 rounded-full bg-white shadow transform transition-transform" :class="buka ? 'translate-x-8' : 'translate-x-1'"></span>
                </button>
                <p class="text-xs text-center mt-1.5 font-semibold" :class="buka ? 'text-green-600' : 'text-gray-500'" x-text="buka ? 'DIBUKA' : 'DITUTUP'"></p>
            </form>
        </div>
    </div>

    {{-- 1. TARIF --}}
    <form x-show="tab === 'tarif'" x-cloak method="POST" action="{{ route('admin.pengaturan.tarif') }}" class="bg-white rounded-2xl shadow-lg border border-gray-100 p-5">
        @csrf
        <p class="text-sm text-gray-500 mb-4">Kosongkan biaya formulir bila belum ditetapkan (dianggap Rp0 dan ditandai "belum ditetapkan" di layar pendaftar).</p>
        <table class="text-sm w-full max-w-xl">
            <thead class="text-xs text-gray-500 uppercase"><tr><th class="text-left py-2">Jenjang</th><th class="text-left">Registrasi ulang (Rp)</th><th class="text-left">Formulir (Rp)</th></tr></thead>
            @foreach ($tarif as $j => $t)
                <tr><td class="py-2 font-bold">{{ $j }}</td>
                    <td><input type="number" min="0" name="tarif[{{ $j }}][registrasi_ulang]" value="{{ (int) $t->registrasi_ulang }}" class="rounded-lg border border-gray-200 px-3 py-1.5 w-40"></td>
                    <td><input type="number" min="0" name="tarif[{{ $j }}][formulir]" value="{{ $t->formulir !== null ? (int) $t->formulir : '' }}" class="rounded-lg border border-gray-200 px-3 py-1.5 w-40"></td></tr>
            @endforeach
        </table>
        <button class="mt-4 px-5 py-2 rounded-lg bg-primary-600 text-white text-sm font-semibold">Simpan tarif</button>
    </form>

    {{-- 3. REWARD --}}
    <form x-show="tab === 'reward'" x-cloak method="POST" action="{{ route('admin.pengaturan.reward') }}" class="bg-white rounded-2xl shadow-lg border border-gray-100 p-5">
        @csrf
        <p class="text-sm text-gray-500 mb-4">Nama dan dokumen reward mengikuti Lampiran SK dan diubah lewat <code>RewardSeeder</code>. Di sini hanya angka dan aktif/nonaktif. Potongan kosong = tanpa potongan (reward "ditentukan panitia" diisi saat verifikasi).</p>
        @foreach ($rewards as $jenjang => $list)
            <p class="font-bold mt-4 mb-2">Jenjang {{ $jenjang }}</p>
            <div class="overflow-x-auto"><table class="text-sm w-full">
                <thead class="text-xs text-gray-500 uppercase"><tr><th class="text-left py-1">Reward</th><th>Potongan %</th><th>Gratis formulir</th><th>Gratis registrasi</th><th>Aktif</th></tr></thead>
                @foreach ($list as $r)
                    <tr class="border-t border-gray-100">
                        <td class="py-2 pr-3">{{ $r->nomor_sk }}. {{ $r->nama }} @if ($r->manual_approval)<span class="text-[10px] bg-amber-100 text-amber-700 rounded px-1.5">manual</span>@endif</td>
                        <td class="text-center"><input type="number" min="0" max="100" name="rewards[{{ $r->id }}][potongan_persen]" value="{{ $r->potongan_persen }}" class="rounded-lg border border-gray-200 px-2 py-1 w-20 text-center"></td>
                        <td class="text-center"><input type="checkbox" name="rewards[{{ $r->id }}][gratis_formulir]" value="1" @checked($r->gratis_formulir)></td>
                        <td class="text-center"><input type="checkbox" name="rewards[{{ $r->id }}][gratis_registrasi]" value="1" @checked($r->gratis_registrasi)></td>
                        <td class="text-center"><input type="checkbox" name="rewards[{{ $r->id }}][is_active]" value="1" @checked($r->is_active)></td>
                    </tr>
                @endforeach
            </table></div>
        @endforeach
        <button class="mt-4 px-5 py-2 rounded-lg bg-primary-600 text-white text-sm font-semibold">Simpan matriks reward</button>
    </form>

    {{-- 4. ANTREAN INSTITUSI --}}
    <div x-show="tab === 'antrean'" x-cloak class="bg-white rounded-2xl shadow-lg border border-gray-100 p-5">
        <p class="text-sm text-gray-500 mb-4">Sekolah/universitas yang dipilih pendaftar lewat "Tidak ada dalam daftar". Periksa ejaannya lalu tambahkan ke daftar pilihan (pendaftar terkait otomatis ditautkan).</p>
        @forelse ($antrean as $a)
            <form method="POST" action="{{ route('admin.pengaturan.institusi') }}" class="flex flex-wrap items-center gap-2 border-t border-gray-100 py-2">
                @csrf
                <input type="hidden" name="nama_lama" value="{{ $a->asal_institusi_nama }}">
                <input type="hidden" name="jenjang" value="{{ $a->jenjang }}">
                <input name="nama" value="{{ $a->asal_institusi_nama }}" class="rounded-lg border border-gray-200 px-3 py-1.5 text-sm w-80">
                <span class="text-xs text-gray-500">{{ $a->jenjang }} · {{ $a->n }} pendaftar</span>
                <button class="px-4 py-1.5 rounded-lg bg-green-600 text-white text-xs font-semibold">Tambahkan ke daftar</button>
            </form>
        @empty
            <p class="text-sm text-gray-400">Tidak ada antrean.</p>
        @endforelse
    </div>
</div>
@endsection
