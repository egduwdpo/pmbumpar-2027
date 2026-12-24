<?php

namespace Database\Seeders;

use App\Models\AsalInstitusi;
use Illuminate\Database\Seeder;

/**
 * Daftar pilihan asal sekolah / universitas (SOP Catatan 5).
 *
 * Isi sungguhan sebaiknya berasal dari data pokok sekolah (Dapodik / Kemendikdasmen) dan PDDikti.
 * Taruh CSV berkepala "nama,npsn" di:
 *   database/seeders/data/sekolah.csv       (jenjang S1)
 *   database/seeders/data/universitas.csv   (jenjang S2/S3)
 * lalu jalankan seeder ini. Tanpa CSV, hanya contoh di bawah yang dimasukkan.
 */
class AsalInstitusiSeeder extends Seeder
{
    public function run(): void
    {
        $this->impor('sekolah', 'sekolah.csv', [
            'SMA Muhammadiyah Parepare',
            'SMA Negeri 1 Parepare',
            'SMA Negeri 2 Parepare',
            'SMA Negeri 3 Parepare',
            'SMK Negeri 1 Parepare',
        ]);

        $this->impor('universitas', 'universitas.csv', [
            'Universitas Muhammadiyah Parepare',
            'Universitas Muhammadiyah Makassar',
            'Universitas Hasanuddin',
            'Universitas Negeri Makassar',
        ]);
    }

    private function impor(string $tipe, string $csv, array $contoh): void
    {
        $path = database_path('seeders/data/' . $csv);

        if (is_file($path) && ($h = fopen($path, 'r'))) {
            fgetcsv($h); // lewati kepala
            while (($row = fgetcsv($h)) !== false) {
                $nama = trim($row[0] ?? '');
                if ($nama === '') continue;
                AsalInstitusi::firstOrCreate(['tipe' => $tipe, 'nama' => $nama], ['npsn' => $row[1] ?? null]);
            }
            fclose($h);
            return;
        }

        foreach ($contoh as $nama) {
            AsalInstitusi::firstOrCreate(['tipe' => $tipe, 'nama' => $nama]);
        }
    }
}
