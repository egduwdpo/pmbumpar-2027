<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ActivationController extends Controller
{
    private const MAKS_PERCOBAAN = 5;

    private function pendingUser(Request $request): ?User
    {
        $id = $request->session()->get('aktivasi_user_id');

        return $id ? User::where('id', $id)->where('is_verified', false)->first() : null;
    }

    public function show(Request $request)
    {
        $user = $this->pendingUser($request);

        if (! $user) {
            return redirect()->route('login')->with('info', 'Masuk dengan akun Anda. Bila belum aktif, kode aktivasi akan dikirim ulang.');
        }

        $sisaJeda = max(0, (int) config('pmb.otp_jeda_detik') - (int) ($user->otp_sent_at?->diffInSeconds(now()) ?? 999));

        return view('auth.aktivasi', [
            'user'     => $user,
            'wa'       => $user->no_whatsapp,
            'email'    => $user->email,
            'sisaJeda' => $sisaJeda,
            'menit'    => config('pmb.otp_menit'),
        ]);
    }

    public function verify(Request $request)
    {
        $user = $this->pendingUser($request);
        if (! $user) {
            return redirect()->route('login');
        }

        $kode = preg_replace('/\D/', '', (string) $request->input('kode'));

        if (strlen($kode) !== 6) {
            return back()->withErrors(['kode' => 'Masukkan 6 angka kode aktivasi.']);
        }

        if (! $user->otp_code || ! $user->otp_expires_at || $user->otp_expires_at->isPast()) {
            return back()->withErrors(['kode' => 'Kode sudah kedaluwarsa. Tekan "Kirim ulang kode".']);
        }

        if ($user->otp_attempts >= self::MAKS_PERCOBAAN) {
            return back()->withErrors(['kode' => 'Terlalu banyak percobaan. Tekan "Kirim ulang kode" untuk kode baru.']);
        }

        if (! Hash::check($kode, $user->otp_code)) {
            $user->increment('otp_attempts');

            return back()->withErrors(['kode' => 'Kode tidak cocok. Periksa kembali pesan WhatsApp Anda.']);
        }

        $user->forceFill([
            'is_verified'       => true,
            'email_verified_at' => $user->email_verified_at ?? now(),
            'otp_code'          => null,
            'otp_expires_at'    => null,
            'otp_attempts'      => 0,
        ])->save();

        $request->session()->forget('aktivasi_user_id');
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('mahasiswa.dashboard')->with('success', 'Akun Anda aktif. Selamat datang!');
    }

    public function resend(Request $request)
    {
        $user = $this->pendingUser($request);
        if (! $user) {
            return redirect()->route('login');
        }

        $jeda = (int) config('pmb.otp_jeda_detik');
        if ($user->otp_sent_at && $user->otp_sent_at->diffInSeconds(now()) < $jeda) {
            return back()->with('error', "Tunggu {$jeda} detik sebelum meminta kode baru.");
        }

        app(AuthRegisterController::class)->kirimAktivasi($user);

        return back()->with('success', 'Kode baru sudah dikirim ke WhatsApp dan email Anda.');
    }
}
