<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gejala;
use App\Models\Kesimpulan;
use App\Models\Aturan;
use App\Models\Konsultasi;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalGejala = Gejala::count();

        $totalKesimpulan = Kesimpulan::count();

        $totalAturan = Aturan::where('is_active', 1)->count();

        $totalKonsultasi = Konsultasi::count();

        $totalPengguna = User::where('role', 'user')->count();

        return view('admin.dashboard', compact(
            'totalGejala',
            'totalKesimpulan',
            'totalAturan',
            'totalKonsultasi',
            'totalPengguna'
        ));
    }
}
