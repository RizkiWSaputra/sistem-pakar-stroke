@extends('layouts.admin')

@section('title', 'Manajemen Pengguna - Sistem Pakar Stroke')

@section('content')

        <div class="mb-8">
            <p class="text-sm font-semibold text-emerald-700 mb-2">
                Administrasi Sistem
            </p>

            <h2 class="text-3xl font-bold">
                Manajemen Pengguna
            </h2>

            <p class="text-slate-600 mt-2">
                Lihat akun pengguna dan aktivitas konsultasi
                pada Sistem Pakar Stroke.
            </p>
        </div>

        <!-- STATISTIK -->
        <div class="grid md:grid-cols-2 gap-6 mb-8">

            <div class="bg-white rounded-xl shadow-sm
                        border border-emerald-100 p-6">
                <p class="text-slate-500">
                    Total Akun
                </p>
                <h3 class="text-3xl font-bold text-emerald-700 mt-2">
                    {{ $totalPengguna }}
                </h3>
            </div>

            <div class="bg-white rounded-xl shadow-sm
                        border border-emerald-100 p-6">
                <p class="text-slate-500">
                    Total Konsultasi
                </p>
                <h3 class="text-3xl font-bold text-emerald-700 mt-2">
                    {{ $totalKonsultasi }}
                </h3>
            </div>

        </div>

        <!-- TABEL -->
        <div class="bg-white rounded-xl shadow-sm
                    border border-emerald-100 overflow-hidden">

            <div class="p-6 border-b border-slate-100">

                <form method="GET"
                      action="{{ route('admin.users.index') }}"
                      class="flex flex-wrap gap-3">

                    <input type="search"
                           name="search"
                           value="{{ $search }}"
                           placeholder="Cari nama atau email pengguna..."
                           class="flex-1 min-w-48 rounded-lg
                                  border border-slate-300
                                  px-4 py-3 focus:border-emerald-500">

                    <button type="submit"
                            class="bg-emerald-600 hover:bg-emerald-700
                                   text-white px-5 py-3 rounded-lg
                                   font-semibold">
                        Cari
                    </button>

                    <a href="{{ route('admin.users.index') }}"
                       class="bg-slate-100 hover:bg-slate-200
                              px-5 py-3 rounded-lg">
                        Reset
                    </a>

                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">

                    <thead class="bg-emerald-100 text-emerald-950">
                        <tr>
                            <th class="px-5 py-4">Nama</th>
                            <th class="px-5 py-4">Email</th>
                            <th class="px-5 py-4">Konsultasi</th>
                            <th class="px-5 py-4">Tanggal Daftar</th>
                            <th class="px-5 py-4">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse($users as $user)
                            <tr class="hover:bg-emerald-50">

                                <td class="px-5 py-4 font-semibold">
                                    {{ $user->name }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $user->email }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $user->jumlah_konsultasi }}
                                </td>

                                <td class="px-5 py-4">
                                    {{ $user->created_at?->format('d/m/Y') ?? '-' }}
                                </td>

                                <td class="px-5 py-4">
                                    <a href="{{ route('admin.users.show', $user->id) }}"
                                       class="text-emerald-700 font-semibold
                                              hover:underline">
                                        Detail
                                    </a>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="5"
                                    class="text-center py-10 text-slate-500">
                                    Tidak ada pengguna ditemukan.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">
            {{ $users->links() }}
        </div>

@endsection