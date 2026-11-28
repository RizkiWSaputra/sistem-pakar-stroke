<?php

namespace App\Services;

use App\Models\Aturan;
use InvalidArgumentException;

class StrokeInferenceService
{
   
    public function proses(array $jawaban): array
    {
        // 1. Validasi nilai keyakinan pengguna
        foreach ($jawaban as $gejalaId => $cf) {
            if (
                !is_numeric($gejalaId) ||
                !is_numeric($cf) ||
                (float) $cf < 0 ||
                (float) $cf > 1
            ) {
                throw new InvalidArgumentException(
                    'Data keyakinan gejala tidak valid.'
                );
            }
        }

        // 2. Mengambil basis aturan aktif
        $aturanAktif = Aturan::with([
            'kesimpulan',
            'aturanDetails.gejala'
        ])
            ->where('is_active', true)
            ->orderBy('kode_aturan')
            ->get();

        $hasil = [];

        // 3. Proses inferensi Forward Chaining
        foreach ($aturanAktif as $aturan) {

            if (!$aturan->kesimpulan) {
                continue;
            }

            $nilaiPremis = [];
            $gejalaCocok = [];

            foreach ($aturan->aturanDetails as $detail) {

                // Abaikan aturan yang mengandung
                // gejala tidak aktif atau terhapus
                if (!$detail->gejala?->is_active) {
                    continue 2;
                }

                $id = $detail->gejala_id;

                $cfPengguna = (float) (
                    $jawaban[$id] ?? 0
                );

                $cfPakar = (float) $detail->cf_pakar;

                // Validasi bobot pakar
                if ($cfPakar < 0 || $cfPakar > 1) {
                    continue 2;
                }

                // Perhitungan CF setiap premis
                $cfGejala = $cfPengguna * $cfPakar;

                $nilaiPremis[] = $cfGejala;

                if ($cfPengguna > 0) {
                    $gejalaCocok[] = $id;
                }
            }

            if (count($nilaiPremis) === 0) {
                continue;
            }

            // 4. Evaluasi operator aturan
            if ($aturan->operator === 'AND') {

                // Seluruh premis harus terpenuhi
                if (min($nilaiPremis) <= 0) {
                    continue;
                }

                $cfAturan = min($nilaiPremis);

            } elseif ($aturan->operator === 'OR') {

                // Minimal satu premis terpenuhi
                $cfAturan = max($nilaiPremis);

            } else {
                continue;
            }

            if ($cfAturan <= 0) {
                continue;
            }

            // 5. Mengelompokkan hasil
            // berdasarkan kesimpulan
            $idKesimpulan = $aturan->kesimpulan_id;

            if (!isset($hasil[$idKesimpulan])) {

                $hasil[$idKesimpulan] = [
                    'kesimpulan_id' => $idKesimpulan,

                    'kode_kesimpulan' =>
                        $aturan->kesimpulan
                            ->kode_kesimpulan,

                    'nama_kesimpulan' =>
                        $aturan->kesimpulan
                            ->nama_kesimpulan,

                    'deskripsi' =>
                        $aturan->kesimpulan
                            ->deskripsi,

                    'rekomendasi' =>
                        $aturan->kesimpulan
                            ->rekomendasi,

                    'cf' => 0,

                    'aturan' => [],
                ];
            }

            // 6. Kombinasi CF positif
            // untuk kesimpulan yang sama
            $cfLama = $hasil[$idKesimpulan]['cf'];

            $hasil[$idKesimpulan]['cf'] =
                $cfLama + $cfAturan * (1 - $cfLama);

            // Menyimpan aturan yang terpenuhi
            $hasil[$idKesimpulan]['aturan'][] = [
                'kode_aturan' =>
                    $aturan->kode_aturan,

                'cf_aturan' =>
                    round($cfAturan, 4),

                'gejala_cocok' =>
                    $gejalaCocok,
            ];
        }

        // 7. Mengubah hasil menjadi array biasa
        $hasil = array_values($hasil);

        // 8. Mengurutkan berdasarkan CF terbesar
        usort($hasil, function ($a, $b) {
            return $b['cf'] <=> $a['cf'];
        });

        // 9. Menghitung persentase dan rekomendasi
        foreach ($hasil as &$item) {

            $item['cf'] = round(
                $item['cf'],
                4
            );

            $item['persentase_cf'] = round(
                $item['cf'] * 100,
                2
            );

            // Menambahkan penjelasan hasil CF
            $item['penjelasan_cf'] =
                $this->buatPenjelasanCF(
                    $item['persentase_cf']
                );

            // Membuat rekomendasi hasil inferensi
            $item['rekomendasi'] =
                $this->buatRekomendasi(
                    $item['kode_kesimpulan'],
                    $item['nama_kesimpulan'],
                    $item['persentase_cf'],
                    $item['rekomendasi']
                );
        }

        unset($item);

        return $hasil;
    }
    
