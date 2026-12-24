<?php

namespace App\Http\Controllers;

use App\Mail\KodeResetPasswordMail;
use App\Mail\PasswordBerhasilDiubahMail;
use App\Models\User;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Reset kata sandi untuk semua peran (pendaftar dan staf/admin).
 * Alurnya: email -> kode OTP 6 angka (WhatsApp + email) -> kata sandi baru 2x.
 * Kode OTP disimpan di Cache (bukan di tabel users), jadi tidak butuh migration
 * dan tidak bentrok dengan kode aktivasi akun.
 */
class PasswordResetController extends Controller
{
    private const MAKS_SALAH   = 5;   // salah memasukkan kode sebanyak ini -> kode hangus
    private const JEDA_DETIK   = 60;  // jarak minimal antar pengiriman kode

    /** Langkah 1: isi email (kalau sudah login, email otomatis milik akun itu). */
    public function showRequestForm()
    {
        return view('auth.lupa-password', [
            'email' => Auth::check() ? Auth::user()->email : old('email'),
        ]);
    }

    public function sendCode(Request $request)
    {
        if (Auth::check()) {
            $email = Auth::user()->email;
        } else {
            $email = $request->validate(
                ['email' => 'required|email|max:190'],
                ['email.required' => 'Email wajib diisi.', 'email.email' => 'Format email tidak valid.']
            )['email'];
        }

        $user = User::where('email', $email)->first();

        // Pesan selalu sama, baik email terdaftar maupun tidak (supaya email orang lain tidak bisa ditebak)
        if ($user && ! $this->masihJeda($user)) {
            $this->kirimKode($user);
        }

        $request->session()->put('reset_email', $email);

        return redirect()->route('reset.verify')
            ->with('success', 'Jika email terdaftar, kode 6 angka sudah dikirim ke WhatsApp dan email.');
    }

    /** Langkah 2: isi kode OTP dan kata sandi baru dua kali. */
    public function showResetForm(Request $request)
    {
        $email = $this->emailTarget($request);
        if (! $email) {
            return redirect()->route('reset.request');
        }

        return view('auth.reset-password', ['emailTersamar' => $this->samarkan($email)]);
    }

    public function resendCode(Request $request)
    {
        $email = $this->emailTarget($request);
        if (! $email) {
            return redirect()->route('reset.request');
        }

        $user = User::where('email', $email)->first();
        if ($user) {
            $sisa = $this->sisaJeda($user);
            if ($sisa > 0) {
                return back()->withErrors(['kode' => "Tunggu {$sisa} detik sebelum meminta kode baru."]);
            }
            $this->kirimKode($user);
        }

        return back()->with('success', 'Kode baru sudah dikirim. Kode sebelumnya tidak berlaku lagi.');
    }

    public function reset(Request $request)
    {
        $data = $request->validate([
            'kode'     => ['required', 'digits:6'],
            'password' => ['required', 'string', 'min:8', 'max:100', 'confirmed'],
        ], [
            'kode.required'      => 'Kode OTP wajib diisi.',
            'kode.digits'        => 'Kode OTP terdiri dari 6 angka.',
            'password.required'  => 'Kata sandi baru wajib diisi.',
            'password.min'       => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Pengulangan kata sandi tidak sama.',
        ]);

        $email = $this->emailTarget($request);
        if (! $email) {
            return redirect()->route('reset.request');
        }

        $user   = User::where('email', $email)->first();
        $kunci  = $user ? $this->kunciOtp($user) : null;
        $simpan = $kunci ? Cache::get($kunci) : null;

        if (! $simpan) {
            throw ValidationException::withMessages([
                'kode' => 'Kode tidak valid atau sudah kedaluwarsa. Silakan minta kode baru.',
            ]);
        }

        if (! Hash::check($data['kode'], $simpan['hash'])) {
            $simpan['salah']++;

            if ($simpan['salah'] >= self::MAKS_SALAH) {
                Cache::forget($kunci);
                throw ValidationException::withMessages([
                    'kode' => 'Terlalu banyak kode yang salah. Silakan minta kode baru.',
                ]);
            }

            Cache::put($kunci, $simpan, Carbon::createFromTimestamp($simpan['exp']));
            throw ValidationException::withMessages([
                'kode' => 'Kode salah. Sisa percobaan: ' . (self::MAKS_SALAH - $simpan['salah']) . '.',
            ]);
        }

        // Kode benar: simpan kata sandi baru (otomatis di-hash oleh cast 'hashed' di model User)
        $user->forceFill([
            'password'       => $data['password'],
            'remember_token' => Str::random(60),
        ])->save();

        Cache::forget($kunci);
        Cache::forget($this->kunciJeda($user));
        $request->session()->forget('reset_email');

        $this->kirimPemberitahuan($user, $data['password']);

        // Keluarkan sesi yang sedang aktif supaya masuk lagi dengan kata sandi baru
        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return redirect()->route('login')
            ->with('success', 'Kata sandi berhasil diubah. Silakan masuk dengan kata sandi baru.');
    }

