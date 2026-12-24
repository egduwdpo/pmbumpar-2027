# PMB UMPAR 2027/2028

Aplikasi pendaftaran mahasiswa baru jalur Reguler (Laravel 12). Mengikuti SOP Rev 01 dan Simulasi Pendaftaran Online.

## Pasang (database baru)
```
composer install
cp .env.example .env          # isi DB_*, FONNTE_TOKEN, MIDTRANS_*, PMB_SIAKAD_TOKEN
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
php artisan pmb:admin admin@umpar.ac.id "Administrator" --role=super-admin
php artisan serve
```
Guidebook: letakkan PDF di `storage/app/public/guidebook/Guidebook-PMB-UMPAR-2027.pdf`
(atau set `PMB_GUIDEBOOK_FORCE_READY=true` untuk uji coba).

## Peta file (di mana mengubah apa)
| Yang ingin diubah | File |
|---|---|
| Urutan & aturan menu 1-4 | `app/Models/User.php` (menuTerbuka) + `app/Http/Middleware/PmbMenuGate.php` |
| Daftar reward, dokumen, nama | `database/seeders/RewardSeeder.php` (lalu `php artisan db:seed --class=RewardSeeder`) |
| Potongan %, gratis formulir/registrasi, aktif | Admin > Pengaturan > Matriks reward |
| Tarif registrasi & formulir per jenjang | Admin > Pengaturan > Tarif jenjang |
| Tambah/ubah program studi, kode prodi, biaya pendidikan & biaya registrasi per prodi | Admin > Kelola Program Studi |
| Tutup / buka pendaftaran (super-admin) | Admin > Pengaturan > Status pendaftaran |
| Pop-up "Pendaftaran Telah Ditutup" | `resources/views/partials/pendaftaran-ditutup.blade.php` |
| Dropdown alamat (provinsi sampai desa) | `resources/views/pmb/partials/alamat.blade.php` + route `/wilayah` di `routes/web.php` |
| Hitungan tagihan | `app/Services/TagihanService.php` |
| Format NIM | `app/Services/NimService.php` |
| 50 pernyataan pemetaan | `database/seeders/PemetaanPernyataanSeeder.php` |
| Skor & rekomendasi pemetaan | `app/Services/PemetaanService.php` |
| Pengaturan umum (tahun, batas waktu, URL) | `config/pmb.php` dan `.env` |
| Tampilan pendaftar | `resources/views/pmb/*`, `resources/views/layouts/pmb.blade.php` |
| Tampilan admin | `resources/views/admin/*` |
| Akun staf baru | `php artisan pmb:admin email "Nama" --role=admin` |
| Halaman utama | `resources/views/welcome.blade.php` + Admin > Halaman Utama |

## Memperbarui project yang sudah berjalan
```
php artisan migrate        # menjalankan migrasi ke-3 (saklar pendaftaran, jenis kelamin, biaya registrasi per prodi)
php artisan optimize:clear
```

## Desain halaman utama baru (disimpan, belum dipakai)
`desain/welcome-minimalis.blade.php` (+ `public/img/hero-umpar.jpg`) adalah redesain minimalis biru-putih-hijau.
Untuk memakainya: salin ke `resources/views/welcome.blade.php`.

## Jembatan ke SIAKAD
`GET /api/siakad/mahasiswa/{nim}` dengan header `Authorization: Bearer <PMB_SIAKAD_TOKEN>`
mengembalikan reward, persen potongan, dan total tagihan semester 1.
