<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Pengaturan sederhana key-value (saat ini: saklar pendaftaran). */
class Pengaturan extends Model
{
    protected $table = 'pengaturans';
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['key', 'value'];

    /** Memoisasi per-request agar tidak query berulang saat banyak view memanggilnya. */
    private static array $memo = [];

    public static function ambil(string $key, ?string $default = null): ?string
    {
        if (array_key_exists($key, self::$memo)) {
            return self::$memo[$key];
        }

        try {
            $row = static::find($key);
        } catch (\Throwable $e) {
            return $default; // tabel belum ada (migrasi belum dijalankan): jangan merusak halaman utama
        }

        return self::$memo[$key] = $row?->value ?? $default;
    }

    public static function simpan(string $key, string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        self::$memo[$key] = $value;
    }

    public static function pendaftaranDibuka(): bool
    {
        return self::ambil('pendaftaran_dibuka', '1') === '1';
    }
}
