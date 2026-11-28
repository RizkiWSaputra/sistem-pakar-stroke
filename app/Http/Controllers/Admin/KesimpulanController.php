<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kesimpulan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KesimpulanController extends Controller
{
    // Menampilkan daftar kesimpulan
    public function index()
    {
        $kesimpulans = Kesimpulan::orderBy('kode_kesimpulan')
            ->paginate(10);

        return view('admin.kesimpulan.index', compact('kesimpulans'));
    }

    // Form tambah kesimpulan
    public function create()
    {
        return view('admin.kesimpulan.create');
    }

    // Menyimpan kesimpulan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_kesimpulan' => 'required|string|max:20|unique:kesimpulans,kode_kesimpulan',
            'nama_kesimpulan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'rekomendasi' => 'nullable|string',
        ]);

        Kesimpulan::create($validated);

        return redirect()
            ->route('admin.kesimpulan.index')
            ->with('success', 'Data kesimpulan berhasil ditambahkan.');
    }

    // Form edit kesimpulan
    public function edit(Kesimpulan $kesimpulan)
    {
        return view('admin.kesimpulan.edit', compact('kesimpulan'));
    }

    // Memperbarui data kesimpulan
    public function update(Request $request, Kesimpulan $kesimpulan)
    {
        $validated = $request->validate([
            'kode_kesimpulan' => [
                'required',
                'string',
                'max:20',
                Rule::unique('kesimpulans', 'kode_kesimpulan')
                    ->ignore($kesimpulan->id),
            ],
            'nama_kesimpulan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'rekomendasi' => 'nullable|string',
        ]);

        $kesimpulan->update($validated);

        return redirect()
            ->route('admin.kesimpulan.index')
            ->with('success', 'Data kesimpulan berhasil diperbarui.');
    }

    // Menghapus kesimpulan
    public function destroy(Kesimpulan $kesimpulan)
    {
        if ($kesimpulan->aturans()->exists() ||
            $kesimpulan->hasilKonsultasis()->exists()) {
            return redirect()
                ->route('admin.kesimpulan.index')
                ->with('error', 'Kesimpulan sudah digunakan dan tidak dapat dihapus.');
        }

        $kesimpulan->delete();

        return redirect()
            ->route('admin.kesimpulan.index')
            ->with('success', 'Data kesimpulan berhasil dihapus.');
    }
}
