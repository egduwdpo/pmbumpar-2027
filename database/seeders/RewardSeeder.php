<?php

namespace Database\Seeders;

use App\Models\Reward;
use Illuminate\Database\Seeder;

/**
 * Matriks reward = Lampiran 1-3 SK Rektor 719/KEP/II.3.AU/B/2026 (sebagaimana tertulis di SOP Rev 01).
 * Aman dijalankan berulang (updateOrCreate per jenjang + urutan).
 *
 * Kolom:  gf = gratis formulir, gr = gratis registrasi ulang, pot = potongan % biaya pendidikan semester 1
 */
class RewardSeeder extends Seeder
{
    public function run(): void
    {
        $semua = array_merge($this->s1(), $this->s2(), $this->s3());

        foreach ($semua as $r) {
            Reward::updateOrCreate(
                ['jenjang' => $r['jenjang'], 'urutan' => $r['urutan']],
                [
                    'nomor_sk'           => $r['nomor_sk'] ?? (string) $r['urutan'],
                    'nama'               => $r['nama'],
                    'sasaran'            => $r['sasaran'],
                    'dokumen_khusus'     => $r['dok'] ?? [],
                    'gratis_formulir'    => $r['gf'] ?? false,
                    'gratis_registrasi'  => $r['gr'] ?? false,
                    'potongan_persen'    => $r['pot'] ?? null,
                    'apresiasi_tambahan' => $r['tambahan'] ?? null,
                    'manual_approval'    => $r['manual'] ?? false,
                    'bintang'            => $r['bintang'] ?? false,
                    'catatan'            => $r['catatan'] ?? null,
                    'is_active'          => true,
                ]
            );
        }
    }