    private function buatPenjelasanCF(
        float $persentaseCF
    ): string {

        $nilai = number_format(
            $persentaseCF,
            2,
            ',',
            '.'
        );

        return "Nilai Certainty Factor sebesar "
            . "{$nilai}% menunjukkan tingkat "
            . "keyakinan hasil inferensi sistem "
            . "berdasarkan gejala yang dilaporkan, "
            . "aturan yang terpenuhi, dan bobot "
            . "keyakinan yang diberikan pakar. "
            . "Angka tersebut bukan persentase "
            . "kemungkinan terkena stroke, "
            . "bukan ukuran tingkat keparahan "
            . "penyakit, dan bukan diagnosis medis.";
    }

    private function buatRekomendasi(
        string $kodeKesimpulan,
        string $namaKesimpulan,
        float $persentaseCF,
        ?string $rekomendasiPakar = null
    ): string {

        $nilai = number_format(
            $persentaseCF,
            2,
            ',',
            '.'
        );

        $penjelasan =
            "Berdasarkan gejala yang dilaporkan, "
            . "sistem menghasilkan kesimpulan "
            . "\"{$namaKesimpulan}\" dengan nilai "
            . "Certainty Factor sebesar {$nilai}%. "
            . "Nilai tersebut menunjukkan "
            . "keyakinan hasil inferensi sistem, "
            . "bukan probabilitas terjadinya "
            . "penyakit stroke. ";

        // K01: Indikasi gejala yang
        // memerlukan evaluasi stroke
        if ($kodeKesimpulan === 'K01') {

            return $penjelasan
                . "Gejala yang dilaporkan sesuai "
                . "dengan basis aturan yang "
                . "memerlukan evaluasi stroke. "
                . "Pengguna disarankan memperoleh "
                . "pemeriksaan dari tenaga medis. "
                . "Apabila mengalami wajah menurun "
                . "sebelah, kelemahan satu sisi "
                . "tubuh, gangguan bicara, atau "
                . "gejala stroke lain secara "
                . "mendadak, segera cari "
                . "pertolongan medis darurat. "
                . "Jangan menunggu hasil "
                . "perhitungan sistem.";
        }

        // K02: Gejala belum cukup
        if ($kodeKesimpulan === 'K02') {

            return $penjelasan
                . "Informasi gejala yang tersedia "
                . "belum cukup untuk menghasilkan "
                . "kesimpulan yang memadai "
                . "berdasarkan basis aturan. "
                . "Hal ini tidak berarti pengguna "
                . "bebas dari penyakit stroke. "
                . "Jika terdapat gejala stroke "
                . "secara mendadak, segera "
                . "cari pertolongan medis darurat.";
        }

        // K03: Tidak ada gejala dilaporkan
        if ($kodeKesimpulan === 'K03') {

            return $penjelasan
                . "Tidak ada gejala yang dilaporkan "
                . "dalam konsultasi ini. "
                . "Namun, hasil tersebut tidak "
                . "menjamin bahwa pengguna "
                . "bebas dari penyakit stroke. "
                . "Apabila muncul gejala stroke "
                . "secara mendadak, segera "
                . "cari pertolongan medis darurat.";
        }

        // Kesimpulan tambahan dari pakar
        if (
            $rekomendasiPakar !== null &&
            trim($rekomendasiPakar) !== ''
        ) {
            return $penjelasan
                . $rekomendasiPakar;
        }

        return $penjelasan
            . "Disarankan berkonsultasi dengan "
            . "tenaga medis untuk mendapatkan "
            . "evaluasi lebih lanjut.";
    }
}
