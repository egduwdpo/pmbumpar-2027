<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActivationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminGuidebookController;
use App\Http\Controllers\AdminPengaturanController;
use App\Http\Controllers\AdminRewardController;
use App\Http\Controllers\AuthLoginController;
use App\Http\Controllers\AuthRegisterController;
use App\Http\Controllers\GuidebookController;
use App\Http\Controllers\LandingPageContentController;
use App\Http\Controllers\MahasiswaDashboardController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\ProgramStudiController;
use App\Http\Controllers\PemetaanController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\RegistrasiController;
use App\Http\Controllers\RewardController;
use App\Http\Controllers\SiakadApiController;
use App\Http\Controllers\VerificationController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\PendaftaranTerbuka;
use App\Http\Middleware\PmbMenuGate;
use App\Http\Controllers\AdminUserController;

/*
|--------------------------------------------------------------------------
| 1. HALAMAN UTAMA (landing) - tidak diubah
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => view('welcome'));

Route::get('/berita/{index}', [LandingPageContentController::class, 'showNews'])
    ->name('news.show')->where('index', '[0-9]+');

Route::get('/brosur-pmb/download/{index?}', [LandingPageContentController::class, 'downloadBrosur'])
    ->name('brosur.download')->where('index', '[0-9]+');

/*
|--------------------------------------------------------------------------
| 2. PENDAFTARAN & MASUK
|--------------------------------------------------------------------------
*/
// Ketiganya diblokir saat pendaftaran ditutup (Admin > Pengaturan). Login & aktivasi tetap terbuka.
Route::middleware(PendaftaranTerbuka::class)->group(function () {
    Route::get('/register', [AuthRegisterController::class, 'showRegisterForm'])->name('register.form');        // pilih Reguler / RPL
    Route::get('/daftar/reguler', [AuthRegisterController::class, 'showRegulerForm'])->name('register.reguler'); // buat akun
    Route::post('/register', [AuthRegisterController::class, 'register'])->name('register');
});
Route::get('/api/institusi', [AuthRegisterController::class, 'institusi'])->name('api.institusi');

