<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $users = User::query()
            ->select('users.*')
            ->selectSub(
                DB::table('konsultasis')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('konsultasis.user_id', 'users.id'),
                'jumlah_konsultasi'
            )
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('users.created_at')
            ->paginate(10)
            ->withQueryString();

        $totalPengguna = User::count();

        $totalKonsultasi = DB::table('konsultasis')->count();

        return view('admin.users.index', compact(
            'users',
            'totalPengguna',
            'totalKonsultasi',
            'search'
        ));
    }

    public function show(User $user)
    {
        $jumlahKonsultasi = DB::table('konsultasis')
            ->where('user_id', $user->id)
            ->count();

        $konsultasis = DB::table('konsultasis')
            ->where('user_id', $user->id)
            ->orderByDesc('tanggal_konsultasi')
            ->paginate(10);

        return view('admin.users.show', compact(
            'user',
            'jumlahKonsultasi',
            'konsultasis'
        ));
    }

    
public function edit(User $user)
{
    return view('admin.users.edit', compact('user'));
}

public function update(Request $request, User $user)
{
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => [
            'required',
            'email',
            'max:255',
            Rule::unique('users', 'email')->ignore($user->id),
        ],
        'role' => ['required', Rule::in(['admin', 'user'])],
    ]);

    DB::transaction(function () use ($request, $user, $validated) {

        // Kunci baris akun yang akan diubah.
        $target = User::whereKey($user->id)
            ->lockForUpdate()
            ->firstOrFail();

        $adminAkanDitruunkan =
            $target->role === 'admin'
            && $validated['role'] !== 'admin';

        if ($adminAkanDitruunkan) {

            // Kunci akun admin secara konsisten untuk
            // menghindari perubahan bersamaan.
            $admins = User::where('role', 'admin')
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($admins->count() <= 1) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'role' => 'Admin terakhir tidak dapat diubah menjadi pengguna.',
                ]);
            }
        }

        $target->name = $validated['name'];
        $target->email = $validated['email'];
        $target->role = $validated['role'];

        $target->save();
    });

    return redirect()
        ->route('admin.users.show', $user->id)
        ->with('success', 'Data pengguna berhasil diperbarui.');
}

}
