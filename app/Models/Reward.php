<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Reward extends Model
{
    protected $fillable = [
        'jenjang', 'urutan', 'nomor_sk', 'nama', 'sasaran', 'dokumen_khusus',
        'gratis_formulir', 'gratis_registrasi', 'potongan_persen', 'apresiasi_tambahan',
        'manual_approval', 'bintang', 'catatan', 'is_active',
    ];

    protected $casts = [
        'dokumen_khusus'    => 'array',
        'gratis_formulir'   => 'boolean',
        'gratis_registrasi' => 'boolean',
        'manual_approval'   => 'boolean',
        'bintang'           => 'boolean',
        'is_active'         => 'boolean',
    ];

    public function scopeAktif($q)
    {
        return $q->where('is_active', true);
    }

    public function scopeJenjang($q, string $jenjang)
    {
        return $q->where('jenjang', $jenjang);
    }

    /** Chip apresiasi seperti pada kartu reward (SOP Bagian J unsur 4). */
    public function apresiasiLabels(): array
    {
        $out = [];
        if ($this->gratis_formulir)   $out[] = 'Gratis formulir pendaftaran';
        if ($this->gratis_registrasi) $out[] = 'Gratis registrasi ulang';
        if ($this->potongan_persen)   $out[] = 'Potongan ' . $this->potongan_persen . '% biaya pendidikan' . ($this->bintang ? ' *' : '');
        if ($this->apresiasi_tambahan) $out[] = $this->apresiasi_tambahan . ($this->bintang && ! $this->potongan_persen ? ' *' : '');
        if (! $out) $out[] = 'Reguler, tanpa potongan';
        return $out;
    }

    /** Dokumen khusus reward, dengan kunci stabil. */
    public function dokumenKhusus(): array
    {
        return collect($this->dokumen_khusus ?? [])->map(fn ($label) => [
            'kode'     => 'reward-' . Str::slug($label),
            'label'    => $label,
            'kategori' => 'reward',
        ])->values()->all();
    }

    /** Persyaratan wajib umum menurut jenjang (SOP Bagian F). */
    public static function dokumenUmum(string $jenjang): array
    {
        $ktp = ['kode' => 'umum-ktp-kk', 'label' => 'KTP dan Kartu Keluarga', 'kategori' => 'umum'];

        return match ($jenjang) {
            'S2' => [
                ['kode' => 'umum-ijazah',    'label' => 'Ijazah S1',          'kategori' => 'umum'],
                ['kode' => 'umum-transkrip', 'label' => 'Transkrip Nilai S1', 'kategori' => 'umum'],
                $ktp,
            ],
            'S3' => [
                ['kode' => 'umum-ijazah',    'label' => 'Ijazah S2',          'kategori' => 'umum'],
                ['kode' => 'umum-transkrip', 'label' => 'Transkrip Nilai S2', 'kategori' => 'umum'],
                $ktp,
            ],
            default => [
                ['kode' => 'umum-ijazah', 'label' => 'Ijazah atau Surat Keterangan Lulus (SKL)', 'kategori' => 'umum'],
                ['kode' => 'umum-rapor',  'label' => 'Rapor semester 1 sampai 5',                'kategori' => 'umum'],
                $ktp,
            ],
        };
    }

    /** Seluruh dokumen yang harus diunggah untuk klaim reward ini. */
    public function semuaDokumen(): array
    {
        return array_merge(self::dokumenUmum($this->jenjang), $this->dokumenKhusus());
    }
}
