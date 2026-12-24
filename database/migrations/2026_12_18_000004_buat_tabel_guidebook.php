<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * FILE 4 - Guidebook yang diunggah admin (PDF/Word/dll.) dan catatan aktivitas pembukaannya.
 * Aman dijalankan di database yang sudah ada maupun baru.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('guidebooks')) {
            Schema::create('guidebooks', function (Blueprint $t) {
                $t->id();
                $t->string('judul');
                $t->string('path');                         // lokasi di disk 'local' (storage/app/private/guidebook)
                $t->string('nama_asli');
                $t->string('ekstensi', 10);
                $t->unsignedBigInteger('ukuran')->default(0);
                $t->boolean('is_active')->default(false);   // hanya satu yang aktif; itulah yang tampil ke pendaftar
                $t->unsignedBigInteger('diunggah_oleh')->nullable();
                $t->timestamps();
            });
        }

        if (! Schema::hasTable('guidebook_aktivitas')) {
            Schema::create('guidebook_aktivitas', function (Blueprint $t) {
                $t->id();
                $t->unsignedBigInteger('user_id');
                $t->unsignedBigInteger('guidebook_id')->nullable();
                // popup_dilihat | baca_sekarang | nanti_saja | kunjungi | buka_file | unduh | menu1_dibuka
                $t->string('aksi', 30);
                $t->string('sumber', 20)->nullable();       // panel | popup | pengingat | reward
                $t->timestamp('created_at')->useCurrent();

                $t->index(['user_id', 'aksi']);
                $t->index(['aksi', 'created_at']);
            });
        }
    }

    public function down(): void
    {
        // Sengaja kosong agar rollback tidak menghapus data.
    }
};
