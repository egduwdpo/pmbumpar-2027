<?php

namespace App\Http\Controllers;

use App\Models\PemetaanHasil;
use App\Services\PemetaanService;
use Illuminate\Http\Request;

/** Menu 4 - Pemetaan Potensi (SOP langkah 34-36). */
class PemetaanController extends Controller
{
    public function __construct(private PemetaanService $service) {}

    private function sisaDetik(PemetaanHasil $h): int
    {
        return max(0, (int) config('pmb.pemetaan_menit') * 60 - (int) $h->mulai_at->diffInSeconds(now()));
    }

    public function index(Request $request)
    {
        $user  = $request->user();
        $hasil = PemetaanHasil::where('user_id', $user->id)->first();

        if ($hasil && $hasil->status === 'selesai') {
            return redirect()->route('pemetaan.hasil');
        }

        return view('pmb.pemetaan-intro', [
            'user'     => $user,
            'jumlah'   => $this->service->pernyataan()->count(),
            'menit'    => config('pmb.pemetaan_menit'),
            'aspek'    => PemetaanService::ASPEK,
            'berjalan' => (bool) $hasil,
        ]);
    }

    public function mulai(Request $request)
    {
        $request->validate(['jujur' => 'accepted'], ['jujur.accepted' => 'Centang pernyataan kesediaan menjawab apa adanya.']);

        PemetaanHasil::firstOrCreate(
            ['user_id' => $request->user()->id],
            ['status' => 'berjalan', 'mulai_at' => now(), 'jawaban' => []]
        );

        return redirect()->route('pemetaan.kerjakan');
    }

    public function kerjakan(Request $request)
    {
        $hasil = PemetaanHasil::where('user_id', $request->user()->id)->first();

        if (! $hasil) {
            return redirect()->route('pemetaan.index');
        }
        if ($hasil->status === 'selesai') {
            return redirect()->route('pemetaan.hasil');
        }
        if ($this->sisaDetik($hasil) <= 0) {
            $this->finalkan($hasil);

            return redirect()->route('pemetaan.hasil')->with('info', 'Waktu habis. Jawaban yang sudah tersimpan dihitung.');
        }

        // no-store: browser tidak boleh menyimpan salinan halaman soal
        return response()->view('pmb.pemetaan-kerjakan', [
            'pernyataan' => $this->service->pernyataan()->map(fn ($p) => [
                'nomor' => $p->nomor,
                'aspek' => PemetaanService::ASPEK[$p->aspek] ?? $p->aspek,
                'teks'  => $p->teks,
            ])->values(),
            'jawaban' => (object) ($hasil->jawaban ?? []),
            'sisa'    => $this->sisaDetik($hasil),
            'pilihan' => PemetaanService::PILIHAN,
        ])->header('Cache-Control', 'no-store, must-revalidate');
    }

    /** Simpan otomatis tiap jawaban (AJAX). */
    public function simpan(Request $request)
    {
        $hasil = PemetaanHasil::where('user_id', $request->user()->id)->where('status', 'berjalan')->first();
        if (! $hasil) {
            return response()->json(['success' => false], 404);
        }

        if ($this->sisaDetik($hasil) <= 0) {
            $this->finalkan($hasil);

            return response()->json(['success' => true, 'selesai' => true, 'redirect' => route('pemetaan.hasil')]);
        }

        $data = $request->validate(['nomor' => 'required|integer|min:1|max:200', 'nilai' => 'required|integer|between:1,4']);
        abort_unless($this->service->pernyataan()->pluck('nomor')->contains($data['nomor']), 422);

        $jawaban = $hasil->jawaban ?? [];
        $jawaban[$data['nomor']] = $data['nilai'];
        $hasil->update(['jawaban' => $jawaban]);

        return response()->json(['success' => true, 'terjawab' => count($jawaban)]);
    }

    public function selesai(Request $request)
    {
        $hasil = PemetaanHasil::where('user_id', $request->user()->id)->where('status', 'berjalan')->first();
        if (! $hasil) {
            return redirect()->route('pemetaan.index');
        }

        $total    = $this->service->pernyataan()->count();
        $terjawab = count($hasil->jawaban ?? []);

        if ($terjawab < $total && $this->sisaDetik($hasil) > 0) {
            return redirect()->route('pemetaan.kerjakan')->with('error', 'Masih ada pernyataan yang belum dijawab (' . $terjawab . ' dari ' . $total . ').');
        }

        $this->finalkan($hasil);

        return redirect()->route('pemetaan.hasil');
    }

    public function hasil(Request $request)
    {
        $user  = $request->user();
        $hasil = PemetaanHasil::where('user_id', $user->id)->where('status', 'selesai')->first();

        if (! $hasil) {
            return redirect()->route('pemetaan.index');
        }

        return view('pmb.pemetaan-hasil', [
            'user'        => $user,
            'prodi'       => $user->programStudiPilihan1,
            'skor'        => collect($hasil->skor ?? [])->filter(fn ($v) => $v !== null)->sortDesc(),
            'aspek'       => PemetaanService::ASPEK,
            'rekomendasi' => $hasil->rekomendasi,
        ]);
    }

    private function finalkan(PemetaanHasil $hasil): void
    {
        $skor = $this->service->hitungSkor($hasil->jawaban ?? []);

        $hasil->update([
            'status'      => 'selesai',
            'selesai_at'  => now(),
            'skor'        => $skor,
            'rekomendasi' => $this->service->susunRekomendasi($skor),
        ]);

        $hasil->user->forceFill(['is_pemetaan_selesai' => true])->save();
    }
}