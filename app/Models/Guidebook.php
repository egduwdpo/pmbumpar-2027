<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Guidebook extends Model
{
    /** Disk privat: berkas hanya bisa dibuka lewat controller (harus login). */
    public const DISK = 'local';

    protected $fillable = ['judul', 'path', 'nama_asli', 'ekstensi', 'ukuran', 'is_active', 'diunggah_oleh'];

    protected $casts = ['is_active' => 'boolean', 'ukuran' => 'integer'];

    /**
     * Guidebook yang sedang aktif DAN berkasnya benar-benar ada.
     * Selama null, panel/pop-up/pengingat tidak ditayangkan (SOP Catatan 6).
     */
    public static function aktif(): ?self
    {
        $g = static::where('is_active', true)->latest('id')->first();

        return ($g && Storage::disk(self::DISK)->exists($g->path)) ? $g : null;
    }

    public function aktivitas()
    {
        return $this->hasMany(GuidebookAktivitas::class, 'guidebook_id');
    }

    public function adalahPdf(): bool
    {
        return $this->ekstensi === 'pdf';
    }

    public function namaUnduh(): string
    {
        return \Illuminate\Support\Str::slug($this->judul) . '.' . $this->ekstensi;
    }

    public function ukuranBaca(): string
    {
        $b = (int) $this->ukuran;

        return $b >= 1048576 ? number_format($b / 1048576, 1, ',', '.') . ' MB' : number_format(max($b, 1) / 1024, 0, ',', '.') . ' KB';
    }
}