    // ------------------------------------------------------------ pengiriman

    private function kirimKode(User $user): void
    {
        $kode  = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $menit = (int) config('pmb.otp_menit', 10);
        $exp   = now()->addMinutes($menit);

        Cache::put($this->kunciOtp($user), [
            'hash'  => Hash::make($kode),
            'salah' => 0,
            'exp'   => $exp->timestamp,
        ], $exp);

        Cache::put($this->kunciJeda($user), now()->addSeconds(self::JEDA_DETIK)->timestamp, self::JEDA_DETIK);

        if (! empty($user->no_whatsapp)) {
            $pesan = "*UMPAR - Kode Reset Kata Sandi*\n\n"
                . "Halo *{$user->nama_lengkap}*,\n\n"
                . "Kode reset kata sandi Anda: *{$kode}*\n"
                . "Berlaku {$menit} menit. Jangan bagikan kode ini kepada siapa pun.\n\n"
                . 'Jika Anda tidak meminta reset kata sandi, abaikan pesan ini.';

            try {
                app(WhatsAppService::class)->kirim($user->no_whatsapp, $pesan);
            } catch (\Throwable $e) {
                Log::error('WA kode reset gagal dikirim: ' . $e->getMessage());
            }
        }

        try {
            Mail::to($user->email)->send(new KodeResetPasswordMail($user->nama_lengkap, $kode, $menit));
        } catch (\Throwable $e) {
            Log::error('Email kode reset gagal dikirim: ' . $e->getMessage());
        }
    }

    /**
     * Pemberitahuan setelah kata sandi berhasil diganti (atas permintaan pemilik proyek,
     * kata sandi baru ikut dicantumkan). Kalau suatu saat tidak mau dicantumkan lagi,
     * ganti $tampilkanPassword jadi false.
     */
    private function kirimPemberitahuan(User $user, string $passwordBaru): void
    {
        $tampilkanPassword = true;
        $waktu = now()->format('d/m/Y H:i');

        if (! empty($user->no_whatsapp)) {
            $pesan = "*UMPAR - Kata Sandi Berhasil Diubah*\n\n"
                . "Akun dengan nama *{$user->nama_lengkap}* dan email *{$user->email}* berhasil mengganti kata sandi pada {$waktu}.\n\n"
                . ($tampilkanPassword ? "Kata sandi baru: *{$passwordBaru}*\n\nSimpan pesan ini agar tidak lupa.\n\n" : '')
                . 'Jika bukan Anda yang melakukannya, segera hubungi panitia PMB.';

            try {
                app(WhatsAppService::class)->kirim($user->no_whatsapp, $pesan);
            } catch (\Throwable $e) {
                Log::error('WA pemberitahuan password gagal dikirim: ' . $e->getMessage());
            }
        }

        try {
            Mail::to($user->email)->send(new PasswordBerhasilDiubahMail(
                $user->nama_lengkap,
                $user->email,
                $tampilkanPassword ? $passwordBaru : null,
                $waktu,
            ));
        } catch (\Throwable $e) {
            Log::error('Email pemberitahuan password gagal dikirim: ' . $e->getMessage());
        }
    }

    // ------------------------------------------------------------ bantu

    /** Kalau sedang login, selalu pakai email akun sendiri; kalau belum, ambil dari sesi. */
    private function emailTarget(Request $request): ?string
    {
        return Auth::check() ? Auth::user()->email : $request->session()->get('reset_email');
    }

    private function kunciOtp(User $user): string
    {
        return 'reset_otp:' . $user->id;
    }

    private function kunciJeda(User $user): string
    {
        return 'reset_jeda:' . $user->id;
    }

    private function sisaJeda(User $user): int
    {
        $sampai = Cache::get($this->kunciJeda($user));

        return $sampai ? max(0, (int) $sampai - time()) : 0;
    }

    private function masihJeda(User $user): bool
    {
        return $this->sisaJeda($user) > 0;
    }

    /** budi.santoso@gmail.com -> bu*********@gmail.com */
    private function samarkan(string $email): string
    {
        $pos = strpos($email, '@');
        if ($pos === false || $pos < 3) {
            return $email;
        }

        return substr($email, 0, 2) . str_repeat('*', $pos - 2) . substr($email, $pos);
    }
}