    private function s1(): array
    {
        $j = 'S1';
        return [
            ['jenjang' => $j, 'urutan' => 1, 'nama' => 'Kader Muhammadiyah', 'sasaran' => 'Lulusan SMA/SMK/MA Muhammadiyah atau kader aktif Persyarikatan',
             'dok' => ['Surat Rekomendasi Pimpinan Ranting/Cabang Muhammadiyah atau Kepala Sekolah AUM'], 'gf' => true, 'gr' => true, 'pot' => 50],
            ['jenjang' => $j, 'urutan' => 2, 'nama' => "Hafiz Al-Qur'an", 'sasaran' => "Pelajar dengan kemampuan menghafal Al-Qur'an",
             'dok' => ['Surat Keterangan Hafidz dari lembaga terpercaya atau Sertifikat Tahfidz'], 'gf' => true, 'gr' => true, 'pot' => 50],
            ['jenjang' => $j, 'urutan' => 3, 'nama' => 'Prestasi Akademik & Rapor (Undangan)', 'sasaran' => 'Siswa dengan nilai rapor konsisten tinggi',
             'dok' => ['Rapor atau Surat Keterangan Peringkat Kelas'], 'gf' => true, 'pot' => 50],
            ['jenjang' => $j, 'urutan' => 4, 'nama' => 'Konten Kreator', 'sasaran' => 'Siswa dengan jalur konten kreator',
             'dok' => ['Bukti unggahan profil, minimal 500 pengikut'], 'gf' => true, 'pot' => 25],
            ['jenjang' => $j, 'urutan' => 5, 'nama' => 'Prestasi Non-Akademik & Kepemimpinan', 'sasaran' => 'Siswa aktif di OSIS, Pramuka, seni, olahraga, e-sport, dan sejenisnya',
             'dok' => ['Sertifikat prestasi minimal tingkat sekolah atau SK Kepengurusan Organisasi Sekolah'], 'gf' => true, 'pot' => 25],
            ['jenjang' => $j, 'urutan' => 6, 'nama' => 'Keluarga Alumni', 'sasaran' => 'Putra atau putri alumni UM Parepare',
             'dok' => ['Scan ijazah alumni orang tua'], 'gf' => true, 'gr' => true, 'pot' => 50],
            ['jenjang' => $j, 'urutan' => 7, 'nama' => 'Saudara Kandung', 'sasaran' => 'Saudara kandung yang masih aktif kuliah di UM Parepare',
             'dok' => ['Scan KK, kartu mahasiswa, dan KHS kakak atau adik'], 'gf' => true, 'gr' => true, 'pot' => 50],
            ['jenjang' => $j, 'urutan' => 8, 'nama' => 'Reguler', 'sasaran' => 'Seluruh lulusan SMA/SMK/MA sederajat',
             'dok' => [], 'gf' => true, 'pot' => 20,
             'catatan' => 'SK mensyaratkan Tes Potensi Akademik CBT. Dikosongkan karena tes diganti Pemetaan Potensi (SOP Catatan 4); menunggu ralat SK.'],
            ['jenjang' => $j, 'urutan' => 9, 'nama' => 'Afirmasi Disabilitas', 'sasaran' => 'Penyandang disabilitas',
             'dok' => ['Surat Keterangan Disabilitas dari dokter atau ahli'], 'gf' => true, 'pot' => 50,
             'tambahan' => 'Fasilitas khusus melalui rapat pimpinan', 'manual' => true],
            ['jenjang' => $j, 'urutan' => 10, 'nama' => 'Afirmasi 3T', 'sasaran' => 'Siswa dari daerah 3T',
             'dok' => ['Kartu PKH atau KKS', 'Surat Keterangan Domisili Desa/Kelurahan'], 'gf' => true, 'pot' => 50],
            ['jenjang' => $j, 'urutan' => 11, 'nama' => 'Jarak Tempuh', 'sasaran' => 'Berdomisili jauh dari Parepare, radius lebih dari 75 km',
             'dok' => ['Scan KK yang masih berlaku dengan alamat domisili terkini'], 'gf' => true, 'pot' => 25],
            ['jenjang' => $j, 'urutan' => 12, 'nama' => 'Anak Petani, Nelayan, Peternak, dan Buruh', 'sasaran' => 'Putra atau putri pekerja sektor primer',
             'dok' => ['Surat Keterangan atau Rekomendasi dari Kelompok Tani atau Kepala Desa'], 'gf' => true, 'gr' => true, 'pot' => 50],
            ['jenjang' => $j, 'urutan' => 13, 'nama' => 'Rekognisi Pembelajaran Lampau (RPL)', 'sasaran' => 'Pekerja atau profesional yang mendaftar secara mandiri untuk konversi pengalaman ke SKS',
             'dok' => ['CV', 'Portofolio', 'Sertifikat kompetensi', 'Surat kerja minimal 2 tahun'],
             'catatan' => 'SOP Catatan 11: RPL sebaiknya hanya dilayani lewat tombol RPL. Nonaktifkan baris ini bila disetujui.'],
            ['jenjang' => $j, 'urutan' => 14, 'nama' => 'Kemitraan Institusi (B2B)', 'sasaran' => 'Mahasiswa RPL yang diutus instansi mitra: Pemda, BUMN, ormas, kementerian',
             'dok' => ['Surat Rekomendasi atau Penugasan Instansi', 'Sertifikat kompetensi', 'Surat kerja minimal 2 tahun'], 'gf' => true, 'pot' => 20],
            ['jenjang' => $j, 'urutan' => 15, 'nama' => 'Rekomendasi Kepala Sekolah, Wali Kelas, atau Guru BK', 'sasaran' => 'Siswa SMA/SMK/MA sederajat yang direkomendasikan melanjutkan studi di UM Parepare',
             'dok' => ['Surat rekomendasi kepala sekolah, wali kelas, atau guru BK'], 'gf' => true, 'pot' => 30, 'bintang' => true],
            ['jenjang' => $j, 'urutan' => 16, 'nama' => 'UMKM dan Wirausaha', 'sasaran' => 'Pelaku usaha mikro atau kecil',
             'dok' => ['NIB atau bukti usaha berjalan, atau surat rekomendasi pemilik usaha'], 'gf' => true, 'gr' => true, 'pot' => 30],
            ['jenjang' => $j, 'urutan' => 17, 'nama' => 'Internasional (WNA)', 'sasaran' => 'Warga negara asing',
             'dok' => ['Paspor', 'Ijazah setara SMA yang dilegalisir kedutaan', 'Sertifikat bahasa BIPA atau Inggris'],
             'tambahan' => 'Beasiswa parsial melalui MoU', 'manual' => true],
            ['jenjang' => $j, 'urutan' => 18, 'nama' => 'Gerakan Satu Masjid Satu Sarjana (GSMSS)', 'sasaran' => 'Pengurus DKM, imam masjid, atau jamaah masjid',
             'dok' => ['Surat Rekomendasi DKM atau Imam Masjid'], 'gf' => true, 'gr' => true, 'pot' => 50],
            ['jenjang' => $j, 'urutan' => 19, 'nama' => 'Toleransi Beragama (Lintas Iman)', 'sasaran' => 'Pengurus atau pengambil keputusan rumah ibadah non-Muslim',
             'dok' => ['Surat Keterangan atau Rekomendasi Resmi dari pemuka agama, FKUB, atau Dinas Kebudayaan'], 'gf' => true, 'gr' => true, 'pot' => 50],
        ];
    }

