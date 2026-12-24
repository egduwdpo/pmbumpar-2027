<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Urutan penting: program_studis dulu, baru biaya_pmb.
 * Aman diulang: seeder yang menghapus isi tabel hanya jalan bila tabelnya masih kosong.
 *
 *   php artisan db:seed
 *
 * Akun admin pertama dibuat terpisah:  php artisan pmb:admin email@umpar.ac.id "Nama" --role=super-admin
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('program_studis')->count() === 0) {
            $this->call(ProgramStudiSeeder::class);
        }
        if (DB::table('biaya_pmb')->count() === 0) {
            $this->call(BiayaPmbSeeder::class);
        }

        $this->call([
            RewardSeeder::class,
            TarifJenjangSeeder::class,
            PemetaanPernyataanSeeder::class,
            AsalInstitusiSeeder::class,
        ]);
    }
}
