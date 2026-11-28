@extends('layouts.admin')

@section('title', 'Data Kesimpulan - Sistem Pakar Stroke')

@section('content')

    <!-- HEADER HALAMAN -->
    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">

        <div>
            <p class="text-sm font-semibold text-emerald-700 mb-2">
                Pengelolaan Sistem / Data Kesimpulan
            </p>

            <h2 class="text-3xl font-bold text-slate-800">
                Data Kesimpulan
            </h2>

            <p class="text-slate-600 mt-2">
                Kelola data kesimpulan deteksi dini gejala stroke.
            </p>
        </div>

        <!-- TOMBOL TAMBAH -->
        <a href="{{ route('admin.kesimpulan.create') }}"
           class="inline-flex items-center justify-center
                  bg-emerald-600 hover:bg-emerald-700
                  text-white px-5 py-3 rounded-lg
                  font-semibold transition">
            + Tambah Kesimpulan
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

    <!-- TABEL DATA KESIMPULAN -->
    <div class="bg-white rounded-2xl shadow-sm
                border border-emerald-100 overflow-hidden">

        <!-- JUDUL TABEL -->
        <div class="px-6 py-5 border-b border-slate-100">

            <h3 class="text-xl font-bold text-slate-800">
                Daftar Kesimpulan
            </h3>

            <p class="text-sm text-slate-500 mt-2">
                Data hasil kesimpulan yang digunakan
                dalam proses Forward Chaining dan
                Certainty Factor.
            </p>

        </div>

        <!-- TABEL -->
        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-emerald-100 text-emerald-950">
                    <tr>
                        <th class="px-5 py-4 font-semibold">
                            Kode
                        </th>

                        <th class="px-5 py-4 font-semibold">
                            Nama Kesimpulan
                        </th>

                        <th class="px-5 py-4 font-semibold">
                            Deskripsi
                        </th>

                        <th class="px-5 py-4 font-semibold">
                            Rekomendasi
                        </th>

                        <th class="px-5 py-4 font-semibold">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($kesimpulans as $kesimpulan)

                        <tr class="hover:bg-emerald-50 transition">

                            <!-- KODE KESIMPULAN -->
                            <td class="px-5 py-5 font-semibold
                                       text-emerald-800 align-top">
                                {{ $kesimpulan->kode_kesimpulan }}
                            </td>

                            <!-- NAMA KESIMPULAN -->
                            <td class="px-5 py-5 font-medium
                                       text-slate-800 align-top min-w-48">
                                {{ $kesimpulan->nama_kesimpulan }}
                            </td>

                            <!-- DESKRIPSI -->
                            <td class="px-5 py-5 text-slate-600
                                       align-top min-w-56">
                                {{ $kesimpulan->deskripsi ?: '-' }}
                            </td>

                            <!-- REKOMENDASI -->
                            <td class="px-5 py-5 text-slate-600
                                       align-top min-w-64">
                                {{ $kesimpulan->rekomendasi ?: '-' }}
                            </td>

                            <!-- TOMBOL AKSI -->
                            <td class="px-5 py-5 align-top">

                                <div class="flex flex-wrap items-center gap-4">

                                    <!-- EDIT -->
                                    <a href="{{ route('admin.kesimpulan.edit', $kesimpulan->id) }}"
                                       class="text-emerald-700
                                              hover:text-emerald-900
                                              hover:underline font-semibold">
                                        Edit
                                    </a>

                                    <!-- HAPUS -->
                                    <form method="POST"
                                          action="{{ route('admin.kesimpulan.destroy', $kesimpulan->id) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus kesimpulan ini?')">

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
                            <td colspan="5"
                                class="px-6 py-12 text-center text-slate-500">
                                Belum ada data kesimpulan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- PAGINATION -->
        @if(method_exists($kesimpulans, 'links'))
            <div class="px-6 py-5 border-t border-slate-100">
                {{ $kesimpulans->links() }}
            </div>
        @endif

    </div>

    <!-- INFORMASI PENTING -->
    <div class="bg-amber-50 border border-amber-200
                rounded-xl p-5 mt-8">

        <h4 class="font-semibold text-amber-900 mb-2">
            Informasi Penting
        </h4>

        <p class="text-sm text-amber-900 leading-relaxed">
            Kesimpulan sistem digunakan sebagai hasil
            skrining awal berdasarkan aturan
            Forward Chaining dan perhitungan
            Certainty Factor.

            Hasil tersebut bukan diagnosis medis
            dan tidak dapat digunakan untuk
            menyingkirkan kemungkinan stroke.

            Gejala stroke yang muncul secara mendadak
            memerlukan pertolongan medis darurat
            tanpa menunggu hasil perhitungan sistem.
        </p>

    </div>

@endsection
