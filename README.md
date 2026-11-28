# Sistem Pakar Skrining Awal Stroke

Aplikasi web skripsi ini memperlihatkan bagaimana sistem pakar menelusuri jawaban pengguna tentang 12 gejala menggunakan *Forward Chaining*, lalu menghitung tingkat dukungan aturan dengan *Certainty Factor* (CF). Pengguna dapat melihat alasan di balik hasil dan membuka kembali riwayat konsultasinya. Admin dapat memeriksa konsultasi serta mengelola gejala, kesimpulan, aturan, dan bobotnya.

**[Unduh demo Windows untuk dosen (ZIP)](https://raw.githubusercontent.com/RizkiWSaputra/sistem-pakar-stroke/main/docs/demo/Paket-Demo-Stroke-v1.0.zip)** · **[Lihat video demo dengan teks penjelas (MP4)](docs/demo/demo-sistem-pakar-stroke.mp4)** · [Unduh video](https://raw.githubusercontent.com/RizkiWSaputra/sistem-pakar-stroke/main/docs/demo/demo-sistem-pakar-stroke.mp4)

![Dashboard pengguna dengan akses ke konsultasi dan riwayat](docs/demo/dashboard-pengguna.png)

## Mencoba demo di laptop dosen

Siapkan Windows dengan **PHP CLI 8.2 atau lebih baru** dan ekstensi Laravel yang biasa tersedia di Laragon, termasuk **PDO SQLite**, **mbstring**, dan **OpenSSL**. ZIP berisi aplikasi, dependensi PHP, dan aset tampilan siap pakai. Dosen dapat mengujinya secara lokal tanpa memasang Composer atau Node.js dan tanpa menjalankan MySQL.

1. Klik **Unduh demo Windows untuk dosen** di atas. Ekstrak seluruh ZIP ke folder baru yang bisa ditulis, misalnya `C:\UjiStroke`.
2. Buka folder hasil ekstraksi dan klik dua kali **`Mulai Uji.cmd`**. Pada peluncuran pertama, aplikasi menyiapkan database SQLite, 12 gejala, satu aturan simulasi, dan dua akun. Biarkan jendela tersebut terbuka.
3. Setelah server siap, buka **[halaman masuk demo](http://127.0.0.1:8017/login)** di browser **pada laptop yang menjalankan demo**. Salin email dan kata sandi dari jendela aplikasi.
4. Mulai dengan **Pengguna Uji** untuk membuat konsultasi. Setelah selesai, pilih **Keluar** dan masuk sebagai **Admin Uji** untuk memeriksa konsultasi yang sama.

| Peran | Email demo | Yang dapat dicoba |
| --- | --- | --- |
| Pengguna Uji | `pengguna@uji.example.test` | Mengisi konsultasi, membaca skor dan aturan pendukung, lalu membuka riwayat milik akun tersebut. |
| Admin Uji | `admin@uji.example.test` | Melihat data konsultasi, gejala, kesimpulan, serta aturan dan bobot yang digunakan dalam perhitungan. |

**Kata sandi dibuat acak pada setiap ekstraksi baru.** Menjalankan ulang demo dari folder yang sama menampilkan kembali kredensial awal dan mempertahankan data pengujian. Paket membuat database di `database/demo-dosen.sqlite` dan menyimpan kredensial awal di `storage/app/private/akun-demo.json` pada laptop penguji. Gunakan jawaban fiktif selama pengujian. Untuk membagikan demo kepada penguji lain, bagikan tautan ZIP di atas.

## Skenario uji dari awal hingga hasil

| Langkah | Tindakan penguji | Hasil yang dapat diperiksa |
| --- | --- | --- |
| 1. Isi jawaban | Sebagai pengguna, buka **Konsultasi**. Pada G01 pilih **Cukup Yakin** (0,6). Biarkan 11 gejala lain pada **Tidak** (0). | Hanya G01 yang memiliki nilai lebih dari nol. |
| 2. Jalankan perhitungan | Pilih **Proses Konsultasi**. | Halaman hasil menampilkan **Hasil simulasi untuk pengujian** dan nilai CF **48,00%**. Aturan yang mendukung hasil ini adalah **R99**. |
| 3. Buka riwayat | Buka **Riwayat Konsultasi**, lalu pilih **Lihat Detail** pada konsultasi tadi. | Pengguna dapat menelusuri kembali jawaban dan hasil yang tersimpan. |
| 4. Periksa aturan | Keluar, masuk sebagai admin, lalu buka menu aturan. Cari **R99**. | Aturan aktif menghubungkan **G01** dengan kesimpulan simulasi **K99**, menggunakan bobot contoh **0,8**. |
| 5. Cocokkan data | Sebagai admin, buka **Data Konsultasi** dan pilih **Lihat Detail** pada entri **Pengguna Uji**. | Jawaban dan hasil konsultasi dapat dibandingkan dengan apa yang dilihat pengguna pada langkah 2. |

Dalam contoh tersebut, aturan memiliki satu premis sehingga **CF = 0,6 × 0,8 = 0,48**. Skor 48% menyatakan dukungan aturan dalam simulasi. Penilaian risiko stroke secara klinis memerlukan validasi pakar dan evaluasi tersendiri.

## Panduan video

Rekaman menggunakan kedua akun pada paket demo dan dilengkapi teks penjelas berbahasa Indonesia. [Buka video MP4](docs/demo/demo-sistem-pakar-stroke.mp4)

| Waktu | Adegan |
| --- | --- |
| 00:00–00:13 | Masuk sebagai pengguna dan menemukan menu Konsultasi. |
| 00:13–00:28 | Memilih jawaban G01 dan memproses konsultasi. |
| 00:28–00:44 | Membaca skor 48% dan membuka riwayat. |
| 00:44–00:56 | Masuk sebagai admin dan melihat dashboard admin. |
| 00:56–01:12 | Memeriksa aturan R99, bobot contoh, dan konsultasi yang baru dibuat. |

## Mengakhiri atau mengulang pengujian

- **Berhenti** dengan menekan `Ctrl+C` di jendela server. Untuk melanjutkan dengan data yang sama, jalankan kembali `Mulai Uji.cmd` di folder itu.
- **Mulai dari awal** dengan mengekstrak ZIP ke folder baru. Salinan baru memiliki database dan kata sandi sendiri.
- **Jika PHP belum ditemukan**, buka Terminal Laragon dengan versi PHP yang sesuai, pindah ke folder hasil ekstraksi, lalu jalankan `.\Mulai Uji.cmd`. Perintah `php -v` menampilkan versi PHP aktif dan `php -m` menampilkan ekstensi yang aktif.
- **Jika halaman masuk belum terbuka**, periksa jendela server. Jika port 8017 sedang dipakai salinan demo lain, tutup salinan itu dahulu. Alamat `127.0.0.1` selalu mengarah ke laptop yang sedang digunakan.

## Implementasi dan instalasi dari kode sumber

Aplikasi menggunakan Laravel 12, PHP, Blade, Tailwind CSS, dan Vite. Proyek mendukung MySQL. Paket demo menggunakan SQLite agar database uji dapat dibuat langsung di laptop penguji.

- **Mesin inferensi** mengevaluasi premis `AND` dengan nilai minimum dan `OR` dengan nilai maksimum. Jika beberapa aturan positif mendukung kesimpulan yang sama, sistem menghitung `CF_lama + CF_aturan × (1 − CF_lama)`. [Lihat mesin inferensi](app/Services/StrokeInferenceService.php)
- **Penyimpanan hasil** mencakup konsultasi, jawaban, dan hasil dalam satu transaksi. Riwayat serta detail pengguna dibatasi berdasarkan akun yang sedang masuk. [Lihat pengolahan konsultasi](app/Http/Controllers/User/KonsultasiController.php)
- **Data simulasi** disiapkan oleh peluncur khusus paket ZIP. [Lihat persiapan akun dan aturan demo](docs/demo/paket/siapkan-demo.php)

Untuk mengembangkan proyek, gunakan PowerShell, PHP 8.2+, Composer, PDO SQLite, dan Node.js 22.12+. Jalankan perintah berikut dari folder hasil kloning yang baru.

```powershell
composer install
if (!(Test-Path .env)) { Copy-Item .env.example .env }
if (!(Test-Path database/database.sqlite)) { New-Item database/database.sqlite -ItemType File }
```

Pada instalasi baru dengan `APP_KEY` kosong, jalankan `php artisan key:generate`. Selanjutnya siapkan database awal dan aset tampilan.

```powershell
php artisan migrate
php artisan db:seed --class=GejalaSeeder
php artisan db:seed --class=KesimpulanSeeder
npm ci
npm run build
php artisan serve
```

Buka [pendaftaran lokal pengembangan](http://127.0.0.1:8000/register) untuk membuat akun pengguna. Instalasi pengembangan menyediakan gejala dan kategori kesimpulan. Untuk menguji dua akun beserta aturan R99 yang sudah disiapkan, gunakan paket demo di bagian atas. Pengujian otomatis proyek dapat dijalankan dengan `php artisan test`. Untuk menggunakan MySQL, buat database dan akun aplikasi lokal, lalu sesuaikan konfigurasi. [Lihat contoh konfigurasi](.env.example)
