<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

/**
 * Pengiriman WhatsApp lewat Fonnte (token di .env: FONNTE_TOKEN).
 * Seluruh pemberitahuan PMB dikirim lewat kanal ini (SOP, langkah 3 simulasi).
 */
class WhatsAppService
{
    public function kirim(string $nomor, string $pesan): bool
    {
        $token = config('services.fonnte.token') ?: env('FONNTE_TOKEN');

        if (! $token) {
            Log::error('[WA] FONNTE_TOKEN belum dikonfigurasi.');
            return false;
        }

        try {
            $response = (new Client(['timeout' => 15]))->post('https://api.fonnte.com/send', [
                'headers'     => ['Authorization' => $token],
                'form_params' => [
                    'target'      => self::normalisasi($nomor),
                    'message'     => $pesan,
                    'countryCode' => '62',
                ],
            ]);

            $hasil = json_decode((string) $response->getBody(), true);

            if (($hasil['status'] ?? false) === true) {
                return true;
            }

            Log::warning('[WA] Respons tidak sukses: ' . json_encode($hasil));
        } catch (\Throwable $e) {
            Log::error('[WA] Gagal kirim: ' . $e->getMessage());
        }

        return false;
    }

    /** 0852-4417-2093 / +62852... / 852... => 62852... */
    public static function normalisasi(string $nomor): string
    {
        $nomor = preg_replace('/[^0-9+]/', '', $nomor);

        if (str_starts_with($nomor, '+')) {
            return ltrim($nomor, '+');
        }
        if (str_starts_with($nomor, '0')) {
            return '62' . substr($nomor, 1);
        }
        if (! str_starts_with($nomor, '62')) {
            return '62' . $nomor;
        }

        return $nomor;
    }
}
