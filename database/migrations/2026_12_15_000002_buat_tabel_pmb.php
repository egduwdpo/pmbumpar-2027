<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** FILE 2 dari 2 - Tabel khusus alur PMB Rev 01: reward, tarif, asal institusi, pemetaan potensi. */
return new class extends Migration
{
    public function up(): void
    {
        // Matriks reward = Lampiran 1-3 SK Rektor 719/KEP/II.3.AU/B/2026
        Schema::create('rewards', function (Blueprint $t) {
            $t->id();
            $t->string('jenjang', 10);
            $t->unsignedSmallInteger('urutan');
            $t->string('nomor_sk', 10)->nullable();
            $t->string('nama');
            $t->text('sasaran');
            $t->json('dokumen_khusus')->nullable();
            $t->boolean('gratis_formulir')->default(false);
            $t->boolean('gratis_registrasi')->default(false);
            $t->unsignedTinyInteger('potongan_persen')->nullable();
            $t->string('apresiasi_tambahan')->nullable();
            $t->boolean('manual_approval')->default(false);
            $t->boolean('bintang')->default(false);
            $t->text('catatan')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();

            $t->unique(['jenjang', 'urutan']);
        });

        Schema::create('tarif_jenjangs', function (Blueprint $t) {
            $t->id();
            $t->string('jenjang', 10)->unique();
            $t->decimal('registrasi_ulang', 15, 2)->default(0);
            $t->decimal('formulir', 15, 2)->nullable();       // null = belum ditetapkan
            $t->timestamps();
        });

        Schema::create('asal_institusis', function (Blueprint $t) {
            $t->id();
            $t->string('tipe', 15);                           // sekolah | universitas
            $t->string('nama');
            $t->string('npsn', 20)->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();

            $t->index(['tipe', 'nama']);
        });

        Schema::create('pemetaan_pernyataans', function (Blueprint $t) {
            $t->id();
            $t->unsignedSmallInteger('nomor')->unique();
            $t->string('aspek', 40);
            $t->text('teks');
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('pemetaan_hasils', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $t->string('status', 15)->default('berjalan');    // berjalan | selesai
            $t->timestamp('mulai_at')->nullable();
            $t->timestamp('selesai_at')->nullable();
            $t->json('jawaban')->nullable();
            $t->json('skor')->nullable();
            $t->json('rekomendasi')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['pemetaan_hasils', 'pemetaan_pernyataans', 'asal_institusis', 'tarif_jenjangs', 'rewards'] as $tabel) {
            Schema::dropIfExists($tabel);
        }
    }
};
