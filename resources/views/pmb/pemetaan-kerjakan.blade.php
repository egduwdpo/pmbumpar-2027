@extends('layouts.pmb')
@section('title', 'Mengerjakan Pemetaan')
@section('header_right')
    <span class="bg-white/20 rounded-full px-4 py-1.5 text-sm font-semibold">Pemetaan Potensi — sedang berlangsung</span>
@endsection

@section('content')
<div x-data="pemetaan()" x-init="mulai()" class="space-y-4">

    <div class="bg-white rounded-xl border border-line px-4 py-3 flex items-center gap-4">
        <span class="font-bold text-sm whitespace-nowrap" x-text="'Pernyataan ' + (i + 1) + ' dari ' + total"></span>
        <div class="flex-1 h-3 rounded-full bg-page overflow-hidden"><div class="h-full bg-brand transition-all" :style="`width: ${(terjawab / total) * 100}%`"></div></div>
        <span class="border border-brand/30 bg-panel text-brand font-bold text-sm rounded-lg px-3 py-1.5 whitespace-nowrap" x-text="'Sisa waktu ' + waktu"></span>
    </div>

    <div class="bg-white rounded-xl border border-line p-5">
        <span class="inline-block text-[11px] font-bold text-brand bg-panel rounded-md px-2.5 py-1 uppercase" x-text="p.aspek"></span>
        <p class="mt-3 text-base" x-text="p.teks"></p>
    </div>

    <div class="space-y-2">
        <template x-for="[nilai, label] in pilihan" :key="nilai">
            <button type="button" @click="jawab(nilai)"
                    class="w-full flex items-center gap-3 rounded-xl border px-4 py-3 text-left bg-white"
                    :class="jawaban[p.nomor] == nilai ? 'border-2 border-brand bg-panel font-bold text-brand' : 'border-line hover:bg-page'">
                <span class="w-5 h-5 rounded-full border-2 flex items-center justify-center" :class="jawaban[p.nomor] == nilai ? 'border-brand' : 'border-line'">
                    <span class="w-2.5 h-2.5 rounded-full bg-brand" x-show="jawaban[p.nomor] == nilai"></span>
                </span>
                <span x-text="label"></span>
            </button>
        </template>
    </div>

    <p class="text-xs text-muted" x-show="galat" x-text="galat"></p>

    <div class="flex justify-between">
        <button type="button" @click="i = Math.max(0, i - 1)" :disabled="i === 0" class="border-2 border-line text-muted font-bold rounded-xl px-5 py-3 text-xs disabled:opacity-40">PERNYATAAN SEBELUMNYA</button>
        <template x-if="i < total - 1">
            <button type="button" @click="i++" class="bg-brand text-white font-bold rounded-xl px-6 py-3 text-xs">PERNYATAAN BERIKUTNYA</button>
        </template>
        <template x-if="i === total - 1">
            <button type="button" @click="selesai()" class="bg-ok text-white font-bold rounded-xl px-6 py-3 text-xs">SELESAI &amp; LIHAT HASIL</button>
        </template>
    </div>

    <form id="formSelesai" method="POST" action="{{ route('pemetaan.selesai') }}">@csrf</form>
</div>

@push('scripts')
<script>
function pemetaan() {
    const data = @json($pernyataan);
    const awal = @json($jawaban);
    return {
        daftar: data, total: data.length, jawaban: awal, i: 0, sisa: {{ (int) $sisa }}, waktu: '', galat: '',
        pilihan: Object.entries(@json($pilihan)).sort((a, b) => b[0] - a[0]),
        get p() { return this.daftar[this.i]; },
        get terjawab() { return Object.keys(this.jawaban).length; },
        mulai() {
            const pertama = this.daftar.findIndex(d => !(d.nomor in this.jawaban));
            this.i = pertama === -1 ? 0 : pertama;
            this.format();
            setInterval(() => { if (this.sisa > 0) { this.sisa--; this.format(); if (this.sisa === 0) this.selesai(true); } }, 1000);
        },
        format() { const m = Math.floor(this.sisa / 60), s = this.sisa % 60; this.waktu = String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0'); },
        async jawab(nilai) {
            const nomor = this.p.nomor;
            this.jawaban[nomor] = nilai; this.galat = '';
            try {
                const r = await fetch('{{ route('pemetaan.simpan') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                    body: JSON.stringify({ nomor, nilai })
                });
                const d = await r.json();
                if (d.selesai) { location.href = d.redirect; return; }
                if (!d.success) throw new Error();
            } catch (e) { this.galat = 'Jawaban belum tersimpan di server. Periksa sambungan internet Anda, lalu pilih kembali.'; }
            if (this.i < this.total - 1) setTimeout(() => this.i++, 250);
        },
        selesai() { document.getElementById('formSelesai').submit(); }
    }
}
</script>
@endpush
@endsection
