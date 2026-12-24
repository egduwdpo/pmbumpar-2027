<?php

namespace App\Http\Controllers;

use App\Models\PemetaanHasil;
use App\Models\Registrasi;
use App\Models\Payment;
use App\Models\ProgramStudy;
use App\Models\User;
use App\Services\PemetaanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/**
 * Satu controller untuk panel admin harian: dashboard, daftar pendaftar (+ekspor CSV), pembayaran, hasil pemetaan.
 * Verifikasi reward ada di AdminRewardController; tarif/biaya/reward di AdminPengaturanController.
 */
class AdminController extends Controller
{
    private const TAHAP = [
        'akun'         => 'Akun dibuat (belum pilih prodi)',
        'prodi'        => 'Prodi dipilih (belum klaim reward)',
        'klaim'        => 'Reward diklaim (berkas belum dikirim)',
        'menunggu'     => 'Menunggu verifikasi',
        'ditolak'      => 'Perlu perbaikan berkas',
        'terverifikasi' => 'Terverifikasi (belum NIM)',
        'nim'          => 'NIM terbit (belum pemetaan)',
        'pemetaan'     => 'Pemetaan selesai',
    ];

    // ---------------------------------------------------------------- dashboard
    public function dashboard()
    {
        return view('admin.dashboard', $this->dataDashboard());
    }

    /** Dipisah dari dashboard() agar mudah diuji. */
    public function dataDashboard(): array
    {
        $pendaftar = fn () => User::query()->where('users.role', 'user');

        $stat = [
            'total'         => $pendaftar()->count(),
            'aktif'         => $pendaftar()->where('is_verified', true)->count(),
            'belum_prodi'   => $this->filterTahap($pendaftar(), 'akun')->count(),
            'menunggu'      => $this->filterTahap($pendaftar(), 'menunggu')->count(),
            'ditolak'       => $this->filterTahap($pendaftar(), 'ditolak')->count(),
            'terverifikasi' => $this->filterTahap($pendaftar(), 'terverifikasi')->count(),
            'nim'           => $pendaftar()->whereNotNull('nim')->count(),
            'pemetaan'      => $pendaftar()->where('is_pemetaan_selesai', true)->count(),
        ];

        $terlama = User::where('reward_status', 'menunggu_verifikasi')->min('reward_dikirim_at');

        $prodi = fn (string $kolom) => $pendaftar()->whereNotNull("users.$kolom")
            ->join('program_studis', 'program_studis.kodeProdi', '=', "users.$kolom")
            ->select('program_studis.namaProdi', DB::raw('COUNT(*) as total'))
            ->groupBy('program_studis.namaProdi')->orderByDesc('total')->pluck('total', 'namaProdi')->toArray();

        $gender = function (bool $hanyaNim) use ($pendaftar) {
            $q = Registrasi::join('users', 'users.id', '=', 'registrasis.user_id')->where('users.role', 'user')
                ->whereNotNull('registrasis.jenis_kelamin');
            if ($hanyaNim) $q->whereNotNull('users.nim');

            $out = [];
            foreach ($q->select('registrasis.jenis_kelamin', DB::raw('COUNT(*) as total'))->groupBy('registrasis.jenis_kelamin')->pluck('total', 'jenis_kelamin') as $k => $n) {
                $out[$k === 'L' ? 'Laki-laki' : 'Perempuan'] = $n;
            }
            return $out;
        };

        return [
            'stat'       => $stat,
            'terlama'    => $terlama ? \Carbon\Carbon::parse($terlama) : null,
            'pendapatan' => Payment::where('tipe_pembayaran', 'registrasi')->where('status_transaksi', 'settlement')->sum('jumlah'),
            'pendaftaranDibuka' => \App\Models\Pengaturan::pendaftaranDibuka(),

            'regionStats'          => $this->statWilayah(false),
            'mahasiswaRegionStats' => $this->statWilayah(true),
            'genderStats'          => $gender(false),
            'mahasiswaGenderStats' => $gender(true),
            'prodiStats'           => $prodi('pilihan_1'),
            'prodiStats2'          => $prodi('pilihan_2'),
            'fakultasStats'        => $pendaftar()->whereNotNull('users.pilihan_1')
                ->join('program_studis', 'program_studis.kodeProdi', '=', 'users.pilihan_1')
                ->select('program_studis.fakultas', DB::raw('COUNT(*) as total'))
                ->groupBy('program_studis.fakultas')->orderByDesc('total')->pluck('total', 'fakultas')->toArray(),
            'asalStats'            => $pendaftar()->whereNotNull('asal_institusi_nama')
                ->select('asal_institusi_nama', DB::raw('COUNT(*) as total'))
                ->groupBy('asal_institusi_nama')->orderByDesc('total')->limit(10)->pluck('total', 'asal_institusi_nama')->toArray(),
            'rewardStats'          => $pendaftar()->whereNotNull('reward_id')
                ->join('rewards', 'rewards.id', '=', 'users.reward_id')
                ->select('rewards.nama', 'rewards.jenjang', DB::raw('COUNT(*) as total'))
                ->groupBy('rewards.nama', 'rewards.jenjang')->orderByDesc('total')->limit(10)->get()
                ->mapWithKeys(fn ($r) => [$r->nama . ' (' . $r->jenjang . ')' => (int) $r->total])->toArray(),
            'mahasiswaPerProdi'    => $pendaftar()->whereNotNull('users.nim')
                ->join('program_studis', 'program_studis.kodeProdi', '=', 'users.pilihan_1')
                ->select('program_studis.namaProdi', DB::raw('COUNT(*) as total'))
                ->groupBy('program_studis.namaProdi')->orderByDesc('total')->pluck('total', 'namaProdi')->toArray(),
        ];
    }

