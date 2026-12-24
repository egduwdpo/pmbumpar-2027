<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Data pokok mahasiswa (NISN, alamat domisili, data orang tua). NIK ada di users.nik. */
class Registrasi extends Model
{
    protected $table = 'registrasis';

    protected $fillable = [
        'user_id', 'alamat', 'nisn', 'jenis_kelamin',
        'nama_ayah', 'nama_ibu', 'pekerjaan_ayah', 'pekerjaan_ibu', 'no_hp_ortu',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
