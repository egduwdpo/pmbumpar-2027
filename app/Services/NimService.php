<?php

namespace App\Services;

use App\Models\ProgramStudy;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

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

    public function terbitkanRpl(string $noDaftar, string $kodeProdi, array $biodata = []): string
    {
        self::ensureBiodataColumns();

        return DB::transaction(function () use ($noDaftar, $kodeProdi, $biodata) {
            $dasar = $this->dasar($kodeProdi);
            $this->kunciCounter($dasar); // antre dulu, baru cek

            $bioFields = array_filter([
                'jalur'            => $biodata['jalur'] ?? 'RPL',
                'skema'            => $biodata['skema'] ?? null,
                'nama_lengkap'     => $biodata['nama_lengkap'] ?? null,
                'nik'              => $biodata['nik'] ?? null,
                'jenis_kelamin'    => $biodata['jenis_kelamin'] ?? null,
                'tempat_lahir'     => $biodata['tempat_lahir'] ?? null,
                'tanggal_lahir'    => $biodata['tanggal_lahir'] ?? null,
                'agama'            => $biodata['agama'] ?? null,
                'no_hp'            => $biodata['no_hp'] ?? null,
                'email'            => $biodata['email'] ?? null,
                'alamat'           => $biodata['alamat'] ?? null,
                'asal_pendidikan'  => $biodata['asal_pendidikan'] ?? null,
                'jenjang_asal'     => $biodata['jenjang_asal'] ?? null,
                'jurusan_asal'     => $biodata['jurusan_asal'] ?? null,
                'tahun_lulus_asal' => $biodata['tahun_lulus_asal'] ?? null,
            ], fn ($v) => $v !== null && $v !== '');

            if (Schema::hasColumn('nim_rpl', 'nama') && ! empty($biodata['nama_lengkap'])) {
                $bioFields['nama'] = $biodata['nama_lengkap'];
            }
            if (Schema::hasColumn('nim_rpl', 'no_whatsapp') && ! empty($biodata['no_hp'])) {
                $bioFields['no_whatsapp'] = $biodata['no_hp'];
            }

            $ada = DB::table('nim_rpl')->where('no_daftar', $noDaftar)->value('nim');
            if ($ada) {
                if (! empty($bioFields)) {
                    DB::table('nim_rpl')->where('no_daftar', $noDaftar)->update(
                        array_merge($bioFields, ['updated_at' => now()])
                    );
                }

                return $ada; // permintaan ulang = NIM sama
            }

            $nim = '1' . $this->nimBerikutnya($dasar);
            DB::table('nim_rpl')->insert(array_merge([
                'no_daftar'  => $noDaftar,
                'kode_prodi' => $kodeProdi,
                'nim'        => $nim,
                'created_at' => now(),
                'updated_at' => now(),
            ], $bioFields));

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

    /**
     * Tambahkan kolom biodata di tabel nim_rpl secara otomatis jika belum ada,
     * sehingga tetap aman walau server belum menjalankan `php artisan migrate`.
     */
    public static function ensureBiodataColumns(): void
    {
        if (! Schema::hasTable('nim_rpl') || (Schema::hasColumn('nim_rpl', 'nama_lengkap') && Schema::hasColumn('nim_rpl', 'alamat'))) {
            return;
        }

        Schema::table('nim_rpl', function (Blueprint $t) {
            if (! Schema::hasColumn('nim_rpl', 'jalur')) {
                $t->string('jalur', 30)->default('RPL')->after('nim');
            }
            if (! Schema::hasColumn('nim_rpl', 'skema')) {
                $t->string('skema', 50)->nullable()->after('jalur');
            }
            if (! Schema::hasColumn('nim_rpl', 'nama_lengkap')) {
                $t->string('nama_lengkap', 150)->nullable()->after('skema');
            }
            if (! Schema::hasColumn('nim_rpl', 'nik')) {
                $t->string('nik', 30)->nullable()->after('nama_lengkap');
            }
            if (! Schema::hasColumn('nim_rpl', 'jenis_kelamin')) {
                $t->string('jenis_kelamin', 5)->nullable()->after('nik');
            }
            if (! Schema::hasColumn('nim_rpl', 'tempat_lahir')) {
                $t->string('tempat_lahir', 100)->nullable()->after('jenis_kelamin');
            }
            if (! Schema::hasColumn('nim_rpl', 'tanggal_lahir')) {
                $t->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            }
            if (! Schema::hasColumn('nim_rpl', 'agama')) {
                $t->string('agama', 30)->nullable()->after('tanggal_lahir');
            }
            if (! Schema::hasColumn('nim_rpl', 'no_hp')) {
                $t->string('no_hp', 30)->nullable()->after('agama');
            }
            if (! Schema::hasColumn('nim_rpl', 'email')) {
                $t->string('email', 150)->nullable()->after('no_hp');
            }
            if (! Schema::hasColumn('nim_rpl', 'alamat')) {
                $t->text('alamat')->nullable()->after('email');
            }
            if (! Schema::hasColumn('nim_rpl', 'asal_pendidikan')) {
                $t->string('asal_pendidikan', 150)->nullable()->after('alamat');
            }
            if (! Schema::hasColumn('nim_rpl', 'jenjang_asal')) {
                $t->string('jenjang_asal', 30)->nullable()->after('asal_pendidikan');
            }
            if (! Schema::hasColumn('nim_rpl', 'jurusan_asal')) {
                $t->string('jurusan_asal', 120)->nullable()->after('jenjang_asal');
            }
            if (! Schema::hasColumn('nim_rpl', 'tahun_lulus_asal')) {
                $t->string('tahun_lulus_asal', 10)->nullable()->after('jurusan_asal');
            }
        });
    }
}