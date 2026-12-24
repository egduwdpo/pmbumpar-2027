<?php

namespace App\Http\Controllers;

use App\Models\Guidebook;
use App\Models\GuidebookAktivitas;
use Illuminate\Http\Request;

class MahasiswaDashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $user->load('reward');

        $menus = [
            1 => ['judul' => 'Pilih Prodi',            'deskripsi' => 'Tetapkan 2 program studi pada jenjang yang sama', 'selesai' => $user->menu1Selesai(), 'terbuka' => $user->menuTerbuka(1), 'route' => 'prodi.view'],
            2 => ['judul' => 'Klaim Reward',           'deskripsi' => 'Pilih 1 reward dan unggah berkas pendukung',       'selesai' => $user->menu2Selesai(), 'terbuka' => $user->menuTerbuka(2), 'route' => 'reward.index'],
            3 => ['judul' => 'Bayar Registrasi Ulang', 'deskripsi' => 'Lunasi tagihan lalu NIM diterbitkan',              'selesai' => $user->menu3Selesai(), 'terbuka' => $user->menuTerbuka(3), 'route' => 'registrasi.index'],
            4 => ['judul' => 'Pemetaan Potensi',       'deskripsi' => 'Kerjakan pemetaan, hasilnya jadi rekomendasi pengembangan', 'selesai' => $user->menu4Selesai(), 'terbuka' => $user->menuTerbuka(4), 'route' => 'pemetaan.index'],
        ];

        // Menu 2 yang sudah dikirim diarahkan ke halaman status, bukan daftar reward
        if (in_array($user->reward_status, ['menunggu_verifikasi', 'terverifikasi'], true)) {
            $menus[2]['route'] = 'reward.status';
        }
        if ($user->menu3Selesai()) {
            $menus[3]['route'] = 'registrasi.selesai';
        }

        $aktif = collect($menus)->search(fn ($m) => $m['terbuka'] && ! $m['selesai']) ?: null;

        // Guidebook: panel selalu tampil bila ada berkas aktif; pop-up hanya saat pertama kali dashboard dibuka (SOP I.2)
        $berkas      = Guidebook::aktif();
        $tampilPopup = $berkas && ! $user->guidebook_popup_seen_at;
        if ($tampilPopup) {
            $user->forceFill(['guidebook_popup_seen_at' => now()])->save();
            GuidebookAktivitas::catat($user, 'popup_dilihat', $berkas->id);
        }

        return view('pmb.dashboard', [
            'user'         => $user,
            'menus'        => $menus,
            'aktif'        => $aktif,
            'guidebook'    => $berkas,
            'tampilPopup'  => $tampilPopup,
            'sudahBaca'    => (bool) $user->guidebook_opened_at,
        ]);
    }
}
