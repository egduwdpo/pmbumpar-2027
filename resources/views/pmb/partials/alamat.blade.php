{{-- Alamat domisili: dropdown berjenjang Provinsi > Kabupaten/Kota > Kecamatan > Desa/Kelurahan (API wilayah gratis),
     atau isian manual untuk alamat luar negeri. Mengirim: jalan, desa, kecamatan, kabupaten, provinsi (nama, bukan id).
     Variabel: $alamat = ['jalan'=>, 'desa'=>, 'kecamatan'=>, 'kabupaten'=>, 'provinsi'=>] --}}
<div class="md:col-span-2" x-data="alamatForm(@js($alamat))">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <p class="text-[11px] font-bold text-muted uppercase tracking-wide">Alamat domisili</p>
        <div class="flex gap-4 text-sm">
            <label class="flex items-center gap-1.5 cursor-pointer"><input type="radio" value="id" x-model="tipe" @change="ganti()" class="accent-brand"> Indonesia</label>
            <label class="flex items-center gap-1.5 cursor-pointer"><input type="radio" value="luar" x-model="tipe" @change="ganti()" class="accent-brand"> Luar negeri / isi manual</label>
        </div>
    </div>

    <p x-show="galat" x-cloak class="mt-2 text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2" x-text="galat"></p>

    <div class="grid md:grid-cols-2 gap-4 mt-3 text-sm">
        {{-- PROVINSI --}}
        <div>
            <label class="block text-[11px] font-bold text-muted uppercase tracking-wide" x-text="tipe === 'id' ? 'Provinsi' : 'Negara / Provinsi'"></label>
            <select x-show="tipe === 'id'" x-model="id.prov" @change="pilihProvinsi()" :disabled="memuat.prov"
                    class="mt-1 w-full rounded-lg border border-line px-3 py-2.5 bg-white focus:outline-none focus:border-brand">
                <option value="" x-text="memuat.prov ? 'Memuat...' : 'Pilih provinsi'"></option>
                <template x-for="p in daftar.prov" :key="p.id"><option :value="p.id" x-text="p.name"></option></template>
            </select>
            <input x-show="tipe === 'luar'" x-cloak type="text" x-model="nama.provinsi" class="mt-1 w-full rounded-lg border border-line px-3 py-2.5 focus:outline-none focus:border-brand">
        </div>

        {{-- KABUPATEN --}}
        <div>
            <label class="block text-[11px] font-bold text-muted uppercase tracking-wide" x-text="tipe === 'id' ? 'Kabupaten / Kota' : 'Kota'"></label>
            <select x-show="tipe === 'id'" x-model="id.kab" @change="pilihKabupaten()" :disabled="!id.prov || memuat.kab"
                    class="mt-1 w-full rounded-lg border border-line px-3 py-2.5 bg-white focus:outline-none focus:border-brand disabled:bg-page disabled:text-muted">
                <option value="" x-text="memuat.kab ? 'Memuat...' : 'Pilih kabupaten / kota'"></option>
                <template x-for="k in daftar.kab" :key="k.id"><option :value="k.id" x-text="k.name"></option></template>
            </select>
            <input x-show="tipe === 'luar'" x-cloak type="text" x-model="nama.kabupaten" class="mt-1 w-full rounded-lg border border-line px-3 py-2.5 focus:outline-none focus:border-brand">
        </div>

        {{-- KECAMATAN --}}
        <div>
            <label class="block text-[11px] font-bold text-muted uppercase tracking-wide" x-text="tipe === 'id' ? 'Kecamatan' : 'Wilayah / District'"></label>
            <select x-show="tipe === 'id'" x-model="id.kec" @change="pilihKecamatan()" :disabled="!id.kab || memuat.kec"
                    class="mt-1 w-full rounded-lg border border-line px-3 py-2.5 bg-white focus:outline-none focus:border-brand disabled:bg-page disabled:text-muted">
                <option value="" x-text="memuat.kec ? 'Memuat...' : 'Pilih kecamatan'"></option>
                <template x-for="k in daftar.kec" :key="k.id"><option :value="k.id" x-text="k.name"></option></template>
            </select>
            <input x-show="tipe === 'luar'" x-cloak type="text" x-model="nama.kecamatan" class="mt-1 w-full rounded-lg border border-line px-3 py-2.5 focus:outline-none focus:border-brand">
        </div>

        {{-- DESA --}}
        <div>
            <label class="block text-[11px] font-bold text-muted uppercase tracking-wide" x-text="tipe === 'id' ? 'Desa / Kelurahan' : 'Kelurahan / Area'"></label>
            <select x-show="tipe === 'id'" x-model="id.desa" @change="pilihDesa()" :disabled="!id.kec || memuat.desa"
                    class="mt-1 w-full rounded-lg border border-line px-3 py-2.5 bg-white focus:outline-none focus:border-brand disabled:bg-page disabled:text-muted">
                <option value="" x-text="memuat.desa ? 'Memuat...' : 'Pilih desa / kelurahan'"></option>
                <template x-for="d in daftar.desa" :key="d.id"><option :value="d.id" x-text="d.name"></option></template>
            </select>
            <input x-show="tipe === 'luar'" x-cloak type="text" x-model="nama.desa" class="mt-1 w-full rounded-lg border border-line px-3 py-2.5 focus:outline-none focus:border-brand">
        </div>

        <div class="md:col-span-2">
            <label class="block text-[11px] font-bold text-muted uppercase tracking-wide">Alamat jalan / detail (RT/RW, nomor rumah)</label>
            <input type="text" name="jalan" x-model="nama.jalan" required maxlength="200" class="mt-1 w-full rounded-lg border border-line px-3 py-2.5 focus:outline-none focus:border-brand">
        </div>
    </div>

    {{-- nilai yang dikirim ke server (nama wilayah) --}}
    <input type="hidden" name="provinsi"  :value="nama.provinsi">
    <input type="hidden" name="kabupaten" :value="nama.kabupaten">
    <input type="hidden" name="kecamatan" :value="nama.kecamatan">
    <input type="hidden" name="desa"      :value="nama.desa">
