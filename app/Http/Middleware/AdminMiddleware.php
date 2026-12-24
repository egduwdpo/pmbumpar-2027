<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Hanya staf yang boleh masuk, dan hanya ke halaman sesuai perannya. */
class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        abort_unless($user && $user->isStaf(), 403, 'Anda tidak memiliki akses.');

        $route = (string) $request->route()->getName();

        if (! $user->bolehAkses($route)) {
            if ($route === 'admin.dashboard') {
                return redirect()->route($user->halamanAwal());
            }
            abort(403, 'Anda tidak memiliki akses.');
        }

        return $next($request);
    }
}
