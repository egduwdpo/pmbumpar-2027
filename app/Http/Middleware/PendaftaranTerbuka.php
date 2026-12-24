<?php

namespace App\Http\Middleware;

use App\Models\Pengaturan;
use Closure;
use Illuminate\Http\Request;

/**
 * Memblokir pembuatan akun baru saat pendaftaran ditutup (saklar di Admin > Pengaturan).
 * Pendaftar yang sudah punya akun tetap bisa masuk dan melanjutkan.
 */
class PendaftaranTerbuka
{
    public function handle(Request $request, Closure $next)
    {
        if (Pengaturan::pendaftaranDibuka()) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Pendaftaran telah ditutup.'], 403);
        }

        // Halaman utama membuka pop-up "Pendaftaran Telah Ditutup" bila flash ini ada
        return redirect('/')->with('pendaftaran_ditutup', true);
    }
}