    /** Asal daerah = kabupaten/kota (elemen ke-4 dari "jalan, desa, kecamatan, kabupaten, provinsi"). */
    private function statWilayah(bool $hanyaNim): array
    {
        $q = Registrasi::join('users', 'users.id', '=', 'registrasis.user_id')->where('users.role', 'user')
            ->whereNotNull('registrasis.alamat')->where('registrasis.alamat', '!=', '')->where('registrasis.alamat', '!=', '-');
        if ($hanyaNim) {
            $q->whereNotNull('users.nim');
        }

        $out = [];
        foreach ($q->pluck('registrasis.alamat') as $alamat) {
            $bagian = array_map('trim', explode(',', $alamat));
            $kota   = $this->formatCityName(strtoupper($bagian[3] ?? ''));
            if ($kota !== '') {
                $out[$kota] = ($out[$kota] ?? 0) + 1;
            }
        }
        arsort($out);

        return $out;
    }

    private function formatCityName(string $nama): string
    {
        $nama = trim(preg_replace('/^(KOTA|KABUPATEN|KAB\.?)\s+/i', '', $nama));

        return $nama === '' ? '' : ucwords(strtolower($nama));
    }

    // ---------------------------------------------------------------- pendaftar
    public function pendaftar(Request $request)
    {
        $perPage = in_array((int) $request->per_page, [10, 15, 25, 50]) ? (int) $request->per_page : 10;

        $users = $this->queryPendaftar($request)->with(['reward', 'programStudiPilihan1'])
            ->latest('users.id')->paginate($perPage)->withQueryString();

        return view('admin.pendaftar.index', [
            'users'     => $users,
            'tahapList' => self::TAHAP,
            'prodiList' => ProgramStudy::query()
                ->when($request->user()->role === 'admin-prodi', fn ($q) => $q->where('kodeProdi', $request->user()->kode_prodi))
                ->when($request->user()->role === 'admin-fakultas', fn ($q) => $q->where('fakultas', $request->user()->fakultas))
                ->orderBy('namaProdi')->get(['kodeProdi', 'namaProdi', 'jenjang']),
            ]);
    }

    public function pendaftarShow(User $user)
    {
        abort_unless(auth()->user()->bisaMelihat($user), 404);
        $user->load(['reward', 'programStudiPilihan1', 'programStudiPilihan2', 'dataPokok', 'dokumens', 'payments', 'pemetaan']);

        return view('admin.pendaftar.show', [
            'u'    => $user,
            'aspek' => PemetaanService::ASPEK,
        ]);
    }

