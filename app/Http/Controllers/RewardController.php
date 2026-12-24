<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\Payment;
use App\Models\Registrasi;
use App\Models\Reward;
use App\Models\User;
use App\Services\TagihanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/** Menu 2 - Klaim Reward, unggah berkas, dan status verifikasi (SOP langkah 18-27). */
class RewardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if (in_array($user->reward_status, ['menunggu_verifikasi', 'terverifikasi'], true)) {
            return redirect()->route('reward.status');
        }

        $tagihan = app(TagihanService::class);
        $diunggah = Dokumen::where('user_id', $user->id)->whereNotNull('kode')->pluck('kode')->all();

        $rewards = Reward::aktif()->jenjang($user->jenjang)->orderBy('urutan')->get()->map(function (Reward $r) use ($tagihan, $user, $diunggah) {
            $dokumen = $r->semuaDokumen();

            return [
                'model'   => $r,
                'dokumen' => $dokumen,
                'nilai'   => $tagihan->nilaiManfaat($r, $user->pilihan_1, $user->jenjang),
                'siap'    => collect($dokumen)->filter(fn ($d) => in_array($d['kode'], $diunggah, true))->count(),
                'total'   => count($dokumen),
            ];
        });

        return view('pmb.reward', [
            'user'      => $user,
            'rewards'   => $rewards,
            'prodi'     => $user->programStudiPilihan1?->namaProdi,
            'pengingat' => ! $user->guidebook_opened_at && GuidebookController::siap(),
        ]);
    }

    public function klaim(Request $request)
    {
        $user = $request->user();

        if (in_array($user->reward_status, ['menunggu_verifikasi', 'terverifikasi'], true)) {
            return redirect()->route('reward.status')->with('error', 'Reward tidak dapat diganti pada tahap ini.');
        }

        $request->validate([
            'reward_id' => ['required', Rule::exists('rewards', 'id')->where('jenjang', $user->jenjang)->where('is_active', true)],
        ], ['reward_id.required' => 'Pilih satu reward terlebih dahulu.']);

        $berubah = (int) $user->reward_id !== (int) $request->reward_id;

        if ($berubah && $user->reward_id) {
            foreach (Dokumen::where('user_id', $user->id)->where('kategori', 'reward')->get() as $d) {
                Storage::disk('public')->delete($d->urlFile);
                $d->delete();
            }
        }

        $user->forceFill([
            'reward_id'                => $request->reward_id,
            'reward_status'            => 'belum_diunggah',
            'reward_diklaim_at'        => $berubah || ! $user->reward_diklaim_at ? now() : $user->reward_diklaim_at,
            'reward_potongan_override' => null,
        ])->save();

        return redirect()->route('reward.berkas');
    }

    public function berkas(Request $request)
    {
        $user = $request->user();
        $user->load('reward');

        if (! $user->reward) {
            return redirect()->route('reward.index')->with('error', 'Pilih reward terlebih dahulu.');
        }
        if (in_array($user->reward_status, ['menunggu_verifikasi', 'terverifikasi'], true)) {
            return redirect()->route('reward.status');
        }

        $registrasi = Registrasi::where('user_id', $user->id)->first();
        $b = $this->pecahAlamat($registrasi);

        return view('pmb.reward-berkas', [
            'alamat'      => ['jalan' => $b[0], 'desa' => $b[1], 'kecamatan' => $b[2], 'kabupaten' => $b[3], 'provinsi' => $b[4]],
            'user'        => $user,
            'reward'      => $user->reward,
            'umum'        => Reward::dokumenUmum($user->jenjang),
            'khusus'      => $user->reward->dokumenKhusus(),
            'tersimpan'   => Dokumen::where('user_id', $user->id)->get()->keyBy('kode'),
            'registrasi'  => $registrasi,
            'dataLengkap' => $this->dataPokokLengkap($user, $registrasi),
        ]);
    }

    /** Simpan draf atau kirim: berkas DAN data pokok disimpan sekaligus. */
    public function simpanBerkas(Request $request)
    {
        $user = $request->user();
        $user->load('reward');

        abort_unless($user->reward && in_array($user->reward_status, ['belum_diunggah', 'tidak_terverifikasi'], true), 403);

        $request->validate([
            'dokumen.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'aksi'      => 'required|in:draf,kirim',
        ], [
            'dokumen.*.mimes' => 'Berkas harus berformat PDF, JPG, atau PNG.',
            'dokumen.*.max'   => 'Ukuran berkas maksimal 5 MB.',
        ]);

        $daftar = collect($user->reward->semuaDokumen())->keyBy('kode');

        foreach ((array) $request->file('dokumen', []) as $kode => $file) {
            if (! $file || ! $daftar->has($kode)) continue;

            $lama = Dokumen::where('user_id', $user->id)->where('kode', $kode)->first();
            if ($lama) {
                Storage::disk('public')->delete($lama->urlFile);
                $lama->delete();
            }

            $nama = $kode . '_' . now()->format('YmdHis') . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('dokumen/' . $user->id, $nama, 'public');

            Dokumen::create([
                'user_id'           => $user->id,
                'jenisDokumen'      => $daftar[$kode]['label'],
                'namaFile'          => $file->getClientOriginalName(),
                'formatFile'        => strtolower($file->getClientOriginalExtension()),
                'urlFile'           => $path,
                'tanggalUpload'     => now(),
                'statusVerifikasi'  => false,
                'catatanVerifikasi' => null,
                'kategori'          => $daftar[$kode]['kategori'],
                'kode'              => $kode,
                'status_berkas'     => 'menunggu',
            ]);
        }

        $this->simpanDataPokok($request, $user);

        if ($request->aksi === 'draf') {
            return back()->with('success', 'Draf berkas dan data tersimpan.');
        }

        $ada = Dokumen::where('user_id', $user->id)->get()->keyBy('kode');
        $kurang = $daftar->filter(fn ($d, $k) => ! $ada->has($k))->pluck('label')->all();
        if ($kurang) {
            return back()->with('error', 'Berkas belum lengkap: ' . implode('; ', $kurang) . '.');
        }

        $ditolak = $daftar->filter(fn ($d, $k) => $ada[$k]->status_berkas === 'ditolak')->pluck('label')->all();
        if ($ditolak) {
            return back()->with('error', 'Ganti dahulu berkas yang ditolak: ' . implode('; ', $ditolak) . '.');
        }

        if (! $this->dataPokokLengkap($user, Registrasi::where('user_id', $user->id)->first())) {
            return back()->with('error', 'Lengkapi Data Pokok Mahasiswa sebelum mengirim.');
        }

        Dokumen::where('user_id', $user->id)->whereIn('kode', $daftar->keys())->update(['status_berkas' => 'menunggu', 'catatanVerifikasi' => null]);

        $user->forceFill([
            'reward_status'     => 'menunggu_verifikasi',
            'reward_dikirim_at' => now(),
            'reward_catatan'    => null,
        ])->save();

        return redirect()->route('reward.status')->with('success', 'Berkas dikirim. Panitia memeriksa paling lambat 1 x 24 jam.');
    }

    public function dataPokok(Request $request)
    {
        $this->simpanDataPokok($request, $request->user());

        return back()->with('success', 'Data pokok tersimpan.');
    }

    /** Isian yang kosong tidak menghapus data lama. */
    private function simpanDataPokok(Request $request, User $user): void
    {
        $teks = 'nullable|string|max:100';
        $data = $request->validate([
            'nik'            => ['nullable', 'digits:16', Rule::unique('users', 'nik')->ignore($user->id)],
            'nisn'           => 'nullable|digits:10',
            'jenis_kelamin'  => 'nullable|in:L,P',
            'jalan'          => 'nullable|string|max:200',
            'desa'           => $teks,
            'kecamatan'      => $teks,
            'kabupaten'      => $teks,
            'provinsi'       => $teks,
            'nama_ayah'      => 'nullable|string|max:150',
            'nama_ibu'       => 'nullable|string|max:150',
            'pekerjaan_ayah' => $teks,
            'pekerjaan_ibu'  => $teks,
            'no_hp_ortu'     => 'nullable|string|max:30',
        ], [
            'nik.digits'  => 'NIK harus 16 angka.',
            'nik.unique'  => 'NIK ini sudah dipakai akun lain.',
            'nisn.digits' => 'NISN harus 10 angka.',
        ]);

        if (! empty($data['nik'])) {
            $user->forceFill(['nik' => $data['nik']])->save();
        }

        $r = Registrasi::firstOrNew(['user_id' => $user->id]);
        $lama = $this->pecahAlamat($r);
        $alamat = [];
        foreach (['jalan', 'desa', 'kecamatan', 'kabupaten', 'provinsi'] as $i => $k) {
            $alamat[] = trim(str_replace(',', ' ', $data[$k] ?? $lama[$i]));
        }
        $r->alamat = implode('', $alamat) === '' ? '-' : implode(', ', $alamat);

        foreach (['nisn', 'jenis_kelamin', 'nama_ayah', 'nama_ibu', 'pekerjaan_ayah', 'pekerjaan_ibu', 'no_hp_ortu'] as $k) {
            if (! empty($data[$k])) $r->$k = $data[$k];
        }
        $r->save();
    }

    private function pecahAlamat(?Registrasi $r): array
    {
        $alamat = ($r->alamat ?? '-') === '-' ? '' : $r->alamat;

        return array_pad(array_map('trim', explode(',', (string) $alamat)), 5, '');
    }

    public function status(Request $request)
    {
        $user = $request->user();
        $user->load('reward');

        if (! $user->reward || ! in_array($user->reward_status, ['menunggu_verifikasi', 'tidak_terverifikasi', 'terverifikasi'], true)) {
            return redirect()->route('reward.index');
        }

        $antrean = null;
        if ($user->reward_status === 'menunggu_verifikasi') {
            $antrean = User::where('reward_status', 'menunggu_verifikasi')
                ->where('reward_dikirim_at', '<=', $user->reward_dikirim_at)
                ->count();
        }

        $registrasi = Registrasi::where('user_id', $user->id)->first();
        $b = $this->pecahAlamat($registrasi);
        $sudahBayar = $user->menu3Selesai()
            || in_array($user->status_registrasi, ['lunas', 'dibebaskan'], true)
            || Payment::where('user_id', $user->id)
                ->where('tipe_pembayaran', 'registrasi')
                ->where('status_transaksi', 'settlement')
                ->exists();

        return view('pmb.reward-status', [
            'user'        => $user,
            'reward'      => $user->reward,
            'antrean'     => $antrean,
            'estimasi'    => $user->reward_dikirim_at?->copy()->addHours((int) config('pmb.verifikasi_jam')),
            'tagihan'     => app(TagihanService::class)->hitung($user),
            'dokumen'     => Dokumen::where('user_id', $user->id)->whereNotNull('kode')->orderBy('idDokumen')->get(),
            'registrasi'  => $registrasi,
            'alamat'      => ['jalan' => $b[0], 'desa' => $b[1], 'kecamatan' => $b[2], 'kabupaten' => $b[3], 'provinsi' => $b[4]],
            'dataLengkap' => $this->dataPokokLengkap($user, $registrasi),
            'sudahBayar'  => $sudahBayar,
        ]);
    }

    public function lihatDokumen(Request $request, $id)
    {
        $d = Dokumen::where('idDokumen', $id)->where('user_id', $request->user()->id)->firstOrFail();
        abort_unless(Storage::disk('public')->exists($d->urlFile), 404);

        return Storage::disk('public')->response($d->urlFile, $d->namaFile);
    }

    private function dataPokokLengkap(User $user, ?Registrasi $r): bool
    {
        if (empty($user->nik) || ! $r || empty($r->jenis_kelamin) || count(array_filter($this->pecahAlamat($r))) < 5) {
            return false;
        }

        return ! ($user->jenjang === 'S1' && (empty($r->nisn) || empty($r->nama_ayah) || empty($r->nama_ibu)));
    }
}