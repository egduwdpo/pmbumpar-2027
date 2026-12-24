<?php

namespace App\Http\Controllers;

use App\Models\Guidebook;
use App\Models\GuidebookAktivitas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Admin: unggah dan atur guidebook, serta memantau siapa yang membukanya (SOP langkah 10-12, indikator Bagian O). */
class AdminGuidebookController extends Controller
{
    public function index()
    {
        return view('admin.guidebook.index', $this->dataIndex());
    }

    /** Dipisah agar mudah diuji. */
    public function dataIndex(): array
    {
        $pendaftar = fn () => User::query()->where('users.role', 'user')->where('is_verified', true);

        $totalPendaftar = $pendaftar()->count();
        $sudahMembuka   = $pendaftar()->whereNotNull('guidebook_opened_at')->count();

        // Indikator Bagian O: persentase pendaftar yang membuka guidebook SEBELUM membuka Menu 1 (target minimal 70%)
        $menu1 = DB::table('guidebook_aktivitas')->where('aksi', 'menu1_dibuka')->select('user_id', DB::raw('MIN(created_at) as t1'))->groupBy('user_id');
        $buka  = DB::table('guidebook_aktivitas')->whereIn('aksi', ['buka_file', 'unduh'])->select('user_id', DB::raw('MIN(created_at) as t0'))->groupBy('user_id');
        $bukaMenu1       = DB::query()->fromSub($menu1, 'm')->count();
        $sebelumMenu1    = DB::query()->fromSub($menu1, 'm')->joinSub($buka, 'b', 'b.user_id', '=', 'm.user_id')->whereColumn('b.t0', '<=', 'm.t1')->count();

        $hitungAksi = fn (string $aksi) => DB::table('guidebook_aktivitas')->where('aksi', $aksi)->distinct()->count('user_id');

        // Minat per program studi (SOP langkah 12): pendaftar yang membuka guidebook, dikelompokkan menurut prodi pilihan 1
        $perProdi = $pendaftar()->whereNotNull('users.pilihan_1')
            ->join('program_studis', 'program_studis.kodeProdi', '=', 'users.pilihan_1')
            ->select('program_studis.namaProdi',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN users.guidebook_opened_at IS NOT NULL THEN 1 ELSE 0 END) as membuka'))
            ->groupBy('program_studis.namaProdi')->orderByDesc('membuka')->limit(12)->get();

        return [
            'versi'      => Guidebook::withCount(['aktivitas as dibuka' => fn ($q) => $q->whereIn('aksi', ['buka_file', 'unduh'])])->latest('id')->get(),
            'aktifTersedia' => Guidebook::aktif(),
            'stat' => [
                'total'          => $totalPendaftar,
                'membuka'        => $sudahMembuka,
                'persen'         => $totalPendaftar ? round($sudahMembuka / $totalPendaftar * 100, 1) : 0,
                'popup'          => $hitungAksi('popup_dilihat'),
                'baca_sekarang'  => $hitungAksi('baca_sekarang'),
                'nanti_saja'     => $hitungAksi('nanti_saja'),
                'menu1'          => $bukaMenu1,
                'sebelum_menu1'  => $sebelumMenu1,
                'persen_menu1'   => $bukaMenu1 ? round($sebelumMenu1 / $bukaMenu1 * 100, 1) : null,
            ],
            'perProdi'   => $perProdi,
            'terbaru'    => GuidebookAktivitas::with('user')->latest('id')->limit(15)->get(),
            'labelAksi'  => [
                'popup_dilihat' => 'Pop-up ditampilkan', 'baca_sekarang' => 'Tekan "Baca Sekarang"', 'nanti_saja' => 'Tekan "Nanti saja"',
                'kunjungi' => 'Membuka halaman guidebook', 'buka_file' => 'Membuka berkas', 'unduh' => 'Mengunduh berkas', 'menu1_dibuka' => 'Membuka Menu 1',
            ],
        ];
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul'    => 'required|string|max:150',
            'berkas'   => 'required|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,odt|max:30720',
        ], [
            'berkas.required' => 'Pilih berkas guidebook terlebih dahulu.',
            'berkas.mimes'    => 'Format berkas harus PDF, Word, PowerPoint, Excel, atau ODT.',
            'berkas.max'      => 'Ukuran berkas maksimal 30 MB.',
            'berkas.uploaded' => 'Berkas gagal diunggah. Periksa batas upload_max_filesize dan post_max_size pada php.ini (Laragon: Menu > PHP > php.ini).',
        ]);

        $file = $request->file('berkas');
        $ext  = strtolower($file->getClientOriginalExtension());
        $path = $file->storeAs('guidebook', Str::slug($data['judul']) . '-' . now()->format('YmdHis') . '.' . $ext, Guidebook::DISK);

        $aktifkan = $request->boolean('aktifkan', true);

        DB::transaction(function () use ($data, $file, $ext, $path, $aktifkan, $request) {
            if ($aktifkan) {
                Guidebook::query()->update(['is_active' => false]);
            }

            Guidebook::create([
                'judul'         => $data['judul'],
                'path'          => $path,
                'nama_asli'     => $file->getClientOriginalName(),
                'ekstensi'      => $ext,
                'ukuran'        => $file->getSize(),
                'is_active'     => $aktifkan,
                'diunggah_oleh' => $request->user()->id,
            ]);
        });

        return back()->with('success', 'Guidebook berhasil diunggah' . ($aktifkan ? ' dan langsung ditayangkan kepada pendaftar.' : ' (belum diaktifkan).'));
    }

    public function aktifkan(Guidebook $guidebook)
    {
        abort_unless(Storage::disk(Guidebook::DISK)->exists($guidebook->path), 404, 'Berkas fisik tidak ditemukan.');

        DB::transaction(function () use ($guidebook) {
            Guidebook::query()->update(['is_active' => false]);
            $guidebook->update(['is_active' => true]);
        });

        return back()->with('success', '"' . $guidebook->judul . '" sekarang menjadi guidebook aktif.');
    }

    public function nonaktifkan(Guidebook $guidebook)
    {
        $guidebook->update(['is_active' => false]);

        return back()->with('success', 'Guidebook dinonaktifkan. Panel dan pop-up guidebook tidak tampil sampai ada yang diaktifkan.');
    }

    public function destroy(Guidebook $guidebook)
    {
        Storage::disk(Guidebook::DISK)->delete($guidebook->path);
        $guidebook->delete(); // catatan aktivitas tetap disimpan untuk pemantauan

        return back()->with('success', 'Guidebook dihapus.');
    }

    /** Pratinjau/unduh oleh admin (tidak dicatat sebagai aktivitas pendaftar). */
    public function berkas(Guidebook $guidebook)
    {
        abort_unless(Storage::disk(Guidebook::DISK)->exists($guidebook->path), 404);

        return $guidebook->adalahPdf()
            ? Storage::disk(Guidebook::DISK)->response($guidebook->path, $guidebook->namaUnduh(), ['Content-Type' => 'application/pdf'], 'inline')
            : Storage::disk(Guidebook::DISK)->download($guidebook->path, $guidebook->namaUnduh());
    }
}
