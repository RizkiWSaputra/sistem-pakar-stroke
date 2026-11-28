@extends('layouts.admin')

@section('title', 'Data Basis Aturan - Sistem Pakar Stroke')

@section('content')

    <!-- HEADER HALAMAN -->
    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">

        <div>
            <p class="text-sm font-semibold text-emerald-700 mb-2">
                Pengelolaan Sistem / Basis Aturan
            </p>

            <h2 class="text-3xl font-bold text-slate-800">
                Data Basis Aturan
            </h2>

            <p class="text-slate-600 mt-2">
                Kelola aturan Forward Chaining dan
                Certainty Factor untuk deteksi dini gejala stroke.
            </p>
        </div>

        <!-- TOMBOL TAMBAH -->
        <a href="{{ route('admin.aturan.create') }}"
           class="inline-flex items-center justify-center
                  bg-emerald-600 hover:bg-emerald-700
                  text-white px-5 py-3 rounded-lg
                  font-semibold transition">
            + Tambah Aturan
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

    <!-- TABEL BASIS ATURAN -->
    <div class="bg-white rounded-2xl shadow-sm
                border border-emerald-100 overflow-hidden">

        <!-- JUDUL TABEL -->
        <div class="px-6 py-5 border-b border-slate-100">

            <h3 class="text-xl font-bold text-slate-800">
                Daftar Basis Aturan
            </h3>

            <p class="text-sm text-slate-500 mt-2">
                Daftar aturan sistem pakar beserta
                gejala, operator, dan bobot keyakinan pakar.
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
                            Kesimpulan
                        </th>

                        <th class="px-5 py-4 font-semibold">
                            Operator
                        </th>

                        <th class="px-5 py-4 font-semibold">
                            Gejala & CF Pakar
                        </th>

                        <th class="px-5 py-4 font-semibold">
                            Status
                        </th>

                        <th class="px-5 py-4 font-semibold">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($aturans as $aturan)

                        <tr class="hover:bg-emerald-50 transition">

                            <!-- KODE ATURAN -->
                            <td class="px-5 py-5 font-semibold
                                       text-emerald-800 align-top">
                                {{ $aturan->kode_aturan }}
                            </td>

                            <!-- KESIMPULAN -->
                            <td class="px-5 py-5 align-top min-w-48
                                       text-slate-800">
                                {{ $aturan->kesimpulan?->nama_kesimpulan ?? '-' }}
                            </td>

                            <!-- OPERATOR -->
                            <td class="px-5 py-5 align-top">

                                <span class="inline-flex px-3 py-1
                                             bg-emerald-100
                                             text-emerald-800
                                             rounded-full
                                             text-sm font-semibold">
                                    {{ $aturan->operator }}
                                </span>

                            </td>

                            <!-- GEJALA DAN CF PAKAR -->
                            <td class="px-5 py-5 align-top min-w-64">

                                @forelse($aturan->aturanDetails as $detail)

                                    <div class="mb-3 last:mb-0">

                                        <p class="font-medium text-slate-800">
                                            {{ $detail->gejala?->kode_gejala ?? '-' }}
                                            -
                                            {{ $detail->gejala?->nama_gejala ?? '-' }}
                                        </p>

                                        <p class="text-sm text-emerald-700 mt-1">
                                            CF Pakar:
                                            <span class="font-semibold">
                                                {{ number_format(
                                                    (float) $detail->cf_pakar,
                                                    4,
                                                    ',',
                                                    '.'
                                                ) }}
                                            </span>
                                        </p>

                                    </div>

                                @empty

                                    <span class="text-slate-400">
                                        Belum ada gejala
                                    </span>

                                @endforelse

                            </td>

                            <!-- STATUS ATURAN -->
                            <td class="px-5 py-5 align-top">

                                @if($aturan->is_active)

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
                            <td class="px-5 py-5 align-top">

                                <div class="flex flex-wrap items-center gap-4">

                                    <!-- EDIT -->
                                    <a href="{{ route('admin.aturan.edit', $aturan->id) }}"
                                       class="text-emerald-700
                                              hover:text-emerald-900
                                              hover:underline font-semibold">
                                        Edit
                                    </a>

                                    <!-- HAPUS -->
                                    <form method="POST"
                                          action="{{ route('admin.aturan.destroy', $aturan->id) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus aturan ini?')">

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
                            <td colspan="6"
                                class="px-6 py-12 text-center text-slate-500">
                                Belum ada data basis aturan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- PAGINATION -->
        @if(method_exists($aturans, 'links'))
            <div class="px-6 py-5 border-t border-slate-100">
                {{ $aturans->links() }}
            </div>
        @endif

    </div>

    <!-- INFORMASI BASIS ATURAN -->
    <div class="bg-amber-50 border border-amber-200
                rounded-xl p-5 mt-8">

        <h4 class="font-semibold text-amber-900 mb-2">
            Informasi Basis Aturan
        </h4>

        <p class="text-sm text-amber-900 leading-relaxed">
            Basis aturan digunakan dalam proses inferensi
            Forward Chaining untuk menentukan kesimpulan
            berdasarkan gejala yang dipilih pengguna.

            Nilai Certainty Factor pakar digunakan untuk
            menghitung tingkat keyakinan sistem terhadap
            kesimpulan berdasarkan aturan yang tersedia.

            Aturan dan bobot CF harus divalidasi oleh pakar
            sebelum digunakan dalam evaluasi klinis.
            Nilai CF bukan probabilitas seseorang mengalami stroke.
        </p>

    </div>

@endsection
