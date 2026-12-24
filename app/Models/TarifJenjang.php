<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TarifJenjang extends Model
{
    protected $table = 'tarif_jenjangs';

    protected $fillable = ['jenjang', 'registrasi_ulang', 'formulir'];

    protected $casts = [
        'registrasi_ulang' => 'float',
        'formulir'         => 'float',
    ];

    public static function untuk(string $jenjang): self
    {
        return static::firstOrNew(['jenjang' => $jenjang], ['registrasi_ulang' => 0, 'formulir' => null]);
    }
}
