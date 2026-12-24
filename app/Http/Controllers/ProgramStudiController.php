<?php

namespace App\Http\Controllers;

use App\Models\ProgramStudy;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Kelola program studi + biaya per prodi.
 *  - biaya pendidikan per semester  (biaya_pmb.biaya_ukt)
 *  - biaya registrasi ulang khusus prodi (biaya_pmb.biaya_registrasi; kosong = ikut tarif jenjang)
 * Biaya disimpan per tahun angkatan (config pmb.tahun_angkatan); sistem memakai tahun terbaru.
 */
class ProgramStudiController extends Controller
{
    public function index(Request $request)
    {
        $query = ProgramStudy::query();

        if ($request->filled('fakultas')) {
            $query->where('fakultas', $request->fakultas);
        }
        if ($request->filled('jenjang')) {
            $query->where('jenjang', $request->jenjang);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q->where('kodeProdi', 'LIKE', "%{$s}%")->orWhere('namaProdi', 'LIKE', "%{$s}%")->orWhere('fakultas', 'LIKE', "%{$s}%"));
        }

        $programStudis = $query->orderBy('fakultas')->orderBy('jenjang')->orderBy('namaProdi')->paginate(10)->withQueryString();

        // Biaya terbaru per prodi, ditempelkan sebagai atribut agar ikut di json_encode($prodi) pada tombol Edit
        $biaya = DB::table('biaya_pmb')->whereIn('kodeProdi', $programStudis->pluck('kodeProdi'))
            ->orderBy('tahun')->get()->groupBy('kodeProdi')->map(fn ($r) => $r->last());

        $programStudis->getCollection()->transform(function ($p) use ($biaya) {
            $b = $biaya[$p->kodeProdi] ?? null;
            $p->biaya_ukt        = $b ? (float) $b->biaya_ukt : null;
            $p->biaya_registrasi = ($b && $b->biaya_registrasi !== null) ? (float) $b->biaya_registrasi : null;

            return $p;
        });

        return view('admin.program-study.index', [
            'programStudis' => $programStudis,
            'fakultasList'  => ProgramStudy::select('fakultas')->distinct()->orderBy('fakultas')->pluck('fakultas'),
            'totalProdi'    => ProgramStudy::count(),
            'totalS1'       => ProgramStudy::where('jenjang', 'S1')->count(),
            'totalS2'       => ProgramStudy::where('jenjang', 'S2')->count(),
            'totalS3'       => ProgramStudy::where('jenjang', 'S3')->count(),
            'tahunBiaya'    => (int) config('pmb.tahun_angkatan'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kodeProdi'        => 'required|string|max:50|unique:program_studis,kodeProdi',
            'namaProdi'        => 'required|string|max:255',
            'fakultas'         => 'required|string|max:255',
            'jenjang'          => 'required|in:S1,S2,S3',
            'kuota'            => 'required|integer|min:0',
            'biaya_ukt'        => 'nullable|numeric|min:0',
            'biaya_registrasi' => 'nullable|numeric|min:0',
        ], [
            'kodeProdi.required' => 'Kode Prodi wajib diisi',
            'kodeProdi.unique'   => 'Kode Prodi sudah digunakan',
            'namaProdi.required' => 'Nama Prodi wajib diisi',
            'fakultas.required'  => 'Fakultas wajib diisi',
            'jenjang.in'         => 'Jenjang harus salah satu dari: S1, S2, S3',
            'kuota.required'     => 'Kuota wajib diisi',
        ]);

        try {
            DB::transaction(function () use ($data) {
                ProgramStudy::create([
                    'kodeProdi' => $data['kodeProdi'], 'namaProdi' => $data['namaProdi'],
                    'fakultas' => $data['fakultas'], 'jenjang' => $data['jenjang'], 'kuota' => $data['kuota'],
                ]);
                $this->simpanBiaya($data['kodeProdi'], $data['biaya_ukt'] ?? null, $data['biaya_registrasi'] ?? null);
            });

            Log::info('Program Studi dibuat', ['kodeProdi' => $data['kodeProdi'], 'admin_id' => auth()->id()]);

            return redirect()->route('admin.program-studi.index')->with('success', 'Program Studi berhasil ditambahkan!');
        } catch (\Throwable $e) {
            Log::error('Gagal membuat Program Studi', ['error' => $e->getMessage()]);

            return redirect()->route('admin.program-studi.index')->with('error', 'Gagal menambahkan Program Studi: ' . $e->getMessage());
        }
    }

