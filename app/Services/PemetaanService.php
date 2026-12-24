<?php

namespace App\Services;

use App\Models\PemetaanPernyataan;

/**
 * Penilaian dan rekomendasi Pemetaan Potensi (SOP langkah 34-36).
 * Bersifat pembinaan, bukan seleksi: tidak ada jawaban benar atau salah.
 */
class PemetaanService
{
    public const ASPEK = [
        'penalaran'     => 'Penalaran dan analitis',
        'ketekunan'     => 'Ketekunan belajar',
        'kepemimpinan'  => 'Kepemimpinan dan organisasi',
        'teknologi'     => 'Minat teknologi dan bidang studi',
        'wirausaha'     => 'Jiwa kewirausahaan',
        'seni_olahraga' => 'Minat seni dan olahraga',
    ];

    public const PILIHAN = [
        4 => 'Sangat sesuai',
        3 => 'Sesuai',
        2 => 'Kurang sesuai',
        1 => 'Tidak sesuai',
    ];

    private const REKOMENDASI = [
        'penalaran' => [
            'akademik'     => ['Kelompok studi pemecahan masalah dan analisis data', 'Asisten praktikum atau asisten dosen', 'Program riset mahasiswa (PKM, MBKM riset)'],
            'non_akademik' => ['Klub debat dan kajian keilmuan', 'Lomba karya tulis ilmiah dan olimpiade'],
        ],
        'ketekunan' => [
            'akademik'     => ['Pendampingan belajar oleh dosen pembimbing akademik', 'Kelompok belajar dan tutor sebaya', 'Target IPK dan rencana studi per semester'],
            'non_akademik' => ['Pelatihan manajemen waktu dan kebiasaan belajar'],
        ],
        'kepemimpinan' => [
            'akademik'     => ['Peran ketua kelompok pada tugas dan proyek mata kuliah'],
            'non_akademik' => ['Pengurus HIMA program studi', 'Pengurus BEM atau DPM', 'Pelatihan kepemimpinan dan organisasi'],
        ],
        'teknologi' => [
            'akademik'     => ['Asisten laboratorium bidang studi', 'Kelompok studi bidang ilmu program studi', 'Magang atau proyek industri (MBKM)'],
            'non_akademik' => ['UKM sains dan teknologi', 'Kompetisi tingkat nasional di bidang studi'],
        ],
        'wirausaha' => [
            'akademik'     => ['Mata kuliah dan program kewirausahaan (MBKM wirausaha)'],
            'non_akademik' => ['Program mahasiswa wirausaha dan inkubator bisnis', 'Komunitas wirausaha muda Muhammadiyah'],
        ],
        'seni_olahraga' => [
            'akademik'     => ['Kegiatan pengembangan diri yang diakui sebagai bagian dari kurikulum'],
            'non_akademik' => ['UKM seni dan budaya', 'UKM olahraga dan kejuaraan antarkampus', 'Hizbul Wathan dan kegiatan kepemudaan'],
        ],
    ];

    private const SARAN_PENGEMBANGAN = [
        'penalaran'     => 'Ikuti kelompok studi atau latihan soal analitis secara bertahap.',
        'ketekunan'     => 'Mulai dari jadwal belajar sederhana dan minta pendampingan dosen wali.',
        'kepemimpinan'  => 'Coba peran kecil di kepanitiaan sebelum memegang jabatan pengurus.',
        'teknologi'     => 'Kenali dahulu laboratorium dan kelompok studi di program studi Anda.',
        'wirausaha'     => 'Ikuti seminar atau pelatihan kewirausahaan pengantar tanpa target usaha.',
        'seni_olahraga' => 'Cicipi satu UKM yang paling menarik, tanpa kewajiban berprestasi.',
    ];

    /** Pernyataan aktif berurutan. */
    public function pernyataan()
    {
        return PemetaanPernyataan::where('is_active', true)->orderBy('nomor')->get();
    }

    /**
     * Skor 0-100 per aspek = jumlah nilai / (jumlah pernyataan terjawab x 4).
     * Aspek tanpa jawaban bernilai null.
     */
    public function hitungSkor(array $jawaban): array
    {
        $per = [];
        foreach ($this->pernyataan() as $p) {
            $nilai = $jawaban[$p->nomor] ?? $jawaban[(string) $p->nomor] ?? null;
            if ($nilai === null) continue;
            $per[$p->aspek]['jumlah'] = ($per[$p->aspek]['jumlah'] ?? 0) + (int) $nilai;
            $per[$p->aspek]['n']      = ($per[$p->aspek]['n'] ?? 0) + 1;
        }

        $skor = [];
        foreach (array_keys(self::ASPEK) as $aspek) {
            $skor[$aspek] = isset($per[$aspek])
                ? (int) round($per[$aspek]['jumlah'] / ($per[$aspek]['n'] * 4) * 100)
                : null;
        }

        return $skor;
    }

    /** Dua jalur rekomendasi: akademik dan non-akademik, disusun dari tiga aspek tertinggi. */
    public function susunRekomendasi(array $skor): array
    {
        $terisi = array_filter($skor, fn ($v) => $v !== null);
        arsort($terisi);
        $urut = array_keys($terisi);

        $akademik = $nonAkademik = [];
        foreach (array_slice($urut, 0, 3) as $aspek) {
            foreach (self::REKOMENDASI[$aspek]['akademik'] as $item)     $akademik[]    = $item;
            foreach (self::REKOMENDASI[$aspek]['non_akademik'] as $item) $nonAkademik[] = $item;
        }

        $terendah = $urut ? end($urut) : null;

        return [
            'akademik'           => array_slice(array_values(array_unique($akademik)), 0, 3),
            'non_akademik'       => array_slice(array_values(array_unique($nonAkademik)), 0, 3),
            'perlu_dikembangkan' => $terendah ? [
                'aspek' => $terendah,
                'label' => self::ASPEK[$terendah],
                'skor'  => $terisi[$terendah],
                'saran' => self::SARAN_PENGEMBANGAN[$terendah],
            ] : null,
        ];
    }
}
