<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Gejala;
use App\Services\StrokeInferenceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KonsultasiController extends Controller
{
    public function create()
    {
        $gejalas = Gejala::where('is_active', true)
            ->orderBy('kode_gejala')
            ->get();

        return view('user.konsultasi.create', compact('gejalas'));
    }

    public function store(
        Request $request,
        StrokeInferenceService $service
    ) {
        $validated = $request->validate([
            'jawaban' => ['required', 'array', 'min:1'],
            'jawaban.*' => [
                'required',
                'numeric',
                'between:0,1',
            ],
        ]);

        $gejalaAktif = Gejala::where('is_active', true)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $jawaban = [];

        foreach ($validated['jawaban'] as $id => $cf) {
            if (
                !ctype_digit((string) $id) ||
                !in_array((int) $id, $gejalaAktif, true)
            ) {
                return back()
                    ->withErrors([
                        'jawaban' => 'Terdapat gejala tidak valid.',
                    ])
                    ->withInput();
            }

            $jawaban[(int) $id] = (float) $cf;
        }

        $hasil = $service->proses($jawaban);

        $konsultasiId = DB::transaction(function () use (
            $request,
            $jawaban,
            $hasil
        ) {
            $konsultasiId = DB::table('konsultasis')
                ->insertGetId([
                    'user_id' => $request->user()->id,
                    'tanggal_konsultasi' => now(),
                    'status' => 'selesai',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

            foreach ($jawaban as $gejalaId => $cf) {
                DB::table('konsultasi_details')->insert([
                    'konsultasi_id' => $konsultasiId,
                    'gejala_id' => $gejalaId,
                    'jawaban' => $cf > 0,
                    'cf_user' => $cf,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            foreach ($hasil as $item) {
                DB::table('hasil_konsultasis')->insert([
                    'konsultasi_id' => $konsultasiId,
                    'kesimpulan_id' => $item['kesimpulan_id'],
                    'nilai_cf' => $item['cf'],
                    'rekomendasi' => $item['rekomendasi'] ?? null,
                    'perlu_penanganan_darurat' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            return $konsultasiId;
        });

        return view('user.konsultasi.hasil', [
            'hasil' => $hasil,
            'jawaban' => $jawaban,
            'konsultasiId' => $konsultasiId,
        ]);
    }

    

public function riwayat(Request $request)
{
    $userId = $request->user()->id;

    // Mengambil riwayat milik pengguna yang sedang login.
    $konsultasis = DB::table('konsultasis')
        ->where('user_id', $userId)
        ->orderByDesc('tanggal_konsultasi')
        ->orderByDesc('id')
        ->paginate(10);

    // Menghitung total konsultasi pengguna.
    $totalKonsultasi = DB::table('konsultasis')
        ->where('user_id', $userId)
        ->count();

    // Nomor urut tetap konsisten meskipun menggunakan pagination.
    $nomorAwal = $totalKonsultasi
        - (($konsultasis->currentPage() - 1)
        * $konsultasis->perPage());

    $konsultasis->getCollection()->transform(
        function ($konsultasi, $index) use ($nomorAwal) {
            $konsultasi->nomor_urut = $nomorAwal - $index;

            return $konsultasi;
        }
    );

    // Mengambil hasil konsultasi sesuai halaman yang ditampilkan.
    $hasil = DB::table('hasil_konsultasis')
        ->join(
            'kesimpulans',
            'hasil_konsultasis.kesimpulan_id',
            '=',
            'kesimpulans.id'
        )
        ->whereIn(
            'hasil_konsultasis.konsultasi_id',
            $konsultasis->getCollection()->pluck('id')
        )
        ->select(
            'hasil_konsultasis.*',
            'kesimpulans.kode_kesimpulan',
            'kesimpulans.nama_kesimpulan',
            'kesimpulans.deskripsi'
        )
        ->orderByDesc('hasil_konsultasis.nilai_cf')
        ->get()
        ->groupBy('konsultasi_id');

    return view('user.konsultasi.riwayat', compact(
        'konsultasis',
        'hasil'
    ));
}

public function detail(Request $request, int $id)
{
    $konsultasi = DB::table('konsultasis')
        ->where('id', $id)
        ->where('user_id', $request->user()->id)
        ->firstOrFail();

    $hasil = DB::table('hasil_konsultasis')
        ->join(
            'kesimpulans',
            'hasil_konsultasis.kesimpulan_id',
            '=',
            'kesimpulans.id'
        )
        ->where('hasil_konsultasis.konsultasi_id', $id)
        ->select(
            'hasil_konsultasis.*',
            'kesimpulans.kode_kesimpulan',
            'kesimpulans.nama_kesimpulan',
            'kesimpulans.deskripsi'
        )
        ->orderByDesc('hasil_konsultasis.nilai_cf')
        ->get();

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

    return view('user.konsultasi.detail', compact(
        'konsultasi',
        'hasil',
        'details'
    ));
}

}