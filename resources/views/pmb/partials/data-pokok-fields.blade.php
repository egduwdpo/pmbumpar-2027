@php
    $s1 = $user->jenjang === 'S1';
    $alamatForm = [
        'jalan'     => old('jalan', $alamat['jalan'] ?? ''),
        'desa'      => old('desa', $alamat['desa'] ?? ''),
        'kecamatan' => old('kecamatan', $alamat['kecamatan'] ?? ''),
        'kabupaten' => old('kabupaten', $alamat['kabupaten'] ?? ''),
        'provinsi'  => old('provinsi', $alamat['provinsi'] ?? ''),
    ];
@endphp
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

    @include('pmb.partials.alamat', ['alamat' => $alamatForm])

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
