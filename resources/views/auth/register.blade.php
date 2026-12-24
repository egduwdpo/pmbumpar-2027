@extends('layouts.pmb')
@section('title', 'Buat Akun')
@section('header_right')
    <span class="bg-white/20 rounded-full px-4 py-1.5 text-sm font-semibold">Jalur Reguler</span>
@endsection

@section('content')
<div class="max-w-md mx-auto bg-white rounded-2xl border border-line p-6"
     x-data="regForm(@js($jenjang), @js(old('asal_institusi_id')), @js(old('asal_manual')))">
    <h1 class="text-xl font-bold">Buat Akun Baru</h1>
    <p class="text-xs text-muted mt-1 pb-4 border-b border-line">Lima isian saja. Data lainnya dilengkapi saat mengunggah berkas.</p>

    <form method="POST" action="{{ route('register') }}" class="mt-4 space-y-4">
        @csrf

        <div>
            <label class="block text-[11px] font-bold text-muted uppercase tracking-wide">Mendaftar untuk jenjang</label>
            <div class="mt-1 grid grid-cols-3 gap-2">
                @foreach (['S1' => 'S1 Sarjana', 'S2' => 'S2 Magister', 'S3' => 'S3 Doktor'] as $kode => $nama)
                    <label class="cursor-pointer text-center rounded-lg border text-sm py-2 font-semibold"
                           :class="jenjang === '{{ $kode }}' ? 'bg-brand text-white border-brand' : 'border-line text-muted'">
                        <input type="radio" name="jenjang" value="{{ $kode }}" class="hidden" x-model="jenjang" @change="reset()"> {{ $nama }}
                    </label>
                @endforeach
            </div>
        </div>

        <div>
            <label class="block text-[11px] font-bold text-muted uppercase tracking-wide">Nama lengkap</label>
            <input name="nama_lengkap" value="{{ old('nama_lengkap') }}" required class="mt-1 w-full rounded-lg border border-line px-3 py-2.5 text-sm focus:outline-none focus:border-brand">
        </div>

        <div>
            <label class="block text-[11px] font-bold text-muted uppercase tracking-wide">Alamat email aktif (sekaligus username)</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-lg border border-line px-3 py-2.5 text-sm focus:outline-none focus:border-brand">
            <p class="text-[11px] text-muted mt-1">Tautan aktivasi akan dikirim ke alamat ini</p>
        </div>

        <div>
            <label class="block text-[11px] font-bold text-muted uppercase tracking-wide">Nomor WhatsApp aktif</label>
            <input name="no_whatsapp" value="{{ old('no_whatsapp') }}" required inputmode="tel" placeholder="08xx-xxxx-xxxx" class="mt-1 w-full rounded-lg border border-line px-3 py-2.5 text-sm focus:outline-none focus:border-brand">
            <p class="text-[11px] text-muted mt-1">Seluruh pemberitahuan tahap berikutnya dikirim ke nomor ini</p>
        </div>

        <div class="relative" @click.outside="buka = false">
            <label class="block text-[11px] font-bold text-muted uppercase tracking-wide"
                   x-text="jenjang === 'S1' ? 'Asal sekolah (jenjang S1)' : 'Asal universitas (jenjang ' + jenjang + ')'"></label>
            <input type="hidden" name="asal_institusi_id" :value="pilihId">
            <input type="hidden" name="asal_manual" :value="manual ? teksManual : ''">
            <input type="text" x-model="q" @focus="buka = true; cari()" @input.debounce.250ms="buka = true; pilihId = ''; manual = false; cari()"
                   :placeholder="jenjang === 'S1' ? 'Ketik untuk mencari sekolah...' : 'Ketik untuk mencari universitas...'"
                   autocomplete="off" class="mt-1 w-full rounded-lg border border-line px-3 py-2.5 text-sm focus:outline-none focus:border-brand">
            <div x-show="buka" x-cloak class="absolute z-20 mt-1 w-full bg-white border border-line rounded-lg shadow-lg max-h-56 overflow-auto">
                <template x-for="o in hasil" :key="o.id">
                    <button type="button" @click="pilih(o)" class="block w-full text-left px-3 py-2 text-sm hover:bg-panel" x-text="o.nama"></button>
                </template>
                <button type="button" @click="pilihManual()" class="block w-full text-left px-3 py-2 text-sm text-brand font-semibold hover:bg-panel border-t border-line">Tidak ada dalam daftar</button>
            </div>
            <div x-show="manual" x-cloak class="mt-2">
                <input type="text" x-model="teksManual" placeholder="Tuliskan nama lengkap sekolah/universitas Anda" class="w-full rounded-lg border border-line px-3 py-2.5 text-sm focus:outline-none focus:border-brand">
                <p class="text-[11px] text-muted mt-1">Akan ditambahkan ke daftar oleh panitia.</p>
            </div>
            <p class="text-[11px] text-muted mt-1">Pilih dari daftar. Jika belum ada, pilih "Tidak ada dalam daftar".</p>
        </div>

        <div x-data="{ lihat: false }">
            <label class="block text-[11px] font-bold text-muted uppercase tracking-wide">Kata sandi</label>
            <div class="relative mt-1">
                <input :type="lihat ? 'text' : 'password'" name="password" required minlength="8"
                    class="w-full rounded-lg border border-line px-3 py-2.5 pr-11 text-sm focus:outline-none focus:border-brand">
                <button type="button" @click="lihat = !lihat"
                        :aria-label="lihat ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                        :aria-pressed="lihat"
                        class="absolute inset-y-0 right-0 flex items-center px-3 text-muted hover:text-brand focus:outline-none">
                    {{-- Mata terbuka (tampil saat password disembunyikan) --}}
                    <svg x-show="!lihat" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                        <path d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                    {{-- Mata tertutup/dicoret (tampil saat password terlihat) --}}
                    <svg x-show="lihat" x-cloak xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                    </svg>
                </button>
            </div>
            <p class="text-[11px] text-muted mt-1">Minimal 8 karakter</p>
        </div>

        <label class="flex items-start gap-2 text-xs text-muted">
            <input type="checkbox" name="setuju" value="1" required class="mt-0.5 accent-brand">
            Saya menyatakan data yang diisi benar dan bersedia mengikuti ketentuan PMB UMPAR
        </label>

        <button class="w-full bg-brand text-white font-bold rounded-xl py-3 hover:opacity-90">BUAT AKUN</button>
    </form>

    <p class="text-center text-sm mt-5">Sudah punya akun? <a href="{{ route('login') }}" class="text-brand font-semibold hover:underline">Masuk</a></p>
</div>

@push('scripts')
<script>
function regForm(jenjang, idLama, manualLama) {
    return {
        jenjang, q: '', hasil: [], buka: false, pilihId: idLama || '', manual: !!manualLama, teksManual: manualLama || '',
        reset() { this.q = ''; this.pilihId = ''; this.manual = false; this.teksManual = ''; this.hasil = []; },
        async cari() {
            try {
                const r = await fetch(`{{ route('api.institusi') }}?jenjang=${this.jenjang}&q=${encodeURIComponent(this.q)}`);
                this.hasil = await r.json();
            } catch (e) { this.hasil = []; }
        },
        pilih(o) { this.pilihId = o.id; this.q = o.nama; this.manual = false; this.buka = false; },
        pilihManual() { this.pilihId = ''; this.manual = true; this.q = 'Tidak ada dalam daftar'; this.buka = false; },
    }
}
</script>
@endpush
@endsection