    private function s2(): array
    {
        $j = 'S2';
        $ktam = 'KTAM atau e-KTAM, atau Surat Rekomendasi Pimpinan Ranting/Cabang/Daerah, Majelis Dikdasmen, PWM, Kepala Sekolah AUM, atau SK Kepengurusan termasuk Aisyiyah';
        return [
            ['jenjang' => $j, 'urutan' => 1, 'nama' => 'Alumni Internal S1 UM Parepare', 'sasaran' => 'Lulusan S1 UM Parepare',
             'dok' => ['Surat Rekomendasi Kaprodi atau Dosen'], 'gf' => true, 'gr' => true, 'pot' => 20],
            ['jenjang' => $j, 'urutan' => 2, 'nama' => 'Kader Muhammadiyah', 'sasaran' => 'Alumni non-UMPAR atau kader aktif Persyarikatan lulusan S1',
             'dok' => [$ktam], 'gf' => true, 'gr' => true, 'pot' => 30],
            ['jenjang' => $j, 'urutan' => 3, 'nama' => 'Reguler / Umum', 'sasaran' => 'Seluruh lulusan S1', 'dok' => []],
            ['jenjang' => $j, 'urutan' => 4, 'nama' => 'Kemitraan Instansi (B2B)', 'sasaran' => 'ASN, guru, dosen, karyawan BUMN atau AUM yang diutus instansi',
             'dok' => ['Surat Tugas Instansi atau Rekomendasi Pimpinan'],
             'tambahan' => 'Potongan awal sesuai kesepakatan B2B; fasilitas kelas pembelajaran online', 'manual' => true, 'bintang' => true],
            ['jenjang' => $j, 'urutan' => 5, 'nama' => 'Rekomendasi Kepala Sekolah (Guru Lanjut Studi S2)', 'sasaran' => 'Guru aktif yang direkomendasikan kepala sekolah',
             'dok' => ['Surat Rekomendasi Kepala Sekolah', 'Surat Tugas Mengajar'], 'gf' => true, 'pot' => 30, 'bintang' => true,
             'tambahan' => 'Fasilitas kelas pembelajaran online'],
            ['jenjang' => $j, 'urutan' => 6, 'nama' => 'RPL Tipe A', 'sasaran' => 'Manajer, direktur, karyawan, wirausahawan senior',
             'dok' => ['CV komprehensif', 'Portofolio', 'Surat kerja 5 sampai 10 tahun'],
             'catatan' => 'SOP Catatan 11: RPL sebaiknya hanya dilayani lewat tombol RPL. Nonaktifkan baris ini bila disetujui.'],
            ['jenjang' => $j, 'urutan' => 7, 'nama' => 'Internasional (WNA) S2', 'sasaran' => 'Warga negara asing',
             'dok' => ['TOEFL, IELTS, atau BIPA', 'Dokumen pendukung lain'], 'tambahan' => 'Beasiswa parsial melalui MoU', 'manual' => true],
            ['jenjang' => $j, 'urutan' => 8, 'nama' => 'Gerakan Satu Masjid Satu Magister (GSMSM)', 'sasaran' => 'Pengurus DKM, imam masjid, atau jamaah bergelar S1',
             'dok' => ['Surat Rekomendasi DKM atau Imam Masjid'], 'gf' => true, 'pot' => 50],
            ['jenjang' => $j, 'urutan' => 9, 'nama' => 'Toleransi Beragama (S2)', 'sasaran' => 'Pemuka agama muda atau aktivis lintas iman',
             'dok' => ['Surat Keterangan atau Rekomendasi Resmi dari FKUB, lembaga agama, atau Dinas Kebudayaan'], 'gf' => true, 'pot' => 50],
        ];
    }

