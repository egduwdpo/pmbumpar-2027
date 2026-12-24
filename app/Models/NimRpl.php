<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NimRpl extends Model
{
    protected $table = 'nim_rpl';

    protected $fillable = [
        'no_daftar',
        'nama',
        'nama_lengkap',
        'email',
        'no_whatsapp',
        'no_hp',
        'nik',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'alamat',
        'asal_pendidikan',
        'jenjang_asal',
        'jurusan_asal',
        'tahun_lulus_asal',
        'kode_prodi',
        'nim',
        'jalur',
        'skema',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function programStudi(): BelongsTo
    {
        return $this->belongsTo(ProgramStudy::class, 'kode_prodi', 'kodeProdi');
    }
}
