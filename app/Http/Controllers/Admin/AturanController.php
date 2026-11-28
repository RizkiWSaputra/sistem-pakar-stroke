<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aturan;
use App\Models\Gejala;
use App\Models\Kesimpulan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AturanController extends Controller
{
    public function index()
    {
        $aturans = Aturan::with([
            'kesimpulan',
            'aturanDetails.gejala'
        ])
        ->orderBy('kode_aturan')
        ->paginate(10);

        return view('admin.aturan.index', compact('aturans'));
    }

    public function create()
    {
        $gejalas = Gejala::where('is_active', true)
            ->orderBy('kode_gejala')
            ->get();

        $kesimpulans = Kesimpulan::orderBy('kode_kesimpulan')
            ->get();

        return view('admin.aturan.create',
            compact('gejalas', 'kesimpulans'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateData($request);

        DB::transaction(function () use ($validated, $request) {
            $aturan = Aturan::create([
                'kode_aturan' => $validated['kode_aturan'],
                'kesimpulan_id' => $validated['kesimpulan_id'],
                'operator' => $validated['operator'],
                'deskripsi' => $validated['deskripsi'] ?? null,
                'is_active' => $request->boolean('is_active'),
            ]);

            foreach ($validated['details'] as $detail) {
                $aturan->aturanDetails()->create([
                    'gejala_id' => $detail['gejala_id'],
                    'cf_pakar' => $detail['cf_pakar'],
                ]);
            }
        });

        return redirect()
            ->route('admin.aturan.index')
            ->with('success', 'Aturan berhasil ditambahkan.');
    }

    public function edit($id)
    {
    $aturan = Aturan::with([
        'kesimpulan',
        'aturanDetails.gejala'
    ])->findOrFail($id);

    $gejalas = Gejala::orderBy('kode_gejala')
        ->get();

    $kesimpulans = Kesimpulan::orderBy('kode_kesimpulan')
        ->get();

    return view('admin.aturan.edit', compact(
        'aturan',
        'gejalas',
        'kesimpulans'
    ));
    }

    public function update(Request $request, Aturan $aturan)
{
    $validated = $this->validateData($request, $aturan);

    DB::transaction(function () use ($validated, $aturan, $request) {

        $aturan->update([
            'kode_aturan' => $validated['kode_aturan'],
            'kesimpulan_id' => $validated['kesimpulan_id'],
            'operator' => $validated['operator'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        $aturan->aturanDetails()->delete();

        foreach ($validated['details'] as $detail) {
            $aturan->aturanDetails()->create([
                'gejala_id' => $detail['gejala_id'],
                'cf_pakar' => $detail['cf_pakar'],
            ]);
        }
    });

    return redirect()
        ->route('admin.aturan.index')
        ->with('success', 'Aturan berhasil diperbarui.');
}

    public function destroy(Aturan $aturan)
    {
        DB::transaction(function () use ($aturan) {
            $aturan->aturanDetails()->delete();
            $aturan->delete();
        });

        return redirect()
            ->route('admin.aturan.index')
            ->with('success', 'Aturan berhasil dihapus.');
    }

    private function validateData(
        Request $request,
        ?Aturan $aturan = null
    ): array {
        $kodeRule = Rule::unique(
            'aturans',
            'kode_aturan'
        );

        if ($aturan) {
            $kodeRule->ignore($aturan->id);
        }

        return $request->validate([
            'kode_aturan' => [
                'required', 'string', 'max:20', $kodeRule
            ],
            'kesimpulan_id' => [
                'required', 'exists:kesimpulans,id'
            ],
            'operator' => [
                'required', Rule::in(['AND', 'OR'])
            ],
            'deskripsi' => [
                'nullable', 'string'
            ],
            'details' => [
                'required', 'array', 'min:1'
            ],
            'details.*.gejala_id' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('gejalas', 'id')
                    ->where('is_active', true)
            ],
            'details.*.cf_pakar' => [
                'required', 'numeric', 'between:0,1'
            ],
        ]);
    }
}
