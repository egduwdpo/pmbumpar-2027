<?php

namespace App\Http\Controllers\Admin;

use App\Exports\RplPendaftarExport;
use App\Http\Controllers\Controller;
use App\Models\NimRpl;
use App\Models\ProgramStudy;
use App\Models\User;
use App\Services\NimService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Facades\Excel;

class RplPendaftarController extends Controller
{
    public function index(Request $request)
    {
        NimService::ensureBiodataColumns();

        $user    = $request->user();
        $perPage = in_array((int) $request->per_page, [10, 15, 20, 25, 50], true) ? (int) $request->per_page : 20;

        $mahasiswa = $this->queryPendaftarRpl($request)
            ->orderByDesc('nim_rpl.id')
            ->paginate($perPage)
            ->withQueryString();

        $skemaList = Schema::hasColumn('nim_rpl', 'skema')
            ? $this->scopedBaseQuery($user)
                ->whereNotNull('nim_rpl.skema')
                ->where('nim_rpl.skema', '!=', '')
                ->distinct()
                ->orderBy('nim_rpl.skema')
                ->pluck('nim_rpl.skema')
            : collect();

        return view('admin.pendaftar.rpl', [
            'mahasiswa'   => $mahasiswa,
            'prodiList'   => $this->prodiListUntuk($user),
            'jenjangList' => config('pmb.jenjang', []),
            'skemaList'   => $skemaList,
            'bisaExport'  => $user->bolehExportRpl(),
        ]);
    }

    public function export(Request $request)
    {
        abort_unless($request->user()->bolehExportRpl(), 403, 'Anda tidak memiliki akses untuk mengekspor data pendaftar RPL.');

        NimService::ensureBiodataColumns();

        $rows = $this->queryPendaftarRpl($request)
            ->orderBy('nim_rpl.id')
            ->get();

        $prodiMap = ProgramStudy::get(['kodeProdi', 'namaProdi', 'jenjang', 'fakultas'])->keyBy('kodeProdi');

        return Excel::download(
            new RplPendaftarExport($rows, $prodiMap),
            'pendaftar-rpl-' . now()->format('Ymd-His') . '.xlsx'
        );
    }

    private function scopedBaseQuery(User $user): Builder
    {
        return NimRpl::query()
            ->when($user->role === 'admin-prodi', fn (Builder $query) => $query->where('nim_rpl.kode_prodi', $user->kode_prodi ?: '-'))
            ->when($user->role === 'admin-fakultas', fn (Builder $query) => $query->whereIn(
                'nim_rpl.kode_prodi',
                ProgramStudy::where('fakultas', $user->fakultas ?: '-')->select('kodeProdi')
            ));
    }

    private function queryPendaftarRpl(Request $request): Builder
    {
        $q       = trim((string) $request->query('q'));
        $jenjang = trim((string) $request->query('jenjang'));
        $prodi   = trim((string) $request->query('prodi'));
        $skema   = trim((string) $request->query('skema'));

        $kolomCari = array_values(array_filter(
            ['nama_lengkap', 'nama', 'email', 'no_hp', 'no_whatsapp', 'nim', 'no_daftar', 'nik', 'asal_pendidikan'],
            fn (string $kolom) => Schema::hasColumn('nim_rpl', $kolom)
        ));

        return $this->scopedBaseQuery($request->user())
            ->when($q !== '' && ! empty($kolomCari), fn (Builder $query) => $query->where(function (Builder $w) use ($q, $kolomCari) {
                foreach ($kolomCari as $kolom) {
                    $w->orWhere("nim_rpl.{$kolom}", 'like', "%{$q}%");
                }
            }))
            ->when($jenjang !== '', fn (Builder $query) => $query->whereIn(
                'nim_rpl.kode_prodi',
                ProgramStudy::where('jenjang', $jenjang)->select('kodeProdi')
            ))
            ->when($prodi !== '', fn (Builder $query) => $query->where('nim_rpl.kode_prodi', $prodi))
            ->when($skema !== '' && Schema::hasColumn('nim_rpl', 'skema'), fn (Builder $query) => $query->where('nim_rpl.skema', $skema));
    }

    private function prodiListUntuk(User $user)
    {
        return ProgramStudy::query()
            ->when($user->role === 'admin-prodi', fn ($q) => $q->where('kodeProdi', $user->kode_prodi ?: '-'))
            ->when($user->role === 'admin-fakultas', fn ($q) => $q->where('fakultas', $user->fakultas ?: '-'))
            ->orderBy('namaProdi')
            ->get(['kodeProdi', 'namaProdi', 'jenjang', 'fakultas']);
    }
}
