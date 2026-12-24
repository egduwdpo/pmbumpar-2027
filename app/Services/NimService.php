<?php

namespace App\Services;

use App\Models\ProgramStudy;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Penerbitan NIM untuk PMB dan RPL, memakai SATU penghitung (tabel nim_counters).
 * Format: "22" + digit terakhir tahun angkatan + kodeProdi + urut 3 digit.
 */
class NimService
{
    public function terbitkan(User $user, string $status): string
    {
        if (! in_array($status, ['lunas', 'dibebaskan'], true)) {
            throw new \InvalidArgumentException('Status registrasi harus lunas atau dibebaskan.');
        }

        return DB::transaction(function () use ($user, $status) {
            $u = User::whereKey($user->id)->lockForUpdate()->firstOrFail();

            if (! empty($u->nim)) {
                return $u->nim; // idempoten: webhook ganda tidak membuat NIM kedua
            }

            $prodi = ProgramStudy::where('kodeProdi', $u->pilihan_1)->first();
            if (! $prodi) {
                throw new \RuntimeException("Program studi {$u->pilihan_1} tidak ditemukan.");
            }

            $nim = $this->nimBerikutnya($this->dasar($prodi->kodeProdi));

            $seq = User::whereNotNull('nomor_bukti')->count() + 1;
            $nomorBukti = str_replace(
                ['{seq}', '{tahun}'],
                [str_pad((string) $seq, 3, '0', STR_PAD_LEFT), config('pmb.tahun_angkatan')],
                config('pmb.nomor_bukti_format')
            );

            $u->forceFill([
                'nim'               => $nim,
                'status_registrasi' => $status,
                'registrasi_at'     => now(),
                'nomor_bukti'       => $nomorBukti,
            ])->save();

            Log::info('[NIM] terbit', ['user_id' => $u->id, 'nim' => $nim, 'status' => $status]);

            return $nim;
        }, 3);
    }

    public function terbitkanRpl(string $noDaftar, string $kodeProdi): string
    {
        return DB::transaction(function () use ($noDaftar, $kodeProdi) {
            $dasar = $this->dasar($kodeProdi);
            $this->kunciCounter($dasar); // antre dulu, baru cek

            $ada = DB::table('nim_rpl')->where('no_daftar', $noDaftar)->value('nim');
            if ($ada) {
                return $ada; // permintaan ulang = NIM sama
            }

            $nim = '1' . $this->nimBerikutnya($dasar);
            DB::table('nim_rpl')->insert([
                'no_daftar'  => $noDaftar,
                'kode_prodi' => $kodeProdi,
                'nim'        => $nim,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            Log::info('[NIM RPL] terbit', ['no_daftar' => $noDaftar, 'nim' => $nim]);

            return $nim;
        }, 3);
    }

    public function dasar(string $kodeProdi): string
    {
        $prefix = config('pmb.nim_prefix') ?: ('22' . substr((string) config('pmb.tahun_angkatan'), -1));

        return $prefix . $kodeProdi;
    }

    /** Urutan terbesar yang sudah terpakai, dari penghitung maupun tabel users. */
    public function terakhir(string $dasar, ?int $counter = null): int
    {
        $counter ??= (int) DB::table('nim_counters')->where('dasar', $dasar)->value('terakhir');

        $diUsers = User::where('nim', 'like', $dasar . '%')
            ->pluck('nim')
            ->map(fn ($n) => (int) substr($n, strlen($dasar)))
            ->max() ?? 0;

        return max($counter, $diUsers);
    }

    /** Kunci baris penghitung sampai transaksi selesai. */
    private function kunciCounter(string $dasar): int
    {
        DB::table('nim_counters')->insertOrIgnore(['dasar' => $dasar, 'terakhir' => 0]);

        return (int) DB::table('nim_counters')->where('dasar', $dasar)->lockForUpdate()->value('terakhir');
    }

    private function nimBerikutnya(string $dasar): string
    {
        $urut = $this->terakhir($dasar, $this->kunciCounter($dasar)) + 1;
        if ($urut > 999) {
            throw new \RuntimeException('Nomor urut prodi sudah penuh.');
        }
        DB::table('nim_counters')->where('dasar', $dasar)->update(['terakhir' => $urut]);

        return $dasar . str_pad((string) $urut, 3, '0', STR_PAD_LEFT);
    }
}
