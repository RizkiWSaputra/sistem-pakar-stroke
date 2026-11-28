<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kesimpulan;

class KesimpulanSeeder extends Seeder
{
    public function run(): void
    {
        $kesimpulans = [
            [
                'kode_kesimpulan' => 'K01',
                'nama_kesimpulan' => 'Indikasi gejala yang memerlukan evaluasi stroke',
                'deskripsi' => 'Kategori awal untuk hasil skrining dengan gejala yang relevan terhadap stroke. Bukan diagnosis medis.',
                'rekomendasi' => 'Apabila gejala stroke muncul mendadak, segera cari pertolongan medis darurat. Jangan menunggu hasil perhitungan sistem.',
            ],
            [
                'kode_kesimpulan' => 'K02',
                'nama_kesimpulan' => 'Gejala belum cukup untuk kesimpulan sistem',
                'deskripsi' => 'Data yang tersedia belum cukup untuk menghasilkan kesimpulan berdasarkan aturan sistem.',
                'rekomendasi' => 'Hasil ini tidak menyingkirkan kemungkinan stroke. Jika terdapat gejala mendadak yang mengarah pada stroke, segera cari pertolongan medis darurat.',
            ],
            [
                'kode_kesimpulan' => 'K03',
                'nama_kesimpulan' => 'Tidak ada gejala yang dilaporkan',
                'deskripsi' => 'Pengguna tidak melaporkan gejala dalam daftar pertanyaan yang diberikan.',
                'rekomendasi' => 'Tidak adanya gejala yang dilaporkan bukan jaminan bebas dari stroke. Jika timbul gejala mendadak, segera cari pertolongan medis.',
            ],
        ];

        foreach ($kesimpulans as $kesimpulan) {
            Kesimpulan::updateOrCreate(
                [
                    'kode_kesimpulan' =>
                        $kesimpulan['kode_kesimpulan'],
                ],
                [
                    'nama_kesimpulan' =>
                        $kesimpulan['nama_kesimpulan'],
                    'deskripsi' =>
                        $kesimpulan['deskripsi'],
                    'rekomendasi' =>
                        $kesimpulan['rekomendasi'],
                    'is_active' => true,
                ]
            );
        }
    }
}
