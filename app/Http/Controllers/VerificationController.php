<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

/** Tautan aktivasi yang dikirim ke email (alternatif dari kode WhatsApp). */
class VerificationController extends Controller
{
    public function verify(Request $request)
    {
        if (! $request->hasValidSignature()) {
            return redirect()->route('login')->with('error', 'Tautan verifikasi tidak valid atau sudah kedaluwarsa.');
        }

        $user = User::find($request->id);
        if (! $user || sha1($user->email) !== $request->hash) {
            return redirect()->route('login')->with('error', 'Tautan verifikasi tidak sesuai.');
        }

        if ($user->is_verified) {
            return redirect()->route('login')->with('info', 'Akun sudah aktif. Silakan masuk.');
        }

        $user->forceFill(['is_verified' => true, 'email_verified_at' => now()])->save();

        return redirect()->route('login')->with('success', 'Akun berhasil diaktifkan. Silakan masuk.');
    }
}
