<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokumen extends Model
{
    protected $table = 'dokumens';

    protected $primaryKey = 'idDokumen';

    protected $fillable = [
        'user_id', 'jenisDokumen', 'namaFile', 'formatFile', 'urlFile', 'tanggalUpload',
        'statusVerifikasi', 'catatanVerifikasi',
        'kategori', 'kode', 'status_berkas', // umum | reward ; kunci dokumen ; menunggu | diterima | ditolak
    ];

    protected $casts = [
        'tanggalUpload'    => 'date',
        'statusVerifikasi' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
