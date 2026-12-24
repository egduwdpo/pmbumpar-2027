@extends('layouts.pmb')
@section('title', 'Pilih Program Studi')

@section('content')
@include('pmb.partials.stepper', ['aktif' => 1])

<div class="bg-white rounded-2xl border border-line p-6"
     x-data="{ p1: @js(old('pilihan_1', $pilihan1)), p2: @js(old('pilihan_2', $pilihan2)), cari: '', semua: @js($prodi) ,
              get daftar() { const k = this.cari.toLowerCase(); return this.semua.filter(p => !k || p.nama.toLowerCase().includes(k) || (p.fakultas||'').toLowerCase().includes(k)); },
              get opsi2() { return this.semua.filter(p => p.kode !== this.p1); },
              rp(n) { return n === null ? 'Biaya belum ditetapkan' : 'Rp' + Number(n).toLocaleString('id-ID'); } }"
     x-init="$watch('p1', v => { if (p2 === v) p2 = '' })">

    <h1 class="text-lg font-bold">Menu 1 — Pilih Program Studi</h1>
    <p class="text-xs text-muted mb-4">Pilih jenjang lebih dahulu. Kedua pilihan harus berada pada jenjang yang sama.</p>

    <div class="flex gap-2 mb-5">
        @foreach (config('pmb.jenjang') as $j)
            @php $kunci = $jenjangTerkunci && $jenjangTerkunci !== $j; @endphp
            @if ($kunci)
                <span class="px-5 py-2 rounded-lg text-sm font-semibold border border-line text-muted opacity-50" title="Jenjang terkunci">{{ $j }}</span>
            @else
                <a href="{{ route('prodi.view', ['jenjang' => $j]) }}"
                   class="px-5 py-2 rounded-lg text-sm font-semibold border {{ $j === $jenjang ? 'bg-brand text-white border-brand' : 'border-line text-muted hover:bg-page' }}">
                    {{ ['S1' => 'S1 — Sarjana', 'S2' => 'S2 — Magister', 'S3' => 'S3 — Doktor'][$j] }}
                </a>
            @endif
        @endforeach
    </div>

    @if ($jenjangTerkunci)
        <p class="text-xs text-warn bg-warnbg rounded-lg px-3 py-2 mb-4">Jenjang terkunci pada {{ $jenjangTerkunci }} karena menentukan daftar reward dan tarif registrasi ulang.</p>
    @endif

    @if ($dikunci)
        <p class="text-xs text-warn bg-warnbg rounded-lg px-3 py-2 mb-4">Berkas Anda sudah dikirim, pilihan program studi tidak dapat diubah lagi.</p>
    @endif

    <form method="POST" action="{{ route('prodi.store') }}">
        @csrf
        <input type="hidden" name="jenjang" value="{{ $jenjang }}">

        <p class="text-[11px] font-bold text-muted uppercase tracking-wide">Pilihan 1</p>
        <input type="text" x-model="cari" placeholder="Cari program studi atau fakultas..." class="mt-2 w-full rounded-lg border border-line px-3 py-2 text-sm focus:outline-none focus:border-brand">

        <div class="mt-2 space-y-2 max-h-80 overflow-auto pr-1">
            <template x-for="p in daftar" :key="p.kode">
                <label class="flex items-center gap-3 rounded-xl border px-4 py-3 cursor-pointer"
                       :class="p1 === p.kode ? 'border-brand bg-panel border-2' : 'border-line'">
                    <input type="radio" name="pilihan_1" :value="p.kode" x-model="p1" class="accent-brand" {{ $dikunci ? 'disabled' : '' }}>
                    <span class="flex-1">
                        <span class="block font-semibold text-sm" x-text="p.nama"></span>
                        <span class="block text-[11px] text-muted" x-text="p.fakultas"></span>
                    </span>
                    <span class="text-right">
                        <span class="block font-bold text-sm" x-text="rp(p.biaya)"></span>
                        <span class="block text-[10px] text-muted" x-show="p.biaya !== null">biaya pendidikan per semester</span>
                    </span>
                </label>
            </template>
            <p x-show="daftar.length === 0" class="text-sm text-muted py-4 text-center">Tidak ada program studi yang cocok.</p>
        </div>
        <p class="text-[11px] text-muted mt-1" x-text="'Menampilkan ' + daftar.length + ' dari ' + semua.length + ' program studi jenjang {{ $jenjang }}'"></p>

        <p class="text-[11px] font-bold text-muted uppercase tracking-wide mt-5">Pilihan 2</p>
        @if (count($prodi) >= 2)
            <select name="pilihan_2" x-model="p2" {{ $dikunci ? 'disabled' : '' }} class="mt-2 w-full rounded-xl border border-line px-4 py-3 text-sm focus:outline-none focus:border-brand">
                <option value="">— pilih program studi —</option>
                <template x-for="p in opsi2" :key="p.kode">
                    <option :value="p.kode" :selected="p2 === p.kode" x-text="p.nama + '  —  ' + p.fakultas + '  ·  ' + rp(p.biaya)"></option>
                </template>
            </select>
        @else
            <p class="mt-2 text-sm text-muted">Jenjang ini hanya memiliki satu program studi, jadi Pilihan 2 tidak diperlukan.</p>
        @endif

        <div class="flex justify-between mt-6">
            <a href="{{ route('mahasiswa.dashboard') }}" class="border-2 border-line text-muted font-bold rounded-xl px-6 py-3 text-sm">KEMBALI</a>
            @unless ($dikunci)
                <button class="bg-brand text-white font-bold rounded-xl px-8 py-3 text-sm hover:opacity-90" :disabled="!p1">SIMPAN PILIHAN</button>
            @endunless
        </div>
    </form>
</div>
@endsection
