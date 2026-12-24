<?php

namespace App\Models\Concerns;

use App\Models\ProgramStudy;
use App\Models\User;
use Illuminate\Support\Str;

/** Semua aturan hak akses staf ada di sini. */
trait AksesStaf
{
    /** Halaman yang bisa dicentang: kunci => [label, pola route]. */
    public static function daftarHalaman(): array
    {
        return [
            'dashboard'     => ['Dashboard', 'admin.dashboard'],
            'pendaftar'     => ['Pendaftar', ['admin.pendaftar.*', 'admin.pendaftar-rpl*']],
            'reward'        => ['Verifikasi Reward', 'admin.reward.*'],
            'pembayaran'    => ['Pembayaran', 'admin.pembayaran'],
            'pemetaan'      => ['Pemetaan Potensi', 'admin.pemetaan.*'],
            'guidebook'     => ['Guidebook', 'admin.guidebook.*'],
            'program-studi' => ['Kelola Program Studi', 'admin.program-studi.*'],
            'pengaturan'    => ['Pengaturan', 'admin.pengaturan.*'],
            'landing-page'  => ['Halaman Utama', 'admin.landing-page.*'],
        ];
    }

    /** Halaman yang boleh diberikan ke suatu peran. Fakultas/prodi hanya halaman yang datanya sudah difilter. */
    public static function halamanTersedia(string $role): array
    {
        return in_array($role, ['admin-fakultas', 'admin-prodi'], true)
            ? ['pendaftar', 'reward']
            : array_keys(static::daftarHalaman());
    }

    public static function aksesBawaan(string $role): array
    {
        return $role === 'keuangan' ? ['pembayaran'] : static::halamanTersedia($role);
    }

    public function initializeAksesStaf(): void
    {
        $this->mergeCasts(['hak_akses' => 'array']);
    }

    public function halamanDiizinkan(): array
    {
        if (! $this->isStaf()) {
            return [];
        }
        if ($this->role === 'super-admin') {
            return array_keys(static::daftarHalaman());
        }

        return array_values(array_intersect(
            $this->hak_akses ?? static::aksesBawaan($this->role),
            static::halamanTersedia($this->role)
        ));
    }

    public function bolehAkses(string $route): bool
    {
        if ($this->role === 'super-admin') {
            return true;
        }

        foreach ($this->halamanDiizinkan() as $kunci) {
            if (Str::is(static::daftarHalaman()[$kunci][1], $route)) {
                return true;
            }
        }

        return false; // termasuk Kelola Admin: khusus super-admin
    }

    public function halamanAwal(): string
    {
        return match ($this->halamanDiizinkan()[0] ?? 'dashboard') {
            'pembayaran' => 'admin.pembayaran',
            'dashboard'  => 'admin.dashboard',
            default      => 'admin.' . $this->halamanDiizinkan()[0] . '.index',
        };
    }

    public function scopeTerlihatOleh($query, User $staf)
    {
        return match ($staf->role) {
            'admin-prodi'    => $query->where('users.pilihan_1', $staf->kode_prodi ?: '-'),
            'admin-fakultas' => $query->whereIn('users.pilihan_1',
                ProgramStudy::where('fakultas', $staf->fakultas ?: '-')->select('kodeProdi')),
            default          => $query,
        };
    }

    public function bisaMelihat(User $pendaftar): bool
    {
        return User::whereKey($pendaftar->id)->where('users.role', 'user')->terlihatOleh($this)->exists();
    }

    public function bolehHapusPendaftar(?User $pendaftar = null): bool
    {
        if (! in_array($this->role, ['super-admin', 'admin-fakultas', 'admin-prodi'], true)) {
            return false;
        }

        return $pendaftar === null || $this->bisaMelihat($pendaftar);
    }

    public function bolehExportRpl(): bool
    {
        return in_array($this->role, ['super-admin', 'admin-fakultas', 'admin-prodi'], true);
    }
}
