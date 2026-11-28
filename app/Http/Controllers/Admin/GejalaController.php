<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gejala;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GejalaController extends Controller
{
    public function index()
    {
        $gejalas = Gejala::orderBy('kode_gejala')
            ->paginate(10);

        return view('admin.gejala.index', compact('gejalas'));
    }

    public function create()
    {
        return view('admin.gejala.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_gejala' => 'required|string|max:10|unique:gejalas,kode_gejala',
            'nama_gejala' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Gejala::create($validated);

        return redirect()
            ->route('admin.gejala.index')
            ->with('success', 'Data gejala berhasil ditambahkan.');
    }

    public function edit(Gejala $gejala)
    {
        return view('admin.gejala.edit', compact('gejala'));
    }

    public function update(Request $request, Gejala $gejala)
    {
        $validated = $request->validate([
            'kode_gejala' => [
                'required',
                'string',
                'max:10',
                Rule::unique('gejalas', 'kode_gejala')->ignore($gejala->id),
            ],
            'nama_gejala' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $gejala->update($validated);

        return redirect()
            ->route('admin.gejala.index')
            ->with('success', 'Data gejala berhasil diperbarui.');
    }

    public function destroy(Gejala $gejala)
    {
        if ($gejala->aturanDetails()->exists() ||
            $gejala->konsultasiDetails()->exists()) {
            return redirect()
                ->route('admin.gejala.index')
                ->with('error', 'Gejala sudah digunakan dalam aturan atau konsultasi.');
        }

        $gejala->delete();

        return redirect()
            ->route('admin.gejala.index')
            ->with('success', 'Data gejala berhasil dihapus.');
    }
}