Route::get('/aktivasi', [ActivationController::class, 'show'])->name('aktivasi.show');
Route::post('/aktivasi', [ActivationController::class, 'verify'])->name('aktivasi.verify')->middleware('throttle:10,1');
Route::post('/aktivasi/kirim-ulang', [ActivationController::class, 'resend'])->name('aktivasi.resend')->middleware('throttle:5,1');
Route::get('/email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->middleware('signed')->name('verification.verify');

Route::get('/login', [AuthLoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthLoginController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthLoginController::class, 'logout'])->name('logout');

// Reset passwor
use App\Http\Controllers\PasswordResetController;

Route::controller(PasswordResetController::class)->group(function () {
    Route::get('/reset-password', 'showRequestForm')->name('reset.request');
    Route::post('/reset-password/kirim-kode', 'sendCode')->name('reset.send')->middleware('throttle:5,1');
    Route::get('/reset-password/verifikasi', 'showResetForm')->name('reset.verify');
    Route::post('/reset-password/verifikasi', 'reset')->name('reset.update')->middleware('throttle:10,1');
    Route::post('/reset-password/kirim-ulang', 'resendCode')->name('reset.resend')->middleware('throttle:5,1');
});

/*
|--------------------------------------------------------------------------
| 3. ENDPOINT PUBLIK TEKNIS
|--------------------------------------------------------------------------
*/
Route::post('/midtrans/webhook', [MidtransWebhookController::class, 'handle'])->name('midtrans.webhook');
Route::get('/verifikasi-bukti/{nim}/{kode}', [RegistrasiController::class, 'verifikasi'])->name('bukti.verifikasi'); // dari kode QR
Route::get('/api/siakad/mahasiswa/{nim}', [SiakadApiController::class, 'show'])->name('api.siakad.mahasiswa');       // Bearer token

/*
|--------------------------------------------------------------------------
| 4. ALUR PENDAFTAR (Dashboard + Menu 1-4)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/mahasiswa/dashboard', [MahasiswaDashboardController::class, 'index'])->name('mahasiswa.dashboard');

    // Guidebook: halaman baca, tombol "Baca Sekarang", "Nanti saja", dan berkasnya (semua mencatat aktivitas)
    Route::get('/guidebook', [GuidebookController::class, 'show'])->name('guidebook.show');
    Route::get('/guidebook/baca', [GuidebookController::class, 'baca'])->name('guidebook.baca');
    Route::post('/guidebook/nanti', [GuidebookController::class, 'nanti'])->name('guidebook.nanti');
    Route::get('/guidebook/berkas', [GuidebookController::class, 'berkas'])->name('guidebook.berkas');
    Route::get('/guidebook/unduh', [GuidebookController::class, 'unduh'])->name('guidebook.unduh');

    // Daftar wilayah Indonesia (diteruskan dari API gratis emsifa, di-cache 30 hari)
    Route::get('/wilayah/{type}/{id?}', function ($type, $id = null) {
        $base = 'https://emsifa.github.io/api-wilayah-indonesia/api';
        $url = match ($type) {
            'provinsi'  => "$base/provinces.json",
            'kabupaten' => "$base/regencies/" . (int) $id . ".json",
            'kecamatan' => "$base/districts/" . (int) $id . ".json",
            'desa'      => "$base/villages/" . (int) $id . ".json",
            default     => abort(404),
        };

        $data = Cache::remember('wilayah:' . md5($url), now()->addDays(30), function () use ($url) {
            $r = Http::timeout(10)->retry(2, 300)->get($url);
            return $r->successful() ? $r->json() : null;
        });

        if ($data === null) {
            Cache::forget('wilayah:' . md5($url));
            return response()->json([], 502);
        }

        return response()->json($data);
    })->where('type', 'provinsi|kabupaten|kecamatan|desa')->where('id', '[0-9]+')->middleware('throttle:60,1')->name('wilayah');

    // Menu 1 - Pilih Prodi
    Route::get('/pilih-prodi', [ProdiController::class, 'show'])->name('prodi.view');
    Route::post('/prodi/store', [ProdiController::class, 'store'])->name('prodi.store');

    // Menu 2 - Klaim Reward (terbuka setelah Menu 1)
    Route::middleware(PmbMenuGate::class . ':2')->prefix('reward')->name('reward.')->group(function () {
        Route::get('/', [RewardController::class, 'index'])->name('index');
        Route::post('/klaim', [RewardController::class, 'klaim'])->name('klaim');
        Route::get('/berkas', [RewardController::class, 'berkas'])->name('berkas');
        Route::post('/berkas', [RewardController::class, 'simpanBerkas'])->name('berkas.simpan');
        Route::post('/data-pokok', [RewardController::class, 'dataPokok'])->name('data-pokok');
        Route::get('/status', [RewardController::class, 'status'])->name('status');
        Route::get('/dokumen/{id}', [RewardController::class, 'lihatDokumen'])->name('dokumen');
    });

    // Menu 3 - Registrasi Ulang (terbuka setelah reward terverifikasi)
    Route::middleware(PmbMenuGate::class . ':3')->group(function () {
        Route::get('/registrasi', [RegistrasiController::class, 'index'])->name('registrasi.index');
        Route::post('/registrasi/konfirmasi', [RegistrasiController::class, 'konfirmasi'])->name('registrasi.konfirmasi');
        Route::post('/registrasi/bayar', [RegistrasiController::class, 'bayar'])->name('registrasi.bayar');
        Route::get('/registrasi/status', [RegistrasiController::class, 'status'])->name('registrasi.status');
    });

    // NIM & bukti penerimaan (dijaga di controller: hanya bila NIM sudah terbit)
    Route::get('/selesai', [RegistrasiController::class, 'selesai'])->name('registrasi.selesai');
    Route::get('/bukti-penerimaan', [RegistrasiController::class, 'bukti'])->name('registrasi.bukti');

    // Menu 4 - Pemetaan Potensi (terbuka setelah NIM terbit)
    Route::middleware(PmbMenuGate::class . ':4')->prefix('pemetaan')->name('pemetaan.')->group(function () {
        Route::get('/', [PemetaanController::class, 'index'])->name('index');
        Route::post('/mulai', [PemetaanController::class, 'mulai'])->name('mulai');
        Route::get('/kerjakan', [PemetaanController::class, 'kerjakan'])->name('kerjakan');
        Route::post('/simpan', [PemetaanController::class, 'simpan'])->name('simpan');
        Route::post('/selesai', [PemetaanController::class, 'selesai'])->name('selesai');
        Route::get('/hasil', [PemetaanController::class, 'hasil'])->name('hasil');
    });
});

/*
|--------------------------------------------------------------------------
| 5. PANEL ADMIN (semua staf: super-admin, admin, admisi, keuangan, pimpinan)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/pendaftar', [AdminController::class, 'pendaftar'])->name('pendaftar.index');
    Route::get('/pendaftar/export', [AdminController::class, 'pendaftarExport'])->name('pendaftar.export');
    Route::get('/pendaftar/{user}', [AdminController::class, 'pendaftarShow'])->name('pendaftar.show');
    Route::delete('/pendaftar/{user}', [AdminController::class, 'pendaftarDestroy'])->name('pendaftar.destroy');
    Route::get('pendaftar-rpl', [\App\Http\Controllers\Admin\RplPendaftarController::class, 'index'])
        ->name('pendaftar-rpl');
    Route::get('pendaftar-rpl/export', [\App\Http\Controllers\Admin\RplPendaftarController::class, 'export'])
        ->name('pendaftar-rpl.export');

    Route::get('/reward', [AdminRewardController::class, 'index'])->name('reward.index');
    Route::get('/reward/dokumen/{dokumen}', [AdminRewardController::class, 'dokumen'])->name('reward.dokumen');
    Route::get('/reward/{user}', [AdminRewardController::class, 'show'])->name('reward.show');
    Route::post('/reward/{user}/putuskan', [AdminRewardController::class, 'putuskan'])->name('reward.putuskan');

    Route::get('/pembayaran', [AdminController::class, 'pembayaran'])->name('pembayaran');
    Route::get('/pemetaan', [AdminController::class, 'pemetaan'])->name('pemetaan.index');

    // Guidebook: unggah, aktifkan, dan pantau pembukaan
    Route::prefix('guidebook')->name('guidebook.')->group(function () {
        Route::get('/', [AdminGuidebookController::class, 'index'])->name('index');
        Route::post('/', [AdminGuidebookController::class, 'store'])->name('store');
        Route::get('/{guidebook}/berkas', [AdminGuidebookController::class, 'berkas'])->name('berkas');
        Route::post('/{guidebook}/aktifkan', [AdminGuidebookController::class, 'aktifkan'])->name('aktifkan');
        Route::post('/{guidebook}/nonaktifkan', [AdminGuidebookController::class, 'nonaktifkan'])->name('nonaktifkan');
        Route::delete('/{guidebook}', [AdminGuidebookController::class, 'destroy'])->name('destroy');
    });

    // Kelola program studi + biaya per prodi
    Route::prefix('program-studi')->name('program-studi.')->group(function () {
        Route::get('/', [ProgramStudiController::class, 'index'])->name('index');
        Route::post('/', [ProgramStudiController::class, 'store'])->name('store');
        Route::put('/{kodeProdi}', [ProgramStudiController::class, 'update'])->name('update');
        Route::delete('/{kodeProdi}', [ProgramStudiController::class, 'destroy'])->name('destroy');
    });

    Route::resource('users', AdminUserController::class)->except('show')->parameters(['users' => 'admin']);

    Route::get('/pengaturan', [AdminPengaturanController::class, 'index'])->name('pengaturan.index');
    Route::post('/pengaturan/tarif', [AdminPengaturanController::class, 'updateTarif'])->name('pengaturan.tarif');
    Route::post('/pengaturan/pendaftaran', [AdminPengaturanController::class, 'togglePendaftaran'])->name('pengaturan.pendaftaran'); // super-admin
    Route::post('/pengaturan/reward', [AdminPengaturanController::class, 'updateReward'])->name('pengaturan.reward');
    Route::post('/pengaturan/institusi', [AdminPengaturanController::class, 'tambahInstitusi'])->name('pengaturan.institusi');

    // Konten halaman utama (landing) - route asli dipertahankan
    Route::get('/landing-page', [LandingPageContentController::class, 'index'])->name('landing-page.index');
    Route::post('/landing-page/update', [LandingPageContentController::class, 'update'])->name('landing-page.update');
    Route::post('/landing-page/upload-image', [LandingPageContentController::class, 'uploadImage'])->name('landing-page.upload-image');
    Route::post('/landing-page/programs/add', [LandingPageContentController::class, 'addProgramCard'])->name('landing-page.programs.add');
    Route::delete('/landing-page/programs/{index}', [LandingPageContentController::class, 'deleteProgramCard'])->name('landing-page.programs.delete');
    Route::post('/landing-page/brosur/upload', [LandingPageContentController::class, 'uploadBrosur'])->name('landing-page.brosur.upload');
    Route::delete('/landing-page/brosur/delete', [LandingPageContentController::class, 'deleteBrosur'])->name('landing-page.brosur.delete');
    Route::delete('/landing-page/brosur/delete-image/{index}', [LandingPageContentController::class, 'deleteBrosurImage'])
        ->name('landing-page.brosur.delete-image')->where('index', '[0-9]+');
    Route::post('/landing-page/news/add', [LandingPageContentController::class, 'addNewsCard'])->name('landing-page.news.add');
    Route::put('/landing-page/news/{index}', [LandingPageContentController::class, 'updateNewsCard'])->name('landing-page.news.update');
    Route::delete('/landing-page/news/{index}', [LandingPageContentController::class, 'deleteNewsCard'])->name('landing-page.news.delete');
});
