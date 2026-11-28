<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class KonsultasiController extends Controller
{
    
    public function index()
    {
    // Mengambil hasil dengan CF tertinggi untuk setiap konsultasi.
    // Jika terdapat nilai CF yang sama, pilih ID hasil terkecil.
    $hasilTeratas = DB::table('hasil_konsultasis as hk')
        ->select(
            'hk.konsultasi_id',
            'hk.kesimpulan_id',
            'hk.nilai_cf'
        )
        ->whereRaw('
            hk.id = (
                SELECT hk2.id
                FROM hasil_konsultasis AS hk2
                WHERE hk2.konsultasi_id = hk.konsultasi_id
                ORDER BY hk2.nilai_cf DESC, hk2.id ASC
                LIMIT 1
            )
        ');

    $konsultasis = DB::table('konsultasis')
        ->join(
            'users',
            'konsultasis.user_id',
            '=',
            'users.id'
        )
        ->leftJoinSub(
            $hasilTeratas,
            'hasil_teratas',
            function ($join) {
                $join->on(
                    'konsultasis.id',
                    '=',
                    'hasil_teratas.konsultasi_id'
                );
            }
        )
        ->leftJoin(
            'kesimpulans',
            'hasil_teratas.kesimpulan_id',
            '=',
            'kesimpulans.id'
        )
        ->select(
            'konsultasis.id',
            'users.name as nama_pengguna',
            'konsultasis.tanggal_konsultasi',
            'konsultasis.status',
            'hasil_teratas.nilai_cf',
            'kesimpulans.kode_kesimpulan',
            'kesimpulans.nama_kesimpulan'
        )
        ->orderByDesc('konsultasis.id')
        ->paginate(10);

    return view(
        'admin.konsultasi.index',
        compact('konsultasis')
    );
    }   


    public function show(int $id)
    {
        $konsultasi = DB::table('konsultasis')
            ->join(
                'users',
                'konsultasis.user_id',
                '=',
                'users.id'
            )
            ->where('konsultasis.id', $id)
            ->select(
                'konsultasis.*',
                'users.name as nama_pengguna',
                'users.email'
            )
            ->first();

        abort_if(!$konsultasi, 404);

        $details = DB::table('konsultasi_details')
            ->join(
                'gejalas',
                'konsultasi_details.gejala_id',
                '=',
                'gejalas.id'
            )
            ->where('konsultasi_details.konsultasi_id', $id)
            ->select(
                'gejalas.kode_gejala',
                'gejalas.nama_gejala',
                'konsultasi_details.jawaban',
                'konsultasi_details.cf_user'
            )
            ->orderBy('gejalas.kode_gejala')
            ->get();

        $hasil = DB::table('hasil_konsultasis')
            ->join(
                'kesimpulans',
                'hasil_konsultasis.kesimpulan_id',
                '=',
                'kesimpulans.id'
            )
            ->where('hasil_konsultasis.konsultasi_id', $id)
            ->select(
                'kesimpulans.kode_kesimpulan',
                'kesimpulans.nama_kesimpulan',
                'hasil_konsultasis.nilai_cf',
                'hasil_konsultasis.rekomendasi',
                'hasil_konsultasis.perlu_penanganan_darurat'
            )
            ->orderByDesc('hasil_konsultasis.nilai_cf')
            ->get();

        return view(
            'admin.konsultasi.show',
            compact('konsultasi', 'details', 'hasil')
        );
    }
}

