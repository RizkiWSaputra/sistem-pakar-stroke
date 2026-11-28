# Sistem Pakar Skrining Awal Stroke

Proyek skripsi berupa aplikasi web yang mengolah keluhan pengguna dengan **Forward Chaining** dan **Certainty Factor (CF)**. Pengguna mengisi tingkat keyakinan untuk 12 gejala, melihat kesimpulan beserta aturan pendukungnya, lalu dapat membuka kembali hasil konsultasi. Administrator mengelola gejala, kesimpulan, aturan, dan bobot pakar melalui antarmuka tersendiri.

**[Lihat video demo 60 detik (MP4)](docs/demo/demo-sistem-pakar-stroke.mp4)** · [Unduh video](docs/demo/demo-sistem-pakar-stroke.mp4?raw=true)

![Dashboard pengguna dengan menu Konsultasi, Riwayat Konsultasi, dan penjelasan kedua metode](docs/demo/dashboard-pengguna.png)

## Yang ditunjukkan dalam demo

| Waktu | Bagian aplikasi |
| --- | --- |
| 00:00–00:13 | Login dan dashboard pengguna |
| 00:13–00:27 | Mengisi tingkat keyakinan gejala dan mengirim konsultasi |
| 00:27–00:44 | Membaca nilai CF dan menelusuri aturan yang terpenuhi |
| 00:44–01:00 | Melihat riwayat konsultasi dan pengelolaan aturan oleh admin |

Video menggunakan akun, jawaban, dan bobot simulasi. Pada contoh, keyakinan pengguna **0,6** untuk gejala G01 dikalikan bobot aturan **0,8**, sehingga nilai CF aturan tersebut **0,48**. Skor ini menyatakan dukungan aturan terhadap kesimpulan dalam simulasi. Penggunaan untuk skrining medis memerlukan validasi pakar dan evaluasi klinis.

## Implementasi

- **Mesin inferensi** membaca fakta gejala, mengevaluasi premis `AND` dengan nilai minimum dan `OR` dengan nilai maksimum. Untuk beberapa aturan positif yang mendukung kesimpulan yang sama, sistem memakai `CF_lama + CF_aturan × (1 − CF_lama)`. [Kode mesin inferensi](app/Services/StrokeInferenceService.php)
- **Alur konsultasi** memvalidasi jawaban, menjalankan inferensi, serta menyimpan konsultasi, detail jawaban, dan hasil dalam satu transaksi. Riwayat pengguna diambil berdasarkan akun yang sedang masuk. [Controller konsultasi](app/Http/Controllers/User/KonsultasiController.php)
- **Teknologi** menggunakan Laravel 12, PHP, MySQL, Blade, Tailwind CSS, dan Vite. Migrasi dan seeder disertakan agar penguji dapat membuat database lokal sendiri. [Struktur database](database/migrations)

## Menjalankan secara lokal

Contoh berikut menggunakan **PowerShell**, PHP yang kompatibel dengan dependensi Composer (minimal 8.2), Composer, ekstensi PHP PDO SQLite, serta Node.js 22.12 atau lebih baru. Jalankan dari folder hasil kloning. Untuk percobaan pertama, konfigurasi contoh memakai SQLite.

```powershell
composer install
if (!(Test-Path .env)) { Copy-Item .env.example .env }
if (!(Test-Path database/database.sqlite)) { New-Item database/database.sqlite -ItemType File }
```

Pada instalasi baru dengan `APP_KEY` kosong, jalankan `php artisan key:generate`. Selanjutnya siapkan tabel, data awal, dan aset tampilan.

```powershell
php artisan migrate
php artisan db:seed --class=GejalaSeeder
php artisan db:seed --class=KesimpulanSeeder
npm ci
npm run build
php artisan serve
```

Buka [pendaftaran lokal](http://127.0.0.1:8000/register), buat akun uji, lalu masuk. Instalasi awal menyediakan gejala dan kategori kesimpulan. Agar konsultasi menghasilkan skor CF, administrator perlu menambahkan dan mengaktifkan aturan beserta bobotnya. Untuk melihat contoh hasil tanpa menyiapkan aturan, gunakan video di atas. Pengujian otomatis dapat dijalankan dengan `php artisan test`.

Untuk memakai MySQL, buat database dan akun aplikasi pada mesin Anda, lalu isi konfigurasi lokal berdasarkan [.env.example](.env.example).
