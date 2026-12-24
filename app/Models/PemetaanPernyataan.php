<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PemetaanPernyataan extends Model
{
    protected $table = 'pemetaan_pernyataans';

    protected $fillable = ['nomor', 'aspek', 'teks', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];
}
