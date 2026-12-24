<?php

namespace App\Http\Controllers;

use App\Models\Guidebook;
use App\Models\GuidebookAktivitas;
use App\Models\Reward;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Sisi pendaftar untuk guidebook (SOP Bagian I):
 *   Dashboard (pop-up pertama kali) -> Baca Sekarang -> buka berkas -> catat aktivitas
 *   Menu 2 -> bila belum pernah membuka berkas -> tampilkan pengingat
 */
class GuidebookController extends Controller
{
    /** Panel, pop-up, dan pengingat hanya tampil bila ada guidebook aktif yang berkasnya ada. */
    public static function siap(): bool
    {
        return Guidebook::aktif() !== null;
    }

    /** Halaman baca: berkas (PDF ditanam) + daftar reward per jenjang (tombol "Lihat daftar reward"). */
    public function show(Request $request)
    {
        $user = $request->user();

        $sumber = in_array($request->query('dari'), ['panel', 'popup', 'pengingat', 'reward'], true) ? $request->query('dari') : null;
        $guidebook = Guidebook::aktif();
        GuidebookAktivitas::catat($user, 'kunjungi', $guidebook?->id, $sumber);

        $jenjang = in_array($request->query('jenjang'), config('pmb.jenjang'), true)
            ? $request->query('jenjang')
            : ($user->jenjang ?: 'S1');

        return view('pmb.guidebook', [
            'guidebook' => $guidebook,
            'jenjang'   => $jenjang,
            'rewards'   => Reward::aktif()->jenjang($jenjang)->orderBy('urutan')->get(),
        ]);
    }

    /** Tombol "BACA SEKARANG" pada pop-up: catat pilihan, lalu buka halaman baca. */
    public function baca(Request $request)
    {
        GuidebookAktivitas::catat($request->user(), 'baca_sekarang', Guidebook::aktif()?->id);

        return redirect()->route('guidebook.show', ['dari' => 'popup']);
    }

    /** Tombol "Nanti saja" pada pop-up. */
    public function nanti(Request $request)
    {
        GuidebookAktivitas::catat($request->user(), 'nanti_saja', Guidebook::aktif()?->id, null, true);

        return response()->noContent();
    }

    /** Membuka berkas: PDF tampil di peramban, format lain diunduh. Dicatat sebagai "sudah membuka". */
    public function berkas(Request $request)
    {
        $g = Guidebook::aktif();
        abort_unless($g, 404, 'Guidebook belum diterbitkan.');

        $this->catatPembukaan($request, $g, 'buka_file');

        $disk = Storage::disk(Guidebook::DISK);

        return $g->adalahPdf()
            ? $disk->response($g->path, $g->namaUnduh(), ['Content-Type' => 'application/pdf'], 'inline')
            : $disk->download($g->path, $g->namaUnduh());
    }

    public function unduh(Request $request)
    {
        $g = Guidebook::aktif();
        abort_unless($g, 404, 'Guidebook belum diterbitkan.');

        $this->catatPembukaan($request, $g, 'unduh');

        return Storage::disk(Guidebook::DISK)->download($g->path, $g->namaUnduh());
    }

    private function catatPembukaan(Request $request, Guidebook $g, string $aksi): void
    {
        $user = $request->user();

        GuidebookAktivitas::catat($user, $aksi, $g->id);

        if (! $user->guidebook_opened_at) {
            $user->forceFill(['guidebook_opened_at' => now()])->save(); // dipakai pengingat Menu 2
        }
    }
}
