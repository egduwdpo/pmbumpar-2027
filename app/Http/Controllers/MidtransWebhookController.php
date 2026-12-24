<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * URL notifikasi Midtrans untuk pembayaran registrasi ulang (tipe 'registrasi').
 */
class MidtransWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payment = Payment::where('order_id', $request->order_id)->first();

        if (! $payment || $payment->tipe_pembayaran !== 'registrasi') {
            // Order tidak dikenal (mis. notifikasi uji dari dashboard Midtrans): balas 200 agar Midtrans tidak mengulang
            Log::info('Webhook Midtrans diabaikan: order tidak dikenal', ['order_id' => $request->order_id]);

            return response()->json(['message' => 'ignored']);
        }

        $signature = hash('sha512', $request->order_id . $request->status_code . $request->gross_amount . config('midtrans.server_key'));
        if (! hash_equals($signature, (string) $request->signature_key)) {
            Log::error('Webhook registrasi: signature tidak valid', ['order_id' => $request->order_id]);

            return response()->json(['message' => 'Invalid signature'], 403);
        }

        app(\App\Services\PembayaranService::class)->terapkan($payment, $request->all());

        return response()->json(['message' => 'OK']);
    }
}
