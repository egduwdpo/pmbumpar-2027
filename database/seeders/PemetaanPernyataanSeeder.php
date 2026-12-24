<?php

namespace Database\Seeders;

use App\Models\PemetaanPernyataan;
use Illuminate\Database\Seeder;

/**
 * 50 pernyataan, enam aspek, skala empat tingkat (SOP langkah 34-36).
 * Urutan diselang-seling antaraspek. Isi pernyataan dapat disunting tim Kemahasiswaan.
 */
class PemetaanPernyataanSeeder extends Seeder
{
    public function run(): void
    {
        $bank = [
            'penalaran' => [
                'Saya terbiasa menimbang beberapa kemungkinan sebelum mengambil kesimpulan.',
                'Saya mudah melihat pola atau hubungan sebab-akibat dari sebuah masalah.',
                'Saya senang memecahkan persoalan yang rumit, meskipun perlu waktu lama untuk menemukan jawabannya.',
                'Saya suka menelusuri alasan di balik suatu kejadian sampai tuntas.',
                'Saya lebih percaya pada data dan bukti daripada kesan pertama.',
                'Saya nyaman menguraikan masalah besar menjadi bagian-bagian yang lebih kecil.',
                'Saya senang mengerjakan teka-teki logika atau soal hitungan yang menantang.',
                'Saya biasa memeriksa kembali jawaban saya untuk memastikan tidak ada yang terlewat.',
            ],
            'ketekunan' => [
                'Saya menyelesaikan tugas sampai selesai meskipun terasa membosankan.',
                'Saya punya jadwal belajar yang saya jalankan secara teratur.',
                'Saya tetap belajar dengan sungguh-sungguh meskipun tidak sedang ada ujian.',
                'Saya mencatat dan merangkum materi agar lebih mudah dipahami kembali.',
                'Saya tidak mudah menyerah ketika nilai atau hasil saya belum memuaskan.',
                'Saya meminta bantuan guru atau teman ketika ada materi yang belum saya pahami.',
                'Saya mengumpulkan tugas tepat waktu.',
                'Saya mampu menahan diri dari gangguan seperti gawai saat sedang belajar.',
                'Saya senang menambah wawasan di luar apa yang diajarkan di kelas.',
            ],
            'kepemimpinan' => [
                'Saya nyaman memimpin kelompok ketika tidak ada yang mengambil peran itu.',
                'Saya aktif atau pernah aktif dalam kegiatan organisasi di sekolah atau lingkungan.',
                'Saya mampu membagi tugas dengan adil dalam kerja kelompok.',
                'Saya bersedia mendengarkan pendapat yang berbeda sebelum memutuskan.',
                'Saya berani menyampaikan pendapat di depan banyak orang.',
                'Saya merasa bertanggung jawab atas hasil kelompok, bukan hanya bagian saya sendiri.',
                'Saya mudah menjalin kerja sama dengan orang yang baru saya kenal.',
                'Saya senang mengajak teman-teman bergerak untuk kegiatan yang bermanfaat.',
                'Saya mampu menengahi ketika ada perselisihan di antara teman.',
            ],
            'teknologi' => [
                'Saya senang mencoba aplikasi atau perangkat baru dan mempelajari cara kerjanya.',
                'Saya tertarik memahami bagaimana sebuah sistem atau mesin bisa bekerja.',
                'Saya terbiasa mencari sendiri solusi dari internet atau panduan ketika menemui kendala teknis.',
                'Saya tertarik pada bidang studi yang saya pilih dan sudah mencari tahu tentang prospeknya.',
                'Saya senang mengikuti perkembangan teknologi terbaru.',
                'Saya pernah atau ingin membuat sesuatu, seperti program, desain, atau alat sederhana.',
                'Saya nyaman bekerja lama di depan komputer untuk menyelesaikan sebuah pekerjaan.',
                'Saya penasaran dengan peluang kerja di bidang yang saya pilih.',
            ],
            'wirausaha' => [
                'Saya sering memikirkan cara menghasilkan uang dari kemampuan yang saya miliki.',
                'Saya berani mengambil risiko yang sudah saya perhitungkan.',
                'Saya pernah atau ingin mencoba berjualan atau menjalankan usaha kecil.',
                'Saya melihat masalah di sekitar saya sebagai peluang untuk membuat sesuatu yang berguna.',
                'Saya tidak mudah putus asa ketika sebuah usaha atau percobaan gagal.',
                'Saya pandai menawarkan atau meyakinkan orang lain terhadap suatu ide.',
                'Saya terbiasa mengatur uang saku atau keuangan pribadi dengan baik.',
                'Saya lebih suka menciptakan peluang sendiri daripada menunggu diberi peluang.',
            ],
            'seni_olahraga' => [
                'Saya senang mengekspresikan diri lewat musik, gambar, tulisan, atau seni lainnya.',
                'Saya rutin berolahraga atau menekuni satu cabang olahraga.',
                'Saya senang tampil atau berpartisipasi dalam lomba dan pertunjukan.',
                'Saya merasa lebih segar dan semangat setelah beraktivitas fisik.',
                'Saya punya hobi kreatif yang saya tekuni secara teratur.',
                'Saya senang bergabung dengan kegiatan seni atau olahraga bersama teman-teman.',
                'Saya pernah atau ingin mengikuti kejuaraan di bidang seni atau olahraga.',
                'Saya menyempatkan waktu untuk hobi di sela kesibukan belajar.',
            ],
        ];

        // Urutan siklus dipilih agar pernyataan nomor 18 adalah aspek Penalaran (sesuai simulasi).
        $siklus = ['ketekunan', 'kepemimpinan', 'teknologi', 'wirausaha', 'seni_olahraga', 'penalaran'];
        $pointer = array_fill_keys(array_keys($bank), 0);

        for ($i = 0; $i < 50; $i++) {
            $aspek = $siklus[$i % 6];
            $teks  = $bank[$aspek][$pointer[$aspek]++];

            PemetaanPernyataan::updateOrCreate(
                ['nomor' => $i + 1],
                ['aspek' => $aspek, 'teks' => $teks, 'is_active' => true]
            );
        }
    }
}
