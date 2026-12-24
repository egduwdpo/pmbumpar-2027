<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login'    => 'required',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->login)
            ->orWhere('username', $request->login)
            ->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return back()->withInput($request->only('login'))->withErrors([
                'login' => 'Email/Username atau password tidak cocok.',
            ]);
        }

        // Akun belum aktif: arahkan ke halaman aktivasi dan kirim kode baru bila perlu
        if (! $user->is_verified) {
            $request->session()->put('aktivasi_user_id', $user->id);

            $jeda = (int) config('pmb.otp_jeda_detik');
            if (! $user->otp_sent_at || $user->otp_sent_at->diffInSeconds(now()) >= $jeda
                || ! $user->otp_expires_at || $user->otp_expires_at->isPast()) {
                app(AuthRegisterController::class)->kirimAktivasi($user);
            }

            return redirect()->route('aktivasi.show')->with('info', 'Akun Anda belum aktif. Masukkan kode yang dikirim ke WhatsApp.');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        if ($user->isStaf()) {
            return redirect()->route($user->halamanAwal());
        }

        return redirect()->route('mahasiswa.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}