</div>

@push('scripts')
<script>
function alamatForm(awal) {
    const eq = (a, b) => (a || '').toString().trim().toLowerCase() === (b || '').toString().trim().toLowerCase();
    return {
        tipe: 'id',
        daftar: { prov: [], kab: [], kec: [], desa: [] },
        id: { prov: '', kab: '', kec: '', desa: '' },
        memuat: { prov: false, kab: false, kec: false, desa: false },
        nama: { jalan: awal.jalan || '', desa: awal.desa || '', kecamatan: awal.kecamatan || '', kabupaten: awal.kabupaten || '', provinsi: awal.provinsi || '' },
        galat: '',

        async ambil(jenis, parent) {
            try {
                const r = await fetch('{{ url('/wilayah') }}/' + jenis + (parent ? '/' + parent : ''), { headers: { 'Accept': 'application/json' } });
                if (!r.ok) throw new Error('gagal');
                const data = await r.json();
                this.galat = '';
                return Array.isArray(data) ? data : [];
            } catch (e) {
                this.galat = 'Daftar wilayah belum bisa dimuat. Periksa sambungan internet, atau pilih "Luar negeri / isi manual" untuk mengetik alamat sendiri.';
                return [];
            }
        },

        async init() {
            this.memuat.prov = true;
            this.daftar.prov = await this.ambil('provinsi');
            this.memuat.prov = false;

            // Data tersimpan (mengubah data): cocokkan nama dengan daftar agar dropdown terpilih kembali
            if (awal.provinsi) {
                const p = this.daftar.prov.find(x => eq(x.name, awal.provinsi));
                if (!p) { if (this.daftar.prov.length) this.tipe = 'luar'; return; }
                this.id.prov = p.id; this.daftar.kab = await this.ambil('kabupaten', p.id);
                const k = this.daftar.kab.find(x => eq(x.name, awal.kabupaten)); if (!k) return;
                this.id.kab = k.id; this.daftar.kec = await this.ambil('kecamatan', k.id);
                const c = this.daftar.kec.find(x => eq(x.name, awal.kecamatan)); if (!c) return;
                this.id.kec = c.id; this.daftar.desa = await this.ambil('desa', c.id);
                const d = this.daftar.desa.find(x => eq(x.name, awal.desa)); if (!d) return;
                this.id.desa = d.id;
            }
        },

        ganti() { /* nilai nama.* tetap; pengguna melengkapi/mengubahnya sendiri */ },

        nm(list, id) { const x = list.find(i => String(i.id) === String(id)); return x ? x.name : ''; },

        async pilihProvinsi() {
            this.nama.provinsi = this.nm(this.daftar.prov, this.id.prov);
            this.id.kab = this.id.kec = this.id.desa = ''; this.nama.kabupaten = this.nama.kecamatan = this.nama.desa = '';
            this.daftar.kab = this.daftar.kec = this.daftar.desa = [];
            if (!this.id.prov) return;
            this.memuat.kab = true; this.daftar.kab = await this.ambil('kabupaten', this.id.prov); this.memuat.kab = false;
        },
        async pilihKabupaten() {
            this.nama.kabupaten = this.nm(this.daftar.kab, this.id.kab);
            this.id.kec = this.id.desa = ''; this.nama.kecamatan = this.nama.desa = '';
            this.daftar.kec = this.daftar.desa = [];
            if (!this.id.kab) return;
            this.memuat.kec = true; this.daftar.kec = await this.ambil('kecamatan', this.id.kab); this.memuat.kec = false;
        },
        async pilihKecamatan() {
            this.nama.kecamatan = this.nm(this.daftar.kec, this.id.kec);
            this.id.desa = ''; this.nama.desa = ''; this.daftar.desa = [];
            if (!this.id.kec) return;
            this.memuat.desa = true; this.daftar.desa = await this.ambil('desa', this.id.kec); this.memuat.desa = false;
        },
        pilihDesa() { this.nama.desa = this.nm(this.daftar.desa, this.id.desa); },
    };
}
</script>
@endpush
