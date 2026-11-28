@extends('layouts.admin')

@section('title', 'Data Konsultasi - Sistem Pakar Stroke')

@section('content')

    <!-- HEADER -->
    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
        <div>
            <p class="text-sm font-semibold text-emerald-700 mb-2">
                Pengelolaan Sistem / Data Konsultasi
            </p>

            <h2 class="text-3xl font-bold text-slate-800">
                Data Konsultasi Pengguna
            </h2>

            <p class="text-slate-600 mt-2">
                Daftar konsultasi deteksi dini gejala stroke
                yang telah dilakukan pengguna.
            </p>
        </div>
    </div>

    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="bg-emerald-100 border border-emerald-300
                    text-emerald-800 rounded-xl p-4 mb-6"
             role="status">
            {{ session('success') }}
        </div>
    @endif

    <!-- TABEL KONSULTASI -->
    <div class="bg-white rounded-2xl shadow-sm
                border border-emerald-100 overflow-hidden">

        <div class="px-6 py-5 border-b border-slate-100">
            <h3 class="text-xl font-bold text-slate-800">
                Riwayat Konsultasi
            </h3>

            <p class="text-sm text-slate-500 mt-2">
                Informasi pengguna, tanggal konsultasi,
                hasil skrining, dan nilai Certainty Factor.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">

                <thead class="bg-emerald-100 text-emerald-950">
                    <tr>
                        <th class="px-5 py-4 font-semibold">No.</th>
                        <th class="px-5 py-4 font-semibold">Pengguna</th>
                        <th class="px-5 py-4 font-semibold">Tanggal</th>
                        <th class="px-5 py-4 font-semibold">Kesimpulan</th>
                        <th class="px-5 py-4 font-semibold">CF</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($konsultasis as $konsultasi)

                        <tr class="hover:bg-emerald-50 transition">

                            <!-- NOMOR -->
                            <td class="px-5 py-5 text-slate-700 align-top">
                                {{ $konsultasis->firstItem() + $loop->index }}
                            </td>

                            <!-- PENGGUNA -->
                            <td class="px-5 py-5 font-medium text-slate-800 align-top">
                                {{ $konsultasi->nama_pengguna }}
                            </td>

                            <!-- TANGGAL -->
                            <td class="px-5 py-5 text-slate-600 align-top whitespace-nowrap">
                                {{ \Carbon\Carbon::parse(
                                    $konsultasi->tanggal_konsultasi
                                )->format('d/m/Y H:i') }}
                            </td>

                            <!-- KESIMPULAN -->
                            <td class="px-5 py-5 text-slate-700 align-top min-w-56">
                                {{ $konsultasi->nama_kesimpulan
                                    ?? 'Belum ada kesimpulan' }}
                            </td>

                            <!-- NILAI CF -->
                            <td class="px-5 py-5 align-top whitespace-nowrap">
                                @if($konsultasi->nilai_cf !== null)
                                    <span class="font-bold text-emerald-700">
                                        {{ number_format(
                                            (float) $konsultasi->nilai_cf * 100,
                                            2,
                                            ',',
                                            '.'
                                        ) }}%
                                    </span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>

                            <!-- STATUS -->
                            <td class="px-5 py-5 align-top">
                                @if($konsultasi->status === 'selesai')
                                    <span class="inline-flex px-3 py-1
                                                 rounded-full bg-emerald-100
                                                 text-emerald-800 text-sm font-semibold">
                                        Selesai
                                    </span>
                                @else
                                    <span class="inline-flex px-3 py-1
                                                 rounded-full bg-amber-100
                                                 text-amber-800 text-sm font-semibold">
                                        {{ ucfirst($konsultasi->status) }}
                                    </span>
                                @endif
                            </td>

                            <!-- AKSI -->
                            <td class="px-5 py-5 align-top whitespace-nowrap">
                                <a href="{{ route(
                                    'admin.konsultasi.show',
                                    $konsultasi->id
                                ) }}"
                                   class="text-emerald-700 hover:text-emerald-900
                                          hover:underline font-semibold">
                                    Lihat Detail
                                </a>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="7"
                                class="px-6 py-12 text-center text-slate-500">
                                Belum ada data konsultasi.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        @if(method_exists($konsultasis, 'links'))
            <div class="px-6 py-5 border-t border-slate-100">
                {{ $konsultasis->links() }}
            </div>
        @endif

    </div>

    <!-- INFORMASI -->
    <div class="bg-amber-50 border border-amber-200
                rounded-xl p-5 mt-8">

        <h4 class="font-semibold text-amber-900 mb-2">
            Informasi Hasil Konsultasi
        </h4>

        <p class="text-sm text-amber-900 leading-relaxed">
            Data konsultasi menampilkan hasil skrining awal
            berdasarkan aturan Forward Chaining dan perhitungan
            Certainty Factor.

            Persentase CF menunjukkan tingkat keyakinan
            berdasarkan aturan sistem pakar, bukan probabilitas
            medis seseorang mengalami stroke.

            Apabila muncul gejala stroke secara mendadak,
            pengguna harus segera mendapatkan pertolongan
            medis darurat tanpa menunggu hasil sistem.
        </p>

    </div>

@endsection