    /**
     * Mengubah data prodi, termasuk KODE prodi. Bila kode berubah, semua data yang memakainya ikut dipindah
     * dalam satu transaksi: biaya prodi dan pilihan prodi para pendaftar. NIM yang sudah terbit tidak berubah.
     */
    public function update(Request $request, string $kodeProdi)
    {
        $prodi = ProgramStudy::where('kodeProdi', $kodeProdi)->firstOrFail();

        $data = $request->validate([
            'kodeProdi'        => ['required', 'string', 'max:50', 'regex:/^[A-Za-z0-9]+$/', 'unique:program_studis,kodeProdi,' . $kodeProdi . ',kodeProdi'],
            'namaProdi'        => 'required|string|max:255',
            'fakultas'         => 'required|string|max:255',
            'jenjang'          => 'required|in:S1,S2,S3',
            'kuota'            => 'required|integer|min:0',
            'biaya_ukt'        => 'nullable|numeric|min:0',
            'biaya_registrasi' => 'nullable|numeric|min:0',
        ], [
            'kodeProdi.regex'  => 'Kode Prodi hanya boleh huruf dan angka (tanpa spasi atau simbol), karena dipakai pada NIM.',
            'kodeProdi.unique' => 'Kode Prodi sudah digunakan program studi lain.',
        ]);

        if ($data['jenjang'] !== $prodi->jenjang) {
            $dipakai = User::where('pilihan_1', $kodeProdi)->orWhere('pilihan_2', $kodeProdi)->count();
            if ($dipakai > 0) {
                return redirect()->route('admin.program-studi.index')
                    ->with('error', "Jenjang tidak dapat diubah: {$dipakai} pendaftar sudah memilih prodi ini.");
            }
        }

        $kodeBaru = $data['kodeProdi'];
        $terdampak = 0;

        try {
            DB::transaction(function () use ($data, $kodeProdi, $kodeBaru, &$terdampak) {
                if ($kodeBaru !== $kodeProdi) {
                    $terdampak = $this->pindahKode($kodeProdi, $kodeBaru);
                }

                ProgramStudy::where('kodeProdi', $kodeBaru)->update([
                    'namaProdi' => $data['namaProdi'], 'fakultas' => $data['fakultas'],
                    'jenjang' => $data['jenjang'], 'kuota' => $data['kuota'],
                ]);
                $this->simpanBiaya($kodeBaru, $data['biaya_ukt'] ?? null, $data['biaya_registrasi'] ?? null);
            });

            $pesan = 'Program Studi berhasil diupdate!';
            if ($kodeBaru !== $kodeProdi) {
                $pesan = "Kode prodi diubah dari {$kodeProdi} menjadi {$kodeBaru}. {$terdampak} pendaftar ikut diperbarui; NIM yang sudah terbit tidak berubah.";
            }

            return redirect()->route('admin.program-studi.index')->with('success', $pesan);
        } catch (\Throwable $e) {
            Log::error('Gagal mengubah Program Studi', ['error' => $e->getMessage(), 'kodeProdi' => $kodeProdi]);

            return redirect()->route('admin.program-studi.index')->with('error', 'Gagal mengupdate Program Studi: ' . $e->getMessage());
        }
    }

    /**
     * Memindahkan seluruh rujukan dari kode lama ke kode baru. Dilakukan dengan menyalin baris prodi dengan kode baru
     * lebih dulu (agar foreign key biaya_pmb tidak terlanggar), memindahkan rujukan, lalu menghapus baris lama.
     * Harus dipanggil di dalam transaksi. Mengembalikan jumlah pendaftar yang pilihan prodinya ikut berpindah.
     */
    public function pindahKode(string $lama, string $baru): int
    {
        DB::table('users')->where('kode_prodi', $lama)->update(['kode_prodi' => $baru]);
        $baris = (array) DB::table('program_studis')->where('kodeProdi', $lama)->first();
        $baris['kodeProdi'] = $baru;
        DB::table('program_studis')->insert($baris);

        DB::table('biaya_pmb')->where('kodeProdi', $lama)->update(['kodeProdi' => $baru]);

        $p1 = DB::table('users')->where('pilihan_1', $lama)->update(['pilihan_1' => $baru]);
        $p2 = DB::table('users')->where('pilihan_2', $lama)->update(['pilihan_2' => $baru]);

        DB::table('program_studis')->where('kodeProdi', $lama)->delete();

        return $p1 + $p2;
    }

    public function destroy(string $kodeProdi)
    {
        try {
            $prodi = ProgramStudy::where('kodeProdi', $kodeProdi)->firstOrFail();

            $dipakai = User::where('pilihan_1', $kodeProdi)->orWhere('pilihan_2', $kodeProdi)->count();
            if ($dipakai > 0) {
                return redirect()->route('admin.program-studi.index')
                    ->with('error', "Tidak dapat menghapus! Ada {$dipakai} pendaftar yang memilih program studi ini.");
            }

            DB::transaction(function () use ($prodi, $kodeProdi) {
                DB::table('biaya_pmb')->where('kodeProdi', $kodeProdi)->delete(); // biaya ikut terhapus bersama prodinya
                $prodi->delete();
            });

            return redirect()->route('admin.program-studi.index')->with('success', 'Program Studi berhasil dihapus!');
        } catch (\Throwable $e) {
            Log::error('Gagal menghapus Program Studi', ['error' => $e->getMessage(), 'kodeProdi' => $kodeProdi]);

            return redirect()->route('admin.program-studi.index')->with('error', 'Gagal menghapus Program Studi: ' . $e->getMessage());
        }
    }

    /** Menyimpan biaya untuk tahun angkatan berjalan. Dua-duanya kosong = tidak mengubah apa pun. */
    private function simpanBiaya(string $kodeProdi, $ukt, $registrasi): void
    {
        $ukt = ($ukt === null || $ukt === '') ? null : $ukt;
        $registrasi = ($registrasi === null || $registrasi === '') ? null : $registrasi;

        $tahun = (int) config('pmb.tahun_angkatan');
        $ada   = DB::table('biaya_pmb')->where('kodeProdi', $kodeProdi)->where('tahun', $tahun)->exists();

        if ($ukt === null && ! $ada && $registrasi === null) {
            return;
        }

        DB::table('biaya_pmb')->updateOrInsert(
            ['kodeProdi' => $kodeProdi, 'tahun' => $tahun],
            ['biaya_ukt' => $ukt, 'biaya_registrasi' => $registrasi] + ($ada ? [] : ['biaya_pendaftaran' => 0])
        );
    }
}
