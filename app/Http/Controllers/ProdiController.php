<?php

namespace App\Http\Controllers;

use App\Models\GuidebookAktivitas;
use App\Models\ProgramStudy;
use App\Services\TagihanService;
use Illuminate\Http\Request;

class ProdiController extends Controller
{
    /** Menu 1 - Pilih Program Studi. */
    public function show(Request $request)
    {
        $user = $request->user();
        GuidebookAktivitas::catat($user, 'menu1_dibuka', null, null, true); // indikator mutu SOP Bagian O

        $dikunci = in_array($user->reward_status, ['menunggu_verifikasi', 'terverifikasi'], true);
        $jenjangTerkunci = $user->menu1Selesai() ? $user->jenjang : null;

        $jenjang = $request->query('jenjang');
        if (! in_array($jenjang, config('pmb.jenjang'), true)) {
            $jenjang = $user->jenjang ?: 'S1';
        }
        if ($jenjangTerkunci) {
            $jenjang = $jenjangTerkunci;
        }

        $tagihan = app(TagihanService::class);

        $prodi = ProgramStudy::where('jenjang', $jenjang)->orderBy('fakultas')->orderBy('namaProdi')->get()
            ->map(fn ($p) => [
                'kode'     => $p->kodeProdi,
                'nama'     => $p->namaProdi,
                'fakultas' => $p->fakultas,
                'biaya'    => $tagihan->biayaPendidikan($p->kodeProdi),
            ])->values();

        return view('pmb.prodi', [
            'user'            => $user,
            'jenjang'         => $jenjang,
            'jenjangTerkunci' => $jenjangTerkunci,
            'dikunci'         => $dikunci,
            'prodi'           => $prodi,
            'pilihan1'        => $user->jenjang === $jenjang ? $user->pilihan_1 : null,
            'pilihan2'        => $user->jenjang === $jenjang ? $user->pilihan_2 : null,
        ]);
    }

    /** Simpan Pilihan 1 dan Pilihan 2 (harus satu jenjang) lalu kunci jenjang. */
    public function store(Request $request)
    {
        $user = $request->user();

        if (in_array($user->reward_status, ['menunggu_verifikasi', 'terverifikasi'], true)) {
            return redirect()->route('mahasiswa.dashboard')->with('error', 'Pilihan program studi tidak dapat diubah setelah berkas dikirim.');
        }

        $request->validate([
            'jenjang'   => 'required|in:S1,S2,S3',
            'pilihan_1' => 'required|string',
            'pilihan_2' => 'nullable|string',
        ], ['pilihan_1.required' => 'Pilih program studi untuk Pilihan 1.']);

        $jenjang = $request->jenjang;

        if ($user->menu1Selesai() && $user->jenjang && $user->jenjang !== $jenjang) {
            return back()->with('error', 'Jenjang sudah terkunci pada ' . $user->jenjang . '.');
        }

        $p1 = ProgramStudy::where('kodeProdi', $request->pilihan_1)->where('jenjang', $jenjang)->first();
        if (! $p1) {
            return back()->withInput()->with('error', 'Program studi Pilihan 1 tidak ditemukan pada jenjang ini.');
        }

        // Pilihan 2 wajib bila jenjang tersebut punya lebih dari satu prodi (S3 saat ini hanya punya satu).
        $jumlahProdi = ProgramStudy::where('jenjang', $jenjang)->count();
        $kode2 = null;

        if ($jumlahProdi >= 2) {
            if (! $request->pilihan_2) {
                return back()->withInput()->with('error', 'Pilih program studi untuk Pilihan 2.');
            }
            if ($request->pilihan_2 === $request->pilihan_1) {
                return back()->withInput()->with('error', 'Pilihan 1 dan Pilihan 2 tidak boleh sama.');
            }
            $p2 = ProgramStudy::where('kodeProdi', $request->pilihan_2)->where('jenjang', $jenjang)->first();
            if (! $p2) {
                return back()->withInput()->with('error', 'Pilihan 2 harus berada pada jenjang yang sama.');
            }
            $kode2 = $p2->kodeProdi;
        }

        $user->forceFill([
            'jenjang'           => $jenjang,
            'pilihan_1'         => $p1->kodeProdi,
            'pilihan_2'         => $kode2,
        ])->save();

        return redirect()->route('mahasiswa.dashboard')->with('success', 'Pilihan program studi tersimpan. Menu 2 sudah terbuka.');
    }
}
