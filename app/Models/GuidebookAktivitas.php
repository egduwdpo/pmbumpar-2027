<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Catatan pemantauan guidebook (SOP langkah 12): siapa membuka apa, dan kapan. */
class GuidebookAktivitas extends Model
{
    public const UPDATED_AT = null;

    protected $table = 'guidebook_aktivitas';

    protected $fillable = ['user_id', 'guidebook_id', 'aksi', 'sumber'];

    protected $casts = ['created_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** $sekali = true: hanya dicatat bila pengguna ini belum pernah melakukan aksi yang sama. */
    public static function catat($user, string $aksi, ?int $guidebookId = null, ?string $sumber = null, bool $sekali = false): void
    {
        $uid = is_object($user) ? $user->id : $user;

        if ($sekali && static::where('user_id', $uid)->where('aksi', $aksi)->exists()) {
            return;
        }

        static::create(['user_id' => $uid, 'guidebook_id' => $guidebookId, 'aksi' => $aksi, 'sumber' => $sumber]);
    }
}
