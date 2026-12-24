<?php

namespace App\Http\Controllers;

use App\Models\AsalInstitusi;
use App\Models\Pengaturan;
use App\Models\Reward;
use App\Models\TarifJenjang;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Satu halaman pengaturan untuk semua angka yang dipakai alur PMB:
 *   1. tarif per jenjang (registrasi ulang, formulir)
 *   2. matriks reward (potongan %, gratis formulir/registrasi, aktif)
 *   3. antrean sekolah/universitas yang diketik manual pendaftar
 *   4. saklar tutup/buka pendaftaran (hanya super-admin)
 * Biaya pendidikan dan biaya registrasi per prodi ada di menu Kelola Program Studi.
 */
class AdminPengaturanController extends Controller
{
    public function index()
    {
        return view('admin.pengaturan.index', [
            'pendaftaranDibuka' => Pengaturan::pendaftaranDibuka(),
            'bolehUbahSaklar'   => auth()->user()->role === 'super-admin',
            'tarif'   => collect(config('pmb.jenjang'))->mapWithKeys(fn ($j) => [$j => TarifJenjang::untuk($j)]),
            'rewards' => Reward::orderBy('jenjang')->orderBy('urutan')->get()->groupBy('jenjang'),
            'antrean' => User::where('asal_institusi_manual', true)
                ->select('asal_institusi_nama', 'jenjang', DB::raw('count(*) as n'))
                ->groupBy('asal_institusi_nama', 'jenjang')->orderByDesc('n')->get(),
        ]);
    }

    public function updateTarif(Request $request)
    {
        $request->validate([
            'tarif.*.registrasi_ulang' => 'required|numeric|min:0',
            'tarif.*.formulir'         => 'nullable|numeric|min:0',
        ]);

        foreach (config('pmb.jenjang') as $j) {
            $t = $request->input("tarif.$j");
            if (! $t) continue;

            TarifJenjang::updateOrCreate(['jenjang' => $j], [
                'registrasi_ulang' => $t['registrasi_ulang'],
                'formulir'         => ($t['formulir'] ?? '') === '' ? null : $t['formulir'], // kosong = belum ditetapkan
            ]);
        }

        return back()->with('success', 'Tarif per jenjang tersimpan.');
    }

    /** Menutup/membuka pendaftaran akun baru. Hanya super-admin. */
    public function togglePendaftaran(Request $request)
    {
        abort_unless($request->user()->role === 'super-admin', 403, 'Hanya super-admin yang dapat membuka/menutup pendaftaran.');

        $buka = $request->boolean('dibuka');
        Pengaturan::simpan('pendaftaran_dibuka', $buka ? '1' : '0');

        \Illuminate\Support\Facades\Log::info('Pendaftaran ' . ($buka ? 'DIBUKA' : 'DITUTUP'), ['admin_id' => $request->user()->id]);

        return back()->with('success', $buka ? 'Pendaftaran DIBUKA.' : 'Pendaftaran DITUTUP. Akun baru tidak dapat dibuat; pendaftar yang sudah punya akun tetap bisa masuk.');
    }

    public function updateReward(Request $request)
    {
        $request->validate(['rewards.*.potongan_persen' => 'nullable|integer|between:0,100']);

        foreach (Reward::all() as $r) {
            $in = $request->input("rewards.{$r->id}");
            if ($in === null) continue;

            $r->update([
                'potongan_persen'   => ($in['potongan_persen'] ?? '') === '' ? null : (int) $in['potongan_persen'],
                'gratis_formulir'   => isset($in['gratis_formulir']),
                'gratis_registrasi' => isset($in['gratis_registrasi']),
                'is_active'         => isset($in['is_active']),
            ]);
        }

        return back()->with('success', 'Matriks reward tersimpan.');
    }

    /** Menambahkan sekolah/universitas yang diketik manual ke daftar pilihan, lalu menautkan pendaftarnya. */
    public function tambahInstitusi(Request $request)
    {
        $data = $request->validate(['nama' => 'required|string|max:190', 'jenjang' => 'required|in:S1,S2,S3']);

        $inst = AsalInstitusi::firstOrCreate([
            'tipe' => $data['jenjang'] === 'S1' ? 'sekolah' : 'universitas',
            'nama' => trim($data['nama']),
        ]);

        User::where('asal_institusi_manual', true)->where('asal_institusi_nama', $request->input('nama_lama', $data['nama']))
            ->update(['asal_institusi_id' => $inst->id, 'asal_institusi_nama' => $inst->nama, 'asal_institusi_manual' => false]);

        return back()->with('success', 'Ditambahkan ke daftar: ' . $inst->nama);
    }
}
