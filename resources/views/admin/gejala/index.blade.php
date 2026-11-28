@extends('layouts.admin')

@section('title', 'Data Gejala - Sistem Pakar Stroke')

@section('content')

    <!-- HEADER HALAMAN -->
    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">

        <div>
            <p class="text-sm font-semibold text-emerald-700 mb-2">
                Pengelolaan Sistem / Data Gejala
            </p>

            <h2 class="text-3xl font-bold text-slate-800">
                Data Gejala
            </h2>

            <p class="text-slate-600 mt-2">
                Kelola data gejala untuk sistem pakar
                deteksi dini gejala stroke.
            </p>
        </div>

        <a href="{{ route('admin.gejala.create') }}"
           class="inline-flex items-center justify-center
                  bg-emerald-600 hover:bg-emerald-700
                  text-white px-5 py-3 rounded-lg
                  font-semibold transition">
            + Tambah Gejala
        </a>

    </div>

    <!-- NOTIFIKASI BERHASIL -->
    @if(session('success'))
        <div class="bg-emerald-100 border border-emerald-300
                    text-emerald-800 rounded-xl p-4 mb-6"
             role="status">
            {{ session('success') }}
        </div>
    @endif

    <!-- TABEL DATA GEJALA -->
    <div class="bg-white rounded-2xl shadow-sm
                border border-emerald-100 overflow-hidden">

        <div class="px-6 py-5 border-b border-slate-100">

            <h3 class="text-xl font-bold text-slate-800">
                Daftar Gejala
            </h3>

            <p class="text-sm text-slate-500 mt-2">
                Data gejala yang digunakan dalam proses
                Forward Chaining dan Certainty Factor.
            </p>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-emerald-100 text-emerald-950">
                    <tr>
                        <th class="px-6 py-4 font-semibold">
                            Kode
                        </th>

                        <th class="px-6 py-4 font-semibold">
                            Nama Gejala
                        </th>

                        <th class="px-6 py-4 font-semibold">
                            Status
                        </th>

                        <th class="px-6 py-4 font-semibold">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($gejalas as $gejala)

                        <tr class="hover:bg-emerald-50 transition">

                            <!-- KODE -->
                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ $gejala->kode_gejala }}
                            </td>

                            <!-- NAMA -->
                            <td class="px-6 py-4 text-slate-700">
                                {{ $gejala->nama_gejala }}
                            </td>

                            <!-- STATUS -->
                            <td class="px-6 py-4">

                                @if($gejala->is_active)

                                    <span class="inline-flex items-center
                                                 px-3 py-1 rounded-full
                                                 bg-emerald-100
                                                 text-emerald-800
                                                 text-sm font-semibold">
                                        Aktif
                                    </span>

                                @else

                                    <span class="inline-flex items-center
                                                 px-3 py-1 rounded-full
                                                 bg-slate-100
                                                 text-slate-600
                                                 text-sm font-semibold">
                                        Nonaktif
                                    </span>

                                @endif

                            </td>

                            <!-- AKSI -->
                            <td class="px-6 py-4">

                                <div class="flex flex-wrap items-center gap-4">

                                    <a href="{{ route('admin.gejala.edit', $gejala->id) }}"
                                       class="text-emerald-700
                                              hover:text-emerald-900
                                              hover:underline font-semibold">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.gejala.destroy', $gejala->id) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus gejala ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-red-600
                                                       hover:text-red-800
                                                       hover:underline
                                                       font-semibold">
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4"
                                class="px-6 py-12 text-center text-slate-500">
                                Belum ada data gejala.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- PAGINATION -->
        @if($gejalas instanceof \Illuminate\Contracts\Pagination\Paginator)
            <div class="px-6 py-5 border-t border-slate-100">
                {{ $gejalas->links() }}
            </div>
        @endif

    </div>

    <!-- INFORMASI SISTEM -->
    <div class="bg-emerald-50 border border-emerald-200
                rounded-xl p-5 mt-8">

        <h4 class="font-semibold text-emerald-900 mb-2">
            Informasi Data Gejala
        </h4>

        <p class="text-sm text-emerald-900 leading-relaxed">
            Data gejala digunakan sebagai dasar evaluasi
            aturan Forward Chaining dan perhitungan
            Certainty Factor. Gejala yang dinonaktifkan
            tidak digunakan dalam proses inferensi
            sesuai konfigurasi sistem.
        </p>

    </div>

@endsection
