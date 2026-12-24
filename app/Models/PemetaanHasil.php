<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PemetaanHasil extends Model
{
    protected $table = 'pemetaan_hasils';

    protected $fillable = ['user_id', 'status', 'mulai_at', 'selesai_at', 'jawaban', 'skor', 'rekomendasi'];

    protected $casts = [
        'mulai_at'    => 'datetime',
        'selesai_at'  => 'datetime',
        'jawaban'     => 'array',
        'skor'        => 'array',
        'rekomendasi' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
