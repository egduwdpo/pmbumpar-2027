<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Registrasi;
use App\Services\NimService;
use App\Services\TagihanService;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

/** Menu 3 - Registrasi ulang, NIM, dan bukti penerimaan (SOP langkah 28-33). */
class RegistrasiController extends Controller
{
    public function __construct()
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$clientKey    = config('midtrans.client_key');
        Config::$isProduction = config('midtrans.is_production', true);
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->menu3Selesai()) {
            return redirect()->route('registrasi.selesai');
        }

        $user->load('reward');

        return view('pmb.registrasi', [
            'user'      => $user,
            'reward'    => $user->reward,
            'tagihan'   => app(TagihanService::class)->hitung($user),
            'clientKey' => config('midtrans.client_key'),
            'snapUrl'   => config('midtrans.is_production', true)
                ? 'https://app.midtrans.com/snap/snap.js'
                : 'https://app.sandbox.midtrans.com/snap/snap.js',
        ]);
    }

    /** Total Rp0 (dibebaskan reward): selesai tanpa transfer apa pun. */
    public function konfirmasi(Request $request)
    {
        $user = $request->user();
        $user->load('reward');

        if ($user->menu3Selesai()) {
            return redirect()->route('registrasi.selesai');
        }

        $tagihan = app(TagihanService::class)->hitung($user);
        if ($tagihan['total'] > 0) {
            return back()->with('error', 'Tagihan Anda belum Rp0. Selesaikan pembayaran terlebih dahulu.');
        }

        $nim = app(NimService::class)->terbitkan($user, 'dibebaskan');
        $this->beritahuNim($user->fresh(), $nim);

        return redirect()->route('registrasi.selesai');
    }

    /** Snap token untuk tagihan > 0. */
    public function bayar(Request $request)
    {
        $request->validate(['metode' => 'required|in:' . implode(',', array_keys(config('biaya_admin')))]);
        $user = $request->user()->load('reward');
        if ($user->menu3Selesai()) return response()->json(['success' => false, 'message' => 'Registrasi sudah selesai.'], 422);

        $t = app(TagihanService::class)->hitung($user);
        $items = [];
        foreach (['formulir' => 'Biaya formulir', 'registrasi' => 'Biaya registrasi ulang'] as $k => $nama) {
            if ($t[$k]['bayar'] > 0) $items[] = ['id' => strtoupper($k), 'price' => (int) $t[$k]['bayar'], 'quantity' => 1, 'name' => $nama];
        }
        $pokok = array_sum(array_column($items, 'price'));
        if ($pokok <= 0) return response()->json(['success' => false, 'message' => 'Tidak ada tagihan.'], 422);

        try { // lock: klik ganda / dua tab tidak membuat dua tagihan
            return \Illuminate\Support\Facades\Cache::lock("bayar:{$user->id}", 30)->block(5, fn () => response()->json(
                app(\App\Services\PembayaranService::class)->siapkan($user, $items, $pokok, $request->metode, $request->boolean('ganti'))
            ));
        } catch (\Throwable $e) {
            Log::error('Snap registrasi gagal: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Gagal membuat transaksi.'], 500);
        }
    }

    public function status(Request $request)
    {
        $user = $request->user();
        $bayar = app(\App\Services\PembayaranService::class);

        if (! $user->menu3Selesai()) { // cek semua tagihan yang masih terbuka
            Payment::where('user_id', $user->id)->where('tipe_pembayaran', 'registrasi')
                ->whereIn('status_transaksi', ['pending', 'challenge', 'settlement'])->get()
                ->each(fn ($p) => $bayar->sinkron($p));
            $user->refresh()->load('reward');
        }

        $ok = $user->menu3Selesai();

        return response()->json([
            'paid'     => $ok,
            'redirect' => $ok ? route('registrasi.selesai') : null,
            'aktif'    => $ok ? [] : $bayar->daftarAktif($user, (int) round(app(TagihanService::class)->hitung($user)['total'])),
        ]);
    }

    public function tandaiLunas(Payment $payment): void
    {
        app(\App\Services\PembayaranService::class)->lunas($payment);
    }

    public function selesai(Request $request)
    {
        $user = $request->user();
        abort_unless($user->menu3Selesai(), 403);
        $user->load('reward');

        return view('pmb.selesai', [
            'user'    => $user,
            'prodi'   => $user->programStudiPilihan1,
            'reward'  => $user->reward,
        ]);
    }

    /** Bukti penerimaan: halaman cetak (Simpan sebagai PDF lewat dialog cetak peramban). */
    public function bukti(Request $request)
    {
        $user = $request->user();
        abort_unless($user->menu3Selesai(), 403);
        $user->load('reward');

        return view('pmb.bukti', [
            'user'       => $user,
            'prodi'      => $user->programStudiPilihan1,
            'reward'     => $user->reward,
            'asal'       => $user->asal_institusi_nama,
            'kodeQr'     => self::kodeBukti($user->nim),
            'urlVerif'   => route('bukti.verifikasi', ['nim' => $user->nim, 'kode' => self::kodeBukti($user->nim)]),
        ]);
    }

    /** Publik: dipindai dari kode QR untuk memeriksa keaslian. */
    public function verifikasi($nim, $kode)
    {
        $user = \App\Models\User::where('nim', $nim)->first();
        $valid = $user && hash_equals(self::kodeBukti($nim), $kode);

        return view('pmb.bukti-verifikasi', [
            'valid' => $valid,
            'user'  => $valid ? $user : null,
            'prodi' => $valid ? $user->programStudiPilihan1 : null,
        ]);
    }

    public static function kodeBukti(string $nim): string
    {
        return substr(hash_hmac('sha256', $nim, config('app.key')), 0, 16);
    }

    private function beritahuNim($user, string $nim): void
    {
        $pesan = "*Selamat, {$user->nama_lengkap}!*\n\n"
            . "Registrasi ulang Anda tuntas dan Anda resmi menjadi mahasiswa Universitas Muhammadiyah Parepare.\n\n"
            . "NIM: *{$nim}*\n"
            . "Program studi: " . ($user->programStudiPilihan1->namaProdi ?? '-') . "\n\n"
            . "Langkah berikutnya: kerjakan Pemetaan Potensi di dashboard PMB, lalu bayar biaya kuliah semester 1 melalui SIAKAD dengan NIM di atas.";

        app(WhatsAppService::class)->kirim($user->no_whatsapp, $pesan);
    }
}