    public function pendaftarDestroy(Request $request, User $user)
    {
        abort_unless($request->user()->bolehHapusPendaftar(), 403, 'Anda tidak memiliki akses untuk menghapus pendaftar.');
        abort_unless($request->user()->bisaMelihat($user), 404);

        $nama  = $user->nama_lengkap;
        $files = $user->dokumens()->whereNotNull('urlFile')->pluck('urlFile')->all();

        DB::transaction(function () use ($user) {
            if (Schema::hasTable('guidebook_aktivitas')) {
                DB::table('guidebook_aktivitas')->where('user_id', $user->id)->delete();
            }
            $user->delete();
        });

        foreach ($files as $path) {
            if ($path !== '' && Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }

        $redirect = $request->boolean('redirect_index')
            ? redirect()->route('admin.pendaftar.index')
            : back();

        return $redirect->with('success', "Pendaftar {$nama} berhasil dihapus.");
    }

    /** Ekspor CSV (dibuka langsung di Excel). Mengikuti filter yang sedang aktif. */
    public function pendaftarExport(Request $request)
    {
        $query = $this->queryPendaftar($request)->with(['reward', 'programStudiPilihan1', 'programStudiPilihan2', 'dataPokok'])->orderBy('users.id');

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8
            fputcsv($out, ['No. Registrasi', 'Nama', 'Email', 'WhatsApp', 'NIK', 'NISN', 'Jenis kelamin', 'Jenjang', 'Prodi 1', 'Prodi 2', 'Asal sekolah/univ',
                'Alamat', 'Nama ayah', 'Nama ibu', 'Reward', 'Status reward', 'Status registrasi', 'NIM', 'Tahap', 'Terdaftar'], ';');

            $query->chunkById(200, function ($rows) use ($out) {
                foreach ($rows as $u) {
                    fputcsv($out, [
                        $u->nomor_registrasi, $u->nama_lengkap, $u->email, "'" . $u->no_whatsapp, $u->nik ? "'" . $u->nik : '', $u->dataPokok?->nisn ? "'" . $u->dataPokok->nisn : '',
                        match ($u->dataPokok?->jenis_kelamin) { 'L' => 'Laki-laki', 'P' => 'Perempuan', default => '' },
                        $u->jenjang, $u->programStudiPilihan1?->namaProdi, $u->programStudiPilihan2?->namaProdi, $u->asal_institusi_nama,
                        $u->dataPokok?->alamat, $u->dataPokok?->nama_ayah, $u->dataPokok?->nama_ibu,
                        $u->reward?->nama, $u->reward_status, $u->status_registrasi, $u->nim, $u->tahap(), $u->created_at?->format('Y-m-d H:i'),
                    ], ';');
                }
            }, 'users.id', 'id');
            fclose($out);
        }, 'pendaftar-pmb-' . now()->format('Ymd-His') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    // ---------------------------------------------------------------- pembayaran
    public function pembayaran(Request $request)
    {
        $payments = Payment::with('user')
            ->when($request->status, fn ($q, $s) => $q->where('status_transaksi', $s))
            ->latest()->paginate(25)->withQueryString();

        return view('admin.pembayaran.index', [
            'payments' => $payments,
            'total'    => Payment::where('status_transaksi', 'settlement')->sum('jumlah'),
            'jumlahLunas' => Payment::where('status_transaksi', 'settlement')->count(),
        ]);
    }

    // ---------------------------------------------------------------- pemetaan potensi
    public function pemetaan(Request $request)
    {
        return view('admin.pemetaan.index', [
            'hasil'     => PemetaanHasil::with('user')->where('status', 'selesai')
                ->when($request->prodi, fn ($q, $p) => $q->whereHas('user', fn ($u) => $u->where('pilihan_1', $p)))
                ->when($request->q, fn ($q, $s) => $q->whereHas('user', fn ($u) => $u->where('nama_lengkap', 'like', "%$s%")->orWhere('nim', 'like', "%$s%")))
                ->latest('selesai_at')->paginate(25)->withQueryString(),
            'aspek'     => PemetaanService::ASPEK,
            'prodiList' => ProgramStudy::orderBy('namaProdi')->get(['kodeProdi', 'namaProdi', 'jenjang']),
            'belum'     => User::whereNotNull('nim')->where('is_pemetaan_selesai', false)->count(),
        ]);
    }

    // ---------------------------------------------------------------- bantu
    private function queryPendaftar(Request $request)
    {
        $q = User::query()->where('users.role', 'user')->terlihatOleh($request->user());

        if ($s = trim((string) $request->q)) {
            $q->where(fn ($w) => $w->where('nama_lengkap', 'like', "%$s%")->orWhere('email', 'like', "%$s%")
                ->orWhere('no_whatsapp', 'like', "%$s%")->orWhere('nim', 'like', "%$s%")->orWhere('nomor_registrasi', 'like', "%$s%"));
        }
        if ($request->jenjang) {
            $q->where('jenjang', $request->jenjang);
        }
        if ($request->prodi) {
            $q->where('users.pilihan_1', $request->prodi); // BARU
        }
        if ($request->tahap && isset(self::TAHAP[$request->tahap])) {
            $this->filterTahap($q, $request->tahap);
        }

        return $q;
    }

    private function filterTahap($q, string $tahap)
    {
        return match ($tahap) {
            'akun'          => $q->whereNull('pilihan_1'),
            'prodi'         => $q->whereNotNull('pilihan_1')->whereNull('reward_id'),
            'klaim'         => $q->where('reward_status', 'belum_diunggah'),
            'menunggu'      => $q->where('reward_status', 'menunggu_verifikasi'),
            'ditolak'       => $q->where('reward_status', 'tidak_terverifikasi'),
            'terverifikasi' => $q->where('reward_status', 'terverifikasi')->whereNull('nim'),
            'nim'           => $q->whereNotNull('nim')->where('is_pemetaan_selesai', false),
            'pemetaan'      => $q->where('is_pemetaan_selesai', true),
            default         => $q,
        };
    }
}
