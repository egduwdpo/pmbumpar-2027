<?php // app/Services/PembayaranService.php
namespace App\Services;

use App\Models\{Payment, User};
use Illuminate\Support\Facades\{DB, Log};
use Midtrans\{Config, Snap, Transaction};

class PembayaranService
{
    const LUNAS = 'settlement';

    public function __construct()
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production', true);
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    public function admin(int $pokok, string $metode): int
    {
        $m = config("biaya_admin.$metode");
        // dibagi (1 - persen) supaya potongan dari TOTAL tetap tertutup
        return (int) ceil(($pokok + $m['tetap']) / (1 - $m['persen'])) - $pokok;
    }

    /** Satu tagihan per metode. Metode lain TIDAK dibatalkan, jadi bebas pindah-pindah. */
    public function siapkan(User $user, array $items, int $pokok, string $metode, bool $ganti = false): array
    {
        $admin = $this->admin($pokok, $metode);
        $total = $pokok + $admin;

        foreach ($this->terbuka($user) as $p) {
            $status = $this->sinkron($p);
            if ($status === self::LUNAS) return ['success' => false, 'message' => 'Pembayaran sudah diterima. Muat ulang halaman.'];
            if ($p->metode !== $metode || (int) $p->jumlah !== $total) continue;
            if ($status === 'error') return ['success' => false, 'message' => 'Status tagihan belum bisa dicek. Coba lagi sebentar.'];
            if ($status === 'challenge') return ['success' => false, 'message' => 'Pembayaran sedang diperiksa.'];
            if (in_array($status, ['pending', 'belum_pilih']) && $p->snap_token && now()->lt($p->expired_at)) {
                return $this->hasil($p); // VA / QR yang sama muncul lagi
            }
        }

        $p = Payment::create([
            'user_id' => $user->id, 'order_id' => 'PMB-RU-' . $user->id . '-' . time() . '-' . substr(uniqid(), -4),
            'jumlah' => $total, 'biaya_admin' => $admin, 'metode' => $metode,
            'tipe_pembayaran' => 'registrasi', 'status_transaksi' => 'pending', 'expired_at' => now()->addHours(24),
        ]);

        if ($admin > 0) $items[] = ['id' => 'ADMIN', 'price' => $admin, 'quantity' => 1, 'name' => 'Biaya admin pembayaran'];

        $p->update(['snap_token' => Snap::getSnapToken([
            'transaction_details' => ['order_id' => $p->order_id, 'gross_amount' => $total],
            'item_details'        => $items,
            'customer_details'    => ['first_name' => mb_substr($user->nama_lengkap, 0, 50), 'email' => $user->email, 'phone' => $user->no_whatsapp],
            'enabled_payments'    => config("biaya_admin.$metode.channel"),
            'expiry'              => ['start_time' => now()->format('Y-m-d H:i:s O'), 'unit' => 'hours', 'duration' => 24],
            'page_expiry'         => ['unit' => 'hours', 'duration' => 24],
        ])]);

        return $this->hasil($p);
    }

    private function hasil(Payment $p): array
    {
        return ['success' => true, 'snap_token' => $p->snap_token, 'order_id' => $p->order_id, 'expired' => $p->expired_at->timestamp];
    }

    private function terbuka(User $user)
    {
        return Payment::where('user_id', $user->id)->where('tipe_pembayaran', 'registrasi')
            ->whereIn('status_transaksi', ['pending', 'challenge'])->get();
    }

    /** [metode => waktu kedaluwarsa] untuk tombol "Lanjutkan". */
    public function daftarAktif(User $user, int $pokok): array
    {
        return $this->terbuka($user)
            ->filter(fn ($p) => $p->metode && config("biaya_admin.{$p->metode}") && $p->snap_token
                && $p->expired_at && now()->lt($p->expired_at)
                && (int) $p->jumlah === $pokok + $this->admin($pokok, $p->metode))
            ->mapWithKeys(fn ($p) => [$p->metode => $p->expired_at->timestamp])->all();
    }

    /** Tanya status asli ke Midtrans, lalu terapkan. */
    public function sinkron(Payment $p): string
    {
        if ($p->status_transaksi === self::LUNAS) { $this->lunas($p); return self::LUNAS; }
        try {
            $s = (array) Transaction::status($p->order_id);
        } catch (\Throwable $e) {
            if ($e->getCode() == 404) return 'belum_pilih'; // belum memilih metode di Snap
            Log::warning('Cek status Midtrans: ' . $e->getMessage());
            return 'error';
        }
        return $this->terapkan($p, $s);
    }

    public function terapkan(Payment $p, array $d): string
    {
        $st = $d['transaction_status'] ?? '';
        if (($d['fraud_status'] ?? 'accept') === 'challenge') $st = 'challenge';
        if ($st === 'capture') $st = self::LUNAS;

        // pakai jam kedaluwarsa asli dari Midtrans (formatnya WIB)
        if ($st === 'pending' && ! empty($d['expiry_time'])) {
            $p->update(['expired_at' => \Carbon\Carbon::parse($d['expiry_time'], 'Asia/Jakarta')->setTimezone(config('app.timezone'))]);
        }

        if ($st === self::LUNAS) {
            if ((int) round($d['gross_amount'] ?? 0) !== (int) $p->jumlah) {
                Log::critical('Nominal tidak cocok', ['order_id' => $p->order_id]);
                return 'error';
            }
            $p->update(['status_transaksi' => self::LUNAS, 'id_transaksi' => $d['transaction_id'] ?? null, 'payload' => json_encode($d)]);
            $this->lunas($p);
        } elseif (in_array($st, ['pending', 'challenge', 'deny', 'expire', 'cancel', 'refund'])
            && ($p->status_transaksi !== self::LUNAS || $st === 'refund')) { // notifikasi telat tidak menimpa lunas
            $p->update(['status_transaksi' => $st, 'payload' => json_encode($d)]);
        }
        return $st;
    }

    /** Aman dipanggil berkali-kali: NIM hanya terbit sekali. */
    public function lunas(Payment $p): void
    {
        $baru = DB::transaction(function () use ($p) {
            $user = User::lockForUpdate()->find($p->user_id);
            if (! $user) return null;
            if ($user->nim) {
                if (Payment::where('user_id', $user->id)->where('tipe_pembayaran', 'registrasi')->where('status_transaksi', self::LUNAS)->count() > 1) {
                    Log::critical('Kemungkinan bayar ganda, perlu refund', ['user_id' => $user->id, 'order_id' => $p->order_id]);
                }
                return null;
            }
            return [$user, app(NimService::class)->terbitkan($user, 'lunas')];
        });

        if (! $baru) return;
        [$user, $nim] = $baru;
        foreach ($this->terbuka($user) as $lain) { // matikan tagihan metode lain
            try {
                Transaction::expire($lain->order_id);
                $lain->update(['status_transaksi' => 'cancel']);
            } catch (\Throwable $e) {
                Log::info('Tagihan lain belum bisa dimatikan', ['order_id' => $lain->order_id]);
            }
        }
        try { // WhatsApp gagal tidak boleh menggagalkan pembayaran
            app(WhatsAppService::class)->kirim($user->no_whatsapp, "*Selamat, {$user->nama_lengkap}!*\nRegistrasi ulang tuntas. NIM: *{$nim}*");
        } catch (\Throwable $e) {
            Log::error('WA NIM gagal: ' . $e->getMessage());
        }
    }
}