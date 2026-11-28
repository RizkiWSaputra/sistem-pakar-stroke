<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gejala;

class GejalaSeeder extends Seeder
{
    public function run(): void
    {
        $gejalas = [
            [
                'kode_gejala' => 'G01',
                'nama_gejala' => 'Wajah menurun satu sisi mendadak',
                'deskripsi' => 'Wajah tampak tidak simetris atau salah satu sisi wajah melemah secara tiba-tiba.',
            ],
            [
                'kode_gejala' => 'G02',
                'nama_gejala' => 'Kelemahan satu sisi tubuh mendadak',
                'deskripsi' => 'Lengan atau kaki pada satu sisi tubuh mengalami kelemahan secara tiba-tiba.',
            ],
            [
                'kode_gejala' => 'G03',
                'nama_gejala' => 'Gangguan bicara mendadak',
                'deskripsi' => 'Bicara menjadi pelo, tidak jelas, atau sulit mengucapkan kata secara tiba-tiba.',
            ],
            [
                'kode_gejala' => 'G04',
                'nama_gejala' => 'Sulit memahami pembicaraan mendadak',
                'deskripsi' => 'Mengalami kesulitan memahami perkataan orang lain secara tiba-tiba.',
            ],
            [
                'kode_gejala' => 'G05',
                'nama_gejala' => 'Gangguan penglihatan mendadak',
                'deskripsi' => 'Penglihatan tiba-tiba kabur, ganda, atau berkurang pada satu atau kedua mata.',
            ],
            [
                'kode_gejala' => 'G06',
                'nama_gejala' => 'Kehilangan keseimbangan mendadak',
                'deskripsi' => 'Tiba-tiba kehilangan keseimbangan atau mengalami gangguan koordinasi.',
            ],
            [
                'kode_gejala' => 'G07',
                'nama_gejala' => 'Pusing berat disertai gangguan berjalan',
                'deskripsi' => 'Pusing berat yang muncul tiba-tiba disertai kesulitan berjalan.',
            ],
            [
                'kode_gejala' => 'G08',
                'nama_gejala' => 'Sakit kepala sangat hebat mendadak',
                'deskripsi' => 'Sakit kepala yang sangat hebat dan muncul secara tiba-tiba.',
            ],
            [
                'kode_gejala' => 'G09',
                'nama_gejala' => 'Mati rasa satu sisi tubuh mendadak',
                'deskripsi' => 'Hilangnya sensasi atau mati rasa pada satu sisi tubuh secara tiba-tiba.',
            ],
            [
                'kode_gejala' => 'G10',
                'nama_gejala' => 'Kesulitan berjalan mendadak',
                'deskripsi' => 'Tiba-tiba mengalami kesulitan berjalan atau menjaga posisi tubuh.',
            ],
            [
                'kode_gejala' => 'G11',
                'nama_gejala' => 'Kebingungan mendadak',
                'deskripsi' => 'Mengalami kebingungan yang muncul secara tiba-tiba.',
            ],
            [
                'kode_gejala' => 'G12',
                'nama_gejala' => 'Gangguan koordinasi gerakan mendadak',
                'deskripsi' => 'Kesulitan mengendalikan atau mengoordinasikan gerakan tubuh secara tiba-tiba.',
            ],
        ];

        foreach ($gejalas as $gejala) {
            Gejala::updateOrCreate(
                ['kode_gejala' => $gejala['kode_gejala']],
                [
                    'nama_gejala' => $gejala['nama_gejala'],
                    'deskripsi' => $gejala['deskripsi'],
                    'is_active' => true,
                ]
            );
        }
    }
}
