<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Aturan;
use App\Models\AturanDetail;
use App\Models\Gejala;
use App\Models\Kesimpulan;

class AturanSeeder extends Seeder
{
    public function run(): void
    {
        /*
         * Basis aturan medis belum diaktifkan.
         *
         * Aturan IF-THEN dan bobot CF pakar
         * harus diperoleh dan divalidasi
         * bersama pakar medis.
         *
         * Setelah validasi, data aturan
         * akan dimasukkan melalui Seeder
         * atau dashboard admin.
         */

        $this->command?->info(
            'Struktur AturanSeeder siap. '
            . 'Belum ada aturan medis yang diaktifkan.'
        );
    }
}
