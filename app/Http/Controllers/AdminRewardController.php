<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\User;
use App\Services\TagihanService;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Verifikasi berkas reward oleh panitia (SOP langkah 23-27). Batas 1 x 24 jam. */
class AdminRewardController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'menunggu_verifikasi');
        if (! in_array($tab, ['menunggu_verifikasi', 'tidak_terverifikasi', 'terverifikasi'], true)) {
            $tab = 'menunggu_verifikasi';
        }

        $perPage = in_array((int) $request->per_page, [10, 15, 25, 50]) ? (int) $request->per_page : 10; // BARU

        $users = User::with('reward')
            ->terlihatOleh($request->user()) 
            ->where('reward_status', $tab)
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('nama_lengkap', 'like', "%$s%")->orWhere('nomor_registrasi', 'like', "%$s%")))
            ->orderBy($tab === 'menunggu_verifikasi' ? 'reward_dikirim_at' : 'reward_diverifikasi_at', $tab === 'menunggu_verifikasi' ? 'asc' : 'desc')
            ->paginate($perPage)->withQueryString();

        $hitung = User::terlihatOleh($request->user())
            ->selectRaw('reward_status, count(*) as n')
            ->whereIn('reward_status', ['menunggu_verifikasi', 'tidak_terverifikasi', 'terverifikasi'])
            ->groupBy('reward_status')
            ->pluck('n', 'reward_status');

        return view('admin.reward.index', compact('users', 'tab', 'hitung'));
    }

    public function show(User $user)
    {
        abort_unless(auth()->user()->bisaMelihat($user), 404);
        abort_unless($user->reward_id, 404);
        $user->load('reward');

        return view('admin.reward.show', [
            'u'        => $user,
            'dokumen'  => Dokumen::where('user_id', $user->id)->whereNotNull('kode')->orderBy('idDokumen')->get(),
            'registrasi' => \App\Models\Registrasi::where('user_id', $user->id)->first(),
            'prodi'    => $user->programStudiPilihan1,
            'nilai'    => app(TagihanService::class)->nilaiManfaat($user->reward, $user->pilihan_1, $user->jenjang, $user->reward_potongan_override),
        ]);
    }

    public function dokumen(Dokumen $dokumen)
    {
        abort_unless(auth()->user()->bisaMelihat(User::findOrFail($dokumen->user_id)), 404);
        abort_unless(Storage::disk('public')->exists($dokumen->urlFile), 404);

        return Storage::disk('public')->response($dokumen->urlFile, $dokumen->namaFile);
    }

    public function putuskan(Request $request, User $user)
    {
        abort_unless(auth()->user()->bisaMelihat($user), 404);
        abort_unless($user->reward_status === 'menunggu_verifikasi', 422, 'Berkas ini tidak sedang menunggu verifikasi.');
        $user->load('reward');

        $request->validate([
            'keputusan'        => 'required|in:terverifikasi,tidak_terverifikasi',
            'status'           => 'array',
            'catatan'          => 'array',
            'potongan_khusus'  => 'nullable|integer|between:0,100',
        ]);

        $dokumen = Dokumen::where('user_id', $user->id)->whereNotNull('kode')->get();
        $adaDitolak = false;

        foreach ($dokumen as $d) {
            $st = $request->input("status.{$d->idDokumen}", 'diterima');
            $catatan = trim((string) $request->input("catatan.{$d->idDokumen}", ''));

            if ($st === 'ditolak') {
                $adaDitolak = true;
                if ($catatan === '') {
                    return back()->withInput()->with('error', 'Berkas "' . $d->jenisDokumen . '" ditolak: isi catatan perbaikan yang menyebut apa yang kurang.');
                }
            }

            $d->update([
                'status_berkas'     => $st === 'ditolak' ? 'ditolak' : 'diterima',
                'statusVerifikasi'  => $st !== 'ditolak',
                'catatanVerifikasi' => $st === 'ditolak' ? $catatan : null,
            ]);
        }

        if ($request->keputusan === 'terverifikasi') {
            if ($adaDitolak) {
                return back()->withInput()->with('error', 'Tidak dapat meloloskan: masih ada berkas yang ditandai ditolak.');
            }
            if ($user->reward->manual_approval && $request->potongan_khusus === null && $user->reward->potongan_persen === null && $user->reward->apresiasi_tambahan) {
                // reward manual boleh tanpa potongan (mis. fasilitas khusus), tidak dipaksa
            }

            $user->forceFill([
                'reward_status'            => 'terverifikasi',
                'reward_catatan'           => null,
                'reward_diverifikasi_at'   => now(),
                'reward_verifikator_id'    => $request->user()->id,
                'reward_potongan_override' => $user->reward->manual_approval && $request->potongan_khusus !== null ? (int) $request->potongan_khusus : null,
            ])->save();

            $this->beritahu($user, "*Berkas Anda terverifikasi.*\n\nReward *{$user->reward->nama}* resmi melekat pada pendaftaran Anda dan tidak dapat diganti. Menu 3 (Bayar Registrasi Ulang) sudah terbuka di dashboard PMB.");

            return redirect()->route('admin.reward.index')->with('success', 'Berkas ' . $user->nama_lengkap . ' terverifikasi.');
        }

        // Tidak terverifikasi: wajib ada minimal satu berkas bermasalah dengan catatan
        if (! $adaDitolak) {
            return back()->withInput()->with('error', 'Tandai minimal satu berkas "ditolak" beserta catatan, atau pilih Terverifikasi.');
        }

        $ringkas = $dokumen->where('status_berkas', 'ditolak')->map(fn ($d) => '- ' . $d->jenisDokumen . ': ' . $d->catatanVerifikasi)->implode("\n");

        $user->forceFill([
            'reward_status'          => 'tidak_terverifikasi',
            'reward_catatan'         => $ringkas,
            'reward_diverifikasi_at' => now(),
            'reward_verifikator_id'  => $request->user()->id,
        ])->save();

        $this->beritahu($user, "*Berkas Anda belum dapat diverifikasi.*\n\nCatatan perbaikan:\n{$ringkas}\n\nMasuk ke dashboard PMB, pilih Menu 2, perbaiki berkas yang disebut, lalu kirim ulang.");

        return redirect()->route('admin.reward.index')->with('success', 'Catatan perbaikan dikirim ke ' . $user->nama_lengkap . '.');
    }

    private function beritahu(User $user, string $isi): void
    {
        app(WhatsAppService::class)->kirim($user->no_whatsapp, "Halo {$user->nama_lengkap},\n\n" . $isi);
    }
}
