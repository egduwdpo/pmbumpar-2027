<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * FILE 3 - Tambahan setelah rilis awal. Aman dijalankan di database yang sudah ada maupun baru
 * (setiap tabel/kolom diperiksa dulu).
 *  - tabel pengaturans        : saklar tutup/buka pendaftaran
 *  - registrasis.jenis_kelamin: untuk statistik dan pelaporan
 *  - biaya_pmb.biaya_registrasi: biaya registrasi ulang khusus per prodi (kosong = ikut tarif jenjang)
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pengaturans')) {
            Schema::create('pengaturans', function (Blueprint $t) {
                $t->string('key')->primary();
                $t->text('value')->nullable();
                $t->timestamps();
            });
        }

        DB::table('pengaturans')->insertOrIgnore([
            'key' => 'pendaftaran_dibuka', 'value' => '1', 'created_at' => now(), 'updated_at' => now(),
        ]);

        if (! Schema::hasColumn('registrasis', 'jenis_kelamin')) {
            Schema::table('registrasis', fn (Blueprint $t) => $t->string('jenis_kelamin', 1)->nullable()->after('nisn'));
        }

        if (! Schema::hasColumn('biaya_pmb', 'biaya_registrasi')) {
            Schema::table('biaya_pmb', fn (Blueprint $t) => $t->decimal('biaya_registrasi', 15, 2)->nullable()->after('biaya_ukt'));
        }
    }

    public function down(): void
    {
        // Sengaja kosong agar rollback tidak menghapus data.
    }
};
