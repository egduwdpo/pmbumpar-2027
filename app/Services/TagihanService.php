<?php

namespace App\Services;

use App\Models\BiayaPmb;
use App\Models\Reward;
use App\Models\TarifJenjang;
use App\Models\User;


class TagihanService
{
    /** Biaya pendidikan per semester untuk satu prodi (biaya_pmb.biaya_ukt, tahun terbaru). */
    public function biayaPendidikan(?string $kodeProdi): ?float
    {
        if (! $kodeProdi) {
            return null;
        }

        $row = BiayaPmb::where('kodeProdi', $kodeProdi)
            ->whereNotNull('biaya_ukt')
            ->orderByDesc('tahun')
            ->first();

        return $row ? (float) $row->biaya_ukt : null;
    }

    
    public function tarifRegistrasi(string $jenjang, ?string $kodeProdi): float
    {
        if ($kodeProdi) {
            $row = BiayaPmb::where('kodeProdi', $kodeProdi)->whereNotNull('biaya_registrasi')->orderByDesc('tahun')->first();
            if ($row) {
                return (float) $row->biaya_registrasi;
            }
        }

        return (float) TarifJenjang::untuk($jenjang)->registrasi_ulang;
    }

    /** Rincian tagihan registrasi ulang (Menu 3) + potongan semester 1 (informasi, ditagih di SIAKAD). */
    public function hitung(User $user): array
    {
        $reward  = $user->reward;
        $jenjang = $user->jenjang ?: 'S1';
        $tarif   = TarifJenjang::untuk($jenjang);

        // --- formulir
        $formulirDitetapkan = $tarif->formulir !== null;
        $formulirBebas      = (bool) ($reward?->gratis_formulir);
        $formulirBayar      = (! $formulirBebas && $formulirDitetapkan) ? (float) $tarif->formulir : 0.0;

        // --- registrasi ulang
        $registrasiBebas = (bool) ($reward?->gratis_registrasi);
        $tarifReg        = $this->tarifRegistrasi($jenjang, $user->pilihan_1);
        $registrasiBayar = $registrasiBebas ? 0.0 : $tarifReg;

        // --- semester 1 (ditagih di SIAKAD)
        $biaya    = $this->biayaPendidikan($user->pilihan_1);
        $persen   = $user->potonganPersenEfektif();
        $potongan = $biaya !== null ? round($biaya * $persen / 100) : 0.0;

        return [
            'jenjang'    => $jenjang,
            'formulir'   => [
                'tarif'      => $formulirDitetapkan ? (float) $tarif->formulir : null,
                'ditetapkan' => $formulirDitetapkan,
                'dibebaskan' => $formulirBebas,
                'bayar'      => $formulirBayar,
            ],
            'registrasi' => [
                'tarif'      => $tarifReg,
                'dibebaskan' => $registrasiBebas,
                'bayar'      => $registrasiBayar,
            ],
            'total'      => $formulirBayar + $registrasiBayar,
            'semester1'  => [
                'biaya'    => $biaya,
                'persen'   => $persen,
                'potongan' => (float) $potongan,
                'bayar'    => $biaya !== null ? $biaya - $potongan : null,
            ],
        ];
    }

    /**
     * Nilai manfaat reward dalam rupiah untuk prodi yang dipilih pendaftar (SOP Bagian J unsur 5).
     * Biaya formulir yang belum ditetapkan tidak dihitung.
     */
    public function nilaiManfaat(Reward $reward, ?string $kodeProdi, string $jenjang, ?int $persenOverride = null): int
    {
        $tarif = TarifJenjang::untuk($jenjang);
        $nilai = 0.0;

        if ($reward->gratis_registrasi) {
            $nilai += $this->tarifRegistrasi($jenjang, $kodeProdi);
        }
        if ($reward->gratis_formulir && $tarif->formulir !== null) {
            $nilai += (float) $tarif->formulir;
        }

        $persen = $persenOverride ?? $reward->potongan_persen;
        $biaya  = $this->biayaPendidikan($kodeProdi);
        if ($persen && $biaya !== null) {
            $nilai += $biaya * $persen / 100;
        }

        return (int) round($nilai);
    }

    public static function rupiah($angka): string
    {
        return 'Rp' . number_format((float) $angka, 0, ',', '.');
    }
}