    /** Lampiran 3 SK memuat 9 baris karena nomor 2 terpakai dua kali (SOP Catatan 3). Dimuat apa adanya. */
    private function s3(): array
    {
        $j = 'S3';
        $ktam = 'KTAM atau e-KTAM, atau Surat Rekomendasi Pimpinan Ranting/Cabang/Daerah, Majelis Dikdasmen, PWM, Kepala Sekolah AUM, atau SK Kepengurusan termasuk Aisyiyah';
        return [
            ['jenjang' => $j, 'urutan' => 1, 'nomor_sk' => '1', 'nama' => 'Alumni Internal S2 UM Parepare', 'sasaran' => 'Lulusan S2 UM Parepare',
             'dok' => ['Rekomendasi Promotor, Dosen, atau Kaprodi'], 'gf' => true, 'gr' => true],
            ['jenjang' => $j, 'urutan' => 2, 'nomor_sk' => '2', 'nama' => 'Kader Muhammadiyah', 'sasaran' => 'Alumni non-UMPAR atau kader aktif Persyarikatan lulusan S2',
             'dok' => [$ktam], 'gf' => true, 'gr' => true, 'pot' => 25],
            ['jenjang' => $j, 'urutan' => 3, 'nomor_sk' => '2 (kedua)', 'nama' => 'Reguler / Umum', 'sasaran' => 'Seluruh lulusan S2', 'dok' => [],
             'catatan' => 'SK memberi fasilitas bebas Tes TPA/CBT; kehilangan dasar karena tes diganti Pemetaan Potensi (SOP Catatan 4).'],
            ['jenjang' => $j, 'urutan' => 4, 'nomor_sk' => '3', 'nama' => 'Kemitraan Instansi (B2B)', 'sasaran' => 'Pejabat struktural, fungsional, atau eksekutif yang diutus instansi',
             'dok' => ['Surat Tugas Instansi atau Rekomendasi Pimpinan'],
             'tambahan' => 'Potongan awal sesuai kesepakatan B2B; fasilitasi kelas luar kampus atau kelas online bila di luar area Parepare', 'manual' => true, 'bintang' => true],
            ['jenjang' => $j, 'urutan' => 5, 'nomor_sk' => '4', 'nama' => 'Rekomendasi Kepala Sekolah (Guru atau Kepala Sekolah Lanjut Studi S3)', 'sasaran' => 'Guru senior atau kepala sekolah yang direkomendasikan',
             'dok' => ['Surat Rekomendasi Kepala Sekolah atau Yayasan', 'Surat Tugas Mengajar'], 'gf' => true, 'pot' => 30, 'bintang' => true,
             'tambahan' => 'Fasilitasi kelas luar kampus atau kelas online'],
            ['jenjang' => $j, 'urutan' => 6, 'nomor_sk' => '5', 'nama' => 'RPL untuk S3', 'sasaran' => 'Praktisi senior, peneliti, inovator',
             'dok' => ['Portofolio keilmuan'], 'catatan' => 'SOP Catatan 11: RPL sebaiknya hanya dilayani lewat tombol RPL. Nonaktifkan baris ini bila disetujui.'],
            ['jenjang' => $j, 'urutan' => 7, 'nomor_sk' => '6', 'nama' => 'Internasional (WNA) S3', 'sasaran' => 'Warga negara asing',
             'dok' => ['TOEFL, IELTS, atau BIPA'], 'tambahan' => 'Beasiswa parsial melalui MoU', 'manual' => true],
            ['jenjang' => $j, 'urutan' => 8, 'nomor_sk' => '7', 'nama' => 'Gerakan Satu Masjid Satu Doktor (GSMSD)', 'sasaran' => 'Tokoh agama Islam, ketua DKM, cendekiawan Muslim bergelar S2',
             'dok' => ['Surat Rekomendasi DKM atau MUI setempat'], 'gf' => true, 'pot' => 50],
            ['jenjang' => $j, 'urutan' => 9, 'nomor_sk' => '8', 'nama' => 'Toleransi Beragama (S3)', 'sasaran' => 'Pemuka agama senior, tokoh lintas iman, akademisi non-Muslim',
             'dok' => ['Surat Keterangan atau Rekomendasi Resmi dari FKUB, lembaga agama, atau Dinas Kebudayaan'], 'gf' => true, 'pot' => 50],
        ];
    }
}
