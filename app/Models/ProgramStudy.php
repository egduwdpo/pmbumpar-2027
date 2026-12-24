<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgramStudy extends Model
{
    protected $table = 'program_studis'; 
    
    protected $primaryKey = 'kodeProdi';
    
    public $incrementing = false; 
    
    protected $keyType = 'string';
    
    protected $fillable = [
        'kodeProdi',
        'namaProdi',
        'fakultas',
        'jenjang',
        'kuota',
    ];
    
    public $timestamps = false;
}