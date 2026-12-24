<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProgramStudy;
use App\Services\NimService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class NimController extends Controller
{
    private function cekToken(Request $request): void
    {
        $token = (string) config('pmb.rpl_token');
        abort_unless($token !== '' && hash_equals($token, (string) $request->header('X-Api-Token')), 401, 'Token salah.');
    }

    /** POST /api/nim : minta NIM baru untuk RPL */
    public function store(Request $request, NimService $nim)
    {
        $this->cekToken($request);
        $data = $request->validate([
            'no_daftar'  => ['required', 'string', 'max:50'],
            'kode_prodi' => ['required', 'string', Rule::exists(ProgramStudy::class, 'kodeProdi')],
        ]);

        return response()->json(['nim' => $nim->terbitkanRpl($data['no_daftar'], $data['kode_prodi'])]);
    }

    /** GET /api/nim : data untuk sinkronisasi ke RPL */
    public function index(Request $request, NimService $nim)
    {
        $this->cekToken($request);

        return response()->json([
            'nim_rpl'  => DB::table('nim_rpl')->orderBy('nim')->get(['no_daftar', 'kode_prodi', 'nim']),
            'terakhir' => ProgramStudy::pluck('kodeProdi')
                ->mapWithKeys(fn ($k) => [$k => $nim->terakhir($nim->dasar((string) $k))]),
        ]);
    }
}
