<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Concerns\AksesStaf; 


class User extends Authenticatable
{
    use Notifiable;
    use AksesStaf;

    /** Peran staf. Semua staf memakai panel admin yang sama (lihat AdminMiddleware). */
    public const PERAN_STAF = ['super-admin', 'admin', 'admisi', 'keuangan', 'pimpinan', 'admin-fakultas', 'admin-prodi'];

    protected $guarded = ['id'];

    protected $hidden = ['password', 'remember_token', 'otp_code'];

    protected $casts = [
        'password'                => 'hashed',
        'is_verified'             => 'boolean',
        'asal_institusi_manual'   => 'boolean',
        'is_pemetaan_selesai'     => 'boolean',
        'email_verified_at'       => 'datetime',
        'otp_expires_at'          => 'datetime',
        'otp_sent_at'             => 'datetime',
        'guidebook_popup_seen_at' => 'datetime',
        'guidebook_opened_at'     => 'datetime',
        'reward_diklaim_at'       => 'datetime',
        'reward_dikirim_at'       => 'datetime',
        'reward_diverifikasi_at'  => 'datetime',
        'registrasi_at'           => 'datetime',
    ];

    // ------------------------------------------------------------ relasi
    public function reward(): BelongsTo
    {
        return $this->belongsTo(Reward::class, 'reward_id');
    }

    public function programStudiPilihan1(): BelongsTo
    {
        return $this->belongsTo(ProgramStudy::class, 'pilihan_1', 'kodeProdi');
    }

    public function programStudiPilihan2(): BelongsTo
    {
        return $this->belongsTo(ProgramStudy::class, 'pilihan_2', 'kodeProdi');
    }

    public function dataPokok(): HasOne
    {
        return $this->hasOne(Registrasi::class, 'user_id');
    }

    public function dokumens(): HasMany
    {
        return $this->hasMany(Dokumen::class, 'user_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'user_id');
    }

    public function pemetaan(): HasOne
    {
        return $this->hasOne(PemetaanHasil::class, 'user_id');
    }

    // ------------------------------------------------------------ status menu (SOP Bagian G)
    public function isStaf(): bool
    {
        return in_array($this->role, self::PERAN_STAF, true);
    }

    /** Menu 1 tuntas: jenjang dan dua pilihan prodi tersimpan. */
    public function menu1Selesai(): bool
    {
        return ! empty($this->pilihan_1);
    }

    /** Menu 2 tuntas: berkas reward terverifikasi (reward terkunci). */
    public function menu2Selesai(): bool
    {
        return $this->reward_status === 'terverifikasi';
    }

    /** Menu 3 tuntas: registrasi LUNAS/DIBEBASKAN dan NIM terbit. */
    public function menu3Selesai(): bool
    {
        return in_array($this->status_registrasi, ['lunas', 'dibebaskan'], true) && ! empty($this->nim);
    }

    public function menu4Selesai(): bool
    {
        return (bool) $this->is_pemetaan_selesai;
    }

    /** Menu n terbuka hanya bila menu sebelumnya tuntas. */
    public function menuTerbuka(int $menu): bool
    {
        return match ($menu) {
            1 => true,
            2 => $this->menu1Selesai(),
            3 => $this->menu2Selesai(),
            4 => $this->menu3Selesai(),
            default => false,
        };
    }

    /** Tahap terakhir yang tuntas, untuk filter dan statistik admin. */
    public function tahap(): string
    {
        return match (true) {
            $this->menu4Selesai()                                 => 'Pemetaan selesai',
            $this->menu3Selesai()                                 => 'NIM terbit',
            $this->menu2Selesai()                                 => 'Reward terverifikasi',
            $this->reward_status === 'menunggu_verifikasi'        => 'Menunggu verifikasi',
            $this->reward_status === 'tidak_terverifikasi'        => 'Perlu perbaikan berkas',
            $this->reward_id !== null                             => 'Reward diklaim',
            $this->menu1Selesai()                                 => 'Prodi dipilih',
            default                                               => 'Akun dibuat',
        };
    }

    /** Persentase potongan biaya pendidikan semester 1 yang berlaku. */
    public function potonganPersenEfektif(): int
    {
        if (! $this->reward) {
            return 0;
        }

        return (int) ($this->reward_potongan_override ?? $this->reward->potongan_persen ?? 0);
    }
}
