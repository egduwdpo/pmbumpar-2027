<?php

namespace Database\Seeders;

use App\Models\TarifJenjang;
use Illuminate\Database\Seeder;

/**
 * Tarif per jenjang ditetapkan Biro Keuangan (SOP Bagian E).
 * S1 = Rp300.000 mengikuti simulasi. S2/S3 BELUM ADA DATA: nilai di bawah hanya penampung,
 * ganti sesuai keputusan Biro Keuangan. Biaya formulir null = "belum ditetapkan".
 */
class TarifJenjangSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['S1' => 300000, 'S2' => 300000, 'S3' => 300000] as $jenjang => $registrasi) {
            TarifJenjang::firstOrCreate(
                ['jenjang' => $jenjang],
                ['registrasi_ulang' => $registrasi, 'formulir' => null]
            );
        }
    }
}
