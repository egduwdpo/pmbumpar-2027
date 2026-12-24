<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AsalInstitusi extends Model
{
    protected $table = 'asal_institusis';

    protected $fillable = ['tipe', 'nama', 'npsn', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];
}
