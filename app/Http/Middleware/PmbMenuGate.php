<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Menu 1-4 terbuka berurutan dan tidak dapat dilompati (SOP Bagian G).
 * Dipakai di route sebagai:  ->middleware(\App\Http\Middleware\PmbMenuGate::class . ':2')
 * (tidak perlu didaftarkan sebagai alias).
 */
class PmbMenuGate
{
    private const PESAN = [
        1 => 'Silakan selesaikan pembuatan akun terlebih dahulu.',
        2 => 'Selesaikan Menu 1 (Pilih Prodi) terlebih dahulu.',
        3 => 'Menu 3 terbuka setelah berkas reward Anda terverifikasi.',
        4 => 'Menu 4 terbuka setelah NIM terbit.',
    ];

    public function handle(Request $request, Closure $next, string $menu = '1')
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        $n = (int) $menu;

        if (! $user->menuTerbuka($n)) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => self::PESAN[$n] ?? 'Menu belum terbuka.'], 403);
            }

            return redirect()->route('mahasiswa.dashboard')->with('error', self::PESAN[$n] ?? 'Menu belum terbuka.');
        }

        return $next($request);
    }
}
