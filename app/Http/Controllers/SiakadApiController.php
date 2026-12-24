<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\TagihanService;
use Illuminate\Http\Request;

/**
 * Jembatan data PMB -> SIAKAD (SOP Catatan 8 / simulasi langkah 19).
 * SIAKAD memanggil:  GET /api/siakad/mahasiswa/{nim}   dengan header  Authorization: Bearer <PMB_SIAKAD_TOKEN>
 * lalu memakai "potongan_persen" saat menerbitkan tagihan semester 1.
 */
class SiakadApiController extends Controller
{
    public function show(Request $request, string $nim)
    {
        $token = config('pmb.siakad_token');

        if (! $token || ! hash_equals($token, (string) $request->bearerToken())) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $user = User::with('reward')->where('nim', $nim)->first();
        if (! $user) {
            return response()->json(['message' => 'NIM tidak ditemukan'], 404);
        }

        $t = app(TagihanService::class)->hitung($user);

        return response()->json([
            'nim'                    => $user->nim,
            'nama'                   => $user->nama_lengkap,
            'jenjang'                => $user->jenjang,
            'kode_prodi'             => $user->pilihan_1,
            'tahun_akademik'         => config('pmb.tahun_akademik'),
            'reward'                 => $user->reward ? [
                'id'               => $user->reward->id,
                'nama'             => $user->reward->nama,
                'potongan_persen'  => $user->potonganPersenEfektif(),
                'manual_approval'  => (bool) $user->reward->manual_approval,
            ] : null,
            'semester1'              => [
                'biaya_pendidikan' => $t['semester1']['biaya'],
                'potongan_persen'  => $t['semester1']['persen'],
                'potongan_rupiah'  => $t['semester1']['potongan'],
                'total_tagihan'    => $t['semester1']['bayar'],
            ],
            'status_registrasi'      => $user->status_registrasi,
            'pemetaan_potensi_selesai' => (bool) $user->is_pemetaan_selesai, // untuk syarat KRS / PKKMB (Catatan 1)
        ]);
    }
}
