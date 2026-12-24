<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * FILE 1 dari 2 - Tabel inti: users, program_studis, biaya_pmb, registrasis, dokumens, payments, landing_page_contents.
 * Untuk database BARU (jalankan: php artisan migrate:fresh --seed).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $t) {
            $t->id();

            // akun
            $t->string('username')->unique();              // = email
            $t->string('email')->unique();
            $t->string('password');
            $t->string('nama_lengkap');
            $t->string('nik')->nullable()->unique();       // dikumpulkan di data pokok (Menu 2)
            $t->string('no_whatsapp');
            $t->string('role', 30)->default('user');       // user | super-admin | admin | admisi | keuangan | pimpinan
            $t->string('nomor_registrasi')->nullable()->unique();
            $t->boolean('is_verified')->default(false);
            $t->timestamp('email_verified_at')->nullable();
            $t->rememberToken();

            // asal sekolah (S1) / universitas (S2, S3)
            $t->unsignedBigInteger('asal_institusi_id')->nullable();
            $t->string('asal_institusi_nama')->nullable();
            $t->boolean('asal_institusi_manual')->default(false);

            // aktivasi OTP WhatsApp
            $t->string('otp_code')->nullable();            // ter-hash
            $t->timestamp('otp_expires_at')->nullable();
            $t->timestamp('otp_sent_at')->nullable();
            $t->unsignedTinyInteger('otp_attempts')->default(0);

            // guidebook
            $t->timestamp('guidebook_popup_seen_at')->nullable();
            $t->timestamp('guidebook_opened_at')->nullable();

            // Menu 1
            $t->string('jenjang', 10)->nullable();
            $t->string('pilihan_1', 50)->nullable()->index();
            $t->string('pilihan_2', 50)->nullable();

            // Menu 2
            $t->unsignedBigInteger('reward_id')->nullable()->index();
            $t->string('reward_status', 30)->nullable()->index(); // belum_diunggah | menunggu_verifikasi | tidak_terverifikasi | terverifikasi
            $t->text('reward_catatan')->nullable();
            $t->unsignedTinyInteger('reward_potongan_override')->nullable();
            $t->timestamp('reward_diklaim_at')->nullable();
            $t->timestamp('reward_dikirim_at')->nullable();
            $t->timestamp('reward_diverifikasi_at')->nullable();
            $t->unsignedBigInteger('reward_verifikator_id')->nullable();

            // Menu 3 & NIM
            $t->string('status_registrasi', 20)->nullable(); // lunas | dibebaskan
            $t->timestamp('registrasi_at')->nullable();
            $t->string('nim')->nullable()->unique();
            $t->string('nomor_bukti')->nullable();

            // Menu 4
            $t->boolean('is_pemetaan_selesai')->default(false);

            $t->timestamps();
        });

        Schema::create('program_studis', function (Blueprint $t) {
            $t->string('kodeProdi')->primary();
            $t->string('namaProdi');
            $t->string('jenjang');
            $t->string('fakultas');
            $t->integer('kuota')->default(0);
            $t->double('passingGrade', 8, 2)->nullable();
            $t->timestamps();
        });

        Schema::create('biaya_pmb', function (Blueprint $t) {
            $t->id();
            $t->year('tahun');
            $t->string('kodeProdi', 50);
            $t->decimal('biaya_pendaftaran', 15, 2)->default(0);
            $t->decimal('biaya_ukt', 15, 2)->nullable();      // biaya pendidikan per semester
            $t->timestamp('created_at')->useCurrent();

            $t->foreign('kodeProdi')->references('kodeProdi')->on('program_studis')->onDelete('cascade');
            $t->index(['tahun', 'kodeProdi']);
        });

        // Data pokok mahasiswa (Menu 2)
        Schema::create('registrasis', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $t->text('alamat')->nullable();                   // "jalan, desa, kecamatan, kabupaten, provinsi"
            $t->string('nisn', 20)->nullable();
            $t->string('nama_ayah')->nullable();
            $t->string('nama_ibu')->nullable();
            $t->string('pekerjaan_ayah')->nullable();
            $t->string('pekerjaan_ibu')->nullable();
            $t->string('no_hp_ortu', 30)->nullable();
            $t->timestamps();
        });

        Schema::create('dokumens', function (Blueprint $t) {
            $t->id('idDokumen');
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->string('jenisDokumen');
            $t->string('namaFile');
            $t->string('formatFile');
            $t->string('urlFile');
            $t->date('tanggalUpload');
            $t->boolean('statusVerifikasi')->default(false);
            $t->text('catatanVerifikasi')->nullable();
            $t->string('kategori', 20)->nullable();           // umum | reward
            $t->string('kode', 120)->nullable();
            $t->string('status_berkas', 20)->default('menunggu'); // menunggu | diterima | ditolak
            $t->timestamps();

            $t->index(['user_id', 'kode']);
        });

        Schema::create('payments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->string('order_id')->unique();
            $t->decimal('jumlah', 15, 2);
            $t->string('tipe_pembayaran', 30)->default('registrasi');
            $t->string('status_transaksi', 20)->default('pending'); // pending | settlement | expire | cancel | deny
            $t->longText('payload')->nullable();
            $t->timestamps();
        });

        // Konten halaman utama (landing)
        Schema::create('landing_page_contents', function (Blueprint $t) {
            $t->id();
            $t->string('section');
            $t->string('key');
            $t->text('value')->nullable();
            $t->string('type')->default('text');
            $t->timestamps();

            $t->unique(['section', 'key']);
        });
    }

    public function down(): void
    {
        foreach (['landing_page_contents', 'payments', 'dokumens', 'registrasis', 'biaya_pmb', 'program_studis', 'users'] as $tabel) {
            Schema::dropIfExists($tabel);
        }
    }
};
