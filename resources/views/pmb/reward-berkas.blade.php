@extends('layouts.pmb')
@section('title', 'Unggah Berkas')

@section('content')
@include('pmb.partials.stepper', ['aktif' => 2])

<div class="bg-white rounded-2xl border border-line p-6" x-data="{ pokok: {{ (! $dataLengkap || $errors->any()) ? 'true' : 'false' }} }">
    <h1 class="text-lg font-bold">Menu 2 — Unggah Berkas Pendukung</h1>

    <div class="mt-4 rounded-xl border-2 border-brand bg-panel px-4 py-3 flex flex-wrap items-center justify-between gap-2">
        <span class="text-sm font-bold text-brand">Reward yang diklaim: {{ $reward->nama }}</span>
        <span class="text-xs font-semibold bg-white rounded-md px-2.5 py-1 text-brand">{{ implode(' + ', array_map('strtolower', $reward->apresiasiLabels())) }}</span>
    </div>

    @if ($user->reward_status === 'tidak_terverifikasi' && $user->reward_catatan)
        <div class="mt-4 rounded-xl border border-bad/30 bg-red-50 text-bad text-sm px-4 py-3">
            <p class="font-bold">Catatan perbaikan dari panitia</p>
            <p class="mt-1 whitespace-pre-line">{{ $user->reward_catatan }}</p>
        </div>
    @endif

    <form method="POST" action="{{ route('reward.berkas.simpan') }}" enctype="multipart/form-data" class="mt-5" id="formBerkas">
        @csrf
        <input type="hidden" name="aksi" id="aksi" value="draf">

        @foreach ([['Persyaratan wajib umum', $umum], ['Persyaratan khusus reward: ' . $reward->nama, $khusus]] as [$judul, $daftar])
            @if (count($daftar))
            <p class="text-[11px] font-bold text-muted uppercase tracking-wide mt-5 mb-2">{{ $judul }}</p>
            <div class="space-y-2">
                @foreach ($daftar as $d)
                    @php $ada = $tersimpan->get($d['kode']); @endphp
                    <div class="rounded-xl border px-4 py-3 {{ $ada && $ada->status_berkas === 'ditolak' ? 'border-bad bg-red-50' : 'border-line' }}"
                         x-data="{ nama: '' }">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold">{{ $d['label'] }}</p>
                                @if ($ada)
                                    <p class="text-[11px] text-muted truncate">
                                        {{ $ada->namaFile }} ·
                                        <a href="{{ route('reward.dokumen', $ada->idDokumen) }}" target="_blank" class="text-brand font-semibold">lihat</a>
                                    </p>
                                @endif
                                <p class="text-[11px] text-brand" x-show="nama" x-text="'Akan diunggah: ' + nama"></p>
                                @if ($ada && $ada->status_berkas === 'ditolak')
                                    <p class="text-[11px] text-bad font-semibold mt-0.5">Ditolak: {{ $ada->catatanVerifikasi }}</p>
                                @endif
                            </div>
                            <div class="flex items-center gap-3">
                                @if ($ada && $ada->status_berkas !== 'ditolak')
                                    <span class="text-xs font-bold text-ok">✓ Terunggah</span>
                                @elseif ($ada)
                                    <span class="text-xs font-bold text-bad">Perlu diganti</span>
                                @else
                                    <span class="text-xs font-bold text-muted">Belum diunggah</span>
                                @endif
                                <label class="cursor-pointer text-xs font-bold border-2 border-brand text-brand rounded-lg px-3 py-1.5 hover:bg-panel">
                                    {{ $ada ? 'GANTI' : 'PILIH BERKAS' }}
                                    <input type="file" name="dokumen[{{ $d['kode'] }}]" accept=".pdf,.jpg,.jpeg,.png" class="hidden"
                                           @change="nama = $event.target.files[0]?.name || ''">
                                </label>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @endif
        @endforeach
        <p class="text-[11px] text-muted mt-2">Format PDF, JPG, atau PNG. Maksimal 5 MB per berkas.</p>

        <p class="text-[11px] font-bold text-muted uppercase tracking-wide mt-6 mb-2">Data pokok mahasiswa</p>
        <div class="rounded-xl border border-line px-4 py-3 flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold">NIK, NISN, alamat domisili, dan data orang tua</p>
                <p class="text-[11px] text-muted">Diperlukan untuk penerbitan NIM dan pelaporan PDDikti</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-xs font-bold {{ $dataLengkap ? 'text-ok' : 'text-muted' }}">{{ $dataLengkap ? '✓ Lengkap' : 'Belum lengkap' }}</span>
                <button type="button" @click="pokok = !pokok" class="text-xs font-bold border-2 border-brand text-brand rounded-lg px-3 py-1.5">ISI / UBAH</button>
            </div>
        </div>

        <div x-show="pokok" x-cloak class="mt-6 border-t border-line pt-5">
            @php $s1 = $user->jenjang === 'S1'; @endphp
            <h2 class="font-bold">Data Pokok Mahasiswa</h2>
            <div class="grid md:grid-cols-2 gap-4 mt-3 text-sm">
                @foreach ([
                    ['nik', 'NIK (16 angka)', $user->nik],
                    ['nisn', 'NISN (10 angka)' . ($s1 ? '' : ' — opsional'), $registrasi->nisn ?? ''],
                ] as [$nama, $label, $nilai])
                    <div>
                        <label class="block text-[11px] font-bold text-muted uppercase tracking-wide">{{ $label }}</label>
                        <input name="{{ $nama }}" value="{{ old($nama, $nilai) }}" class="mt-1 w-full rounded-lg border border-line px-3 py-2.5 focus:outline-none focus:border-brand">
                    </div>
                @endforeach

                <div>
                    <label class="block text-[11px] font-bold text-muted uppercase tracking-wide">Jenis kelamin</label>
                    <select name="jenis_kelamin" class="mt-1 w-full rounded-lg border border-line px-3 py-2.5 bg-white focus:outline-none focus:border-brand">
                        <option value="">Pilih</option>
                        <option value="L" @selected(old('jenis_kelamin', $registrasi->jenis_kelamin ?? '') === 'L')>Laki-laki</option>
                        <option value="P" @selected(old('jenis_kelamin', $registrasi->jenis_kelamin ?? '') === 'P')>Perempuan</option>
                    </select>
                </div>
                <div class="hidden md:block"></div>

                @include('pmb.partials.alamat', ['alamat' => $alamat])

                @foreach ([
                    ['nama_ayah', 'Nama ayah' . ($s1 ? '' : ' — opsional'), $registrasi->nama_ayah ?? ''],
                    ['nama_ibu', 'Nama ibu' . ($s1 ? '' : ' — opsional'), $registrasi->nama_ibu ?? ''],
                    ['pekerjaan_ayah', 'Pekerjaan ayah', $registrasi->pekerjaan_ayah ?? ''],
                    ['pekerjaan_ibu', 'Pekerjaan ibu', $registrasi->pekerjaan_ibu ?? ''],
                    ['no_hp_ortu', 'Nomor HP orang tua / wali', $registrasi->no_hp_ortu ?? ''],
                ] as [$nama, $label, $nilai])
                    <div>
                        <label class="block text-[11px] font-bold text-muted uppercase tracking-wide">{{ $label }}</label>
                        <input name="{{ $nama }}" value="{{ old($nama, $nilai) }}" class="mt-1 w-full rounded-lg border border-line px-3 py-2.5 focus:outline-none focus:border-brand">
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex flex-wrap justify-between gap-3 mt-6">
            <button type="submit" formnovalidate onclick="document.getElementById('aksi').value='draf'" class="border-2 border-line text-muted font-bold rounded-xl px-6 py-3 text-sm">SIMPAN DRAF</button>
            <button type="submit" formnovalidate onclick="document.getElementById('aksi').value='kirim'" class="bg-brand text-white font-bold rounded-xl px-8 py-3 text-sm hover:opacity-90">KIRIM UNTUK VERIFIKASI</button>
        </div>
    </form>
</div>
@endsection