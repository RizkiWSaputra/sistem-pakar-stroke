@extends('layouts.admin')

@section('title', 'Detail Konsultasi - Sistem Pakar Stroke')

@section('content')

    <!-- HEADER HALAMAN -->
    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">

        <div>
            <p class="text-sm font-semibold text-emerald-700 mb-2">
                Pengelolaan Sistem / Data Konsultasi / Detail
            </p>

            <h2 class="text-3xl font-bold text-slate-800">
                Detail Konsultasi Pengguna
            </h2>

            <p class="text-slate-600 mt-2">
                Informasi pengguna, gejala yang dilaporkan,
                serta hasil evaluasi sistem pakar.
            </p>
        </div>

        <a href="{{ route('admin.konsultasi.index') }}"
           class="inline-flex items-center justify-center
                  bg-emerald-600 hover:bg-emerald-700
                  text-white px-5 py-3 rounded-lg
                  font-semibold transition">
            ← Kembali ke Konsultasi
        </a>

    </div>

    <!-- INFORMASI PENGGUNA -->
    <div class="bg-white rounded-2xl shadow-sm
                border border-emerald-100 p-6 mb-6">

        <h3 class="text-xl font-bold text-slate-800 mb-5">
            Informasi Konsultasi
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div class="bg-emerald-50 rounded-xl p-5">
                <p class="text-sm text-slate-500 mb-2">
                    Nama Pengguna
                </p>
                <p class="font-semibold text-slate-800">
                    {{ $konsultasi->nama_pengguna }}
                </p>
            </div>

            <div class="bg-emerald-50 rounded-xl p-5">
                <p class="text-sm text-slate-500 mb-2">
                    Email Pengguna
                </p>
                <p class="font-semibold text-slate-800 break-all">
                    {{ $konsultasi->email }}
                </p>
            </div>

            <div class="bg-emerald-50 rounded-xl p-5">
                <p class="text-sm text-slate-500 mb-2">
                    Tanggal Konsultasi
                </p>
                <p class="font-semibold text-slate-800">
                    {{ \Carbon\Carbon::parse(
                        $konsultasi->tanggal_konsultasi
                    )->format('d/m/Y H:i') }}
                </p>
            </div>

            <div class="bg-emerald-50 rounded-xl p-5">
                <p class="text-sm text-slate-500 mb-2">
                    Status Konsultasi
                </p>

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
            </div>

        </div>
    </div>

    <!-- GEJALA YANG DIKONSULTASIKAN -->
    <div class="bg-white rounded-2xl shadow-sm
                border border-emerald-100 overflow-hidden mb-6">

        <div class="px-6 py-5 border-b border-slate-100">
            <h3 class="text-xl font-bold text-slate-800">
                Gejala yang Dikonsultasikan
            </h3>

            <p class="text-sm text-slate-500 mt-2">
                Jawaban dan tingkat keyakinan pengguna
                terhadap gejala yang ditanyakan.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">

                <thead class="bg-emerald-100 text-emerald-950">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Kode</th>
                        <th class="px-5 py-4 font-semibold">Nama Gejala</th>
                        <th class="px-5 py-4 font-semibold">Jawaban</th>
                        <th class="px-5 py-4 font-semibold">CF Pengguna</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($details as $detail)

                        <tr class="hover:bg-emerald-50 transition">

                            <td class="px-5 py-4 font-semibold text-emerald-800">
                                {{ $detail->kode_gejala }}
                            </td>

                            <td class="px-5 py-4 text-slate-700">
                                {{ $detail->nama_gejala }}
                            </td>

                            <td class="px-5 py-4">
                                @if($detail->jawaban)
                                    <span class="inline-flex px-3 py-1
                                                 bg-emerald-100 text-emerald-800
                                                 rounded-full text-sm font-semibold">
                                        Ya
                                    </span>
                                @else
                                    <span class="inline-flex px-3 py-1
                                                 bg-slate-100 text-slate-600
                                                 rounded-full text-sm font-semibold">
                                        Tidak
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 font-semibold text-slate-800">
                                {{ number_format(
                                    (float) ($detail->cf_user ?? 0),
                                    2,
                                    ',',
                                    '.'
                                ) }}
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="4"
                                class="px-6 py-10 text-center text-slate-500">
                                Tidak ada data gejala tersimpan.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

    <!-- HASIL EVALUASI -->
    <div class="bg-white rounded-2xl shadow-sm
                border border-emerald-100 p-6 mb-6">

        <h3 class="text-xl font-bold text-slate-800 mb-2">
            Hasil Evaluasi Sistem Pakar
        </h3>

        <p class="text-sm text-slate-500 mb-6">
            Hasil skrining berdasarkan aturan Forward Chaining
            dan perhitungan Certainty Factor.
        </p>

        @forelse($hasil as $item)

            <div class="border border-emerald-200
                        rounded-xl p-5 mb-4 last:mb-0">

                <div class="flex flex-wrap items-start
                            justify-between gap-4">

                    <div>
                        <p class="text-sm font-semibold text-emerald-700 mb-1">
                            {{ $item->kode_kesimpulan }}
                        </p>

                        <h4 class="text-lg font-bold text-slate-800">
                            {{ $item->nama_kesimpulan }}
                        </h4>
                    </div>

                    <div class="bg-emerald-50 rounded-xl px-5 py-3">
                        <p class="text-xs text-slate-500 mb-1">
                            Nilai CF
                        </p>

                        <p class="text-2xl font-bold text-emerald-700">
                            {{ number_format(
                                (float) $item->nilai_cf * 100,
                                2,
                                ',',
                                '.'
                            ) }}%
                        </p>
                    </div>

                </div>

                <div class="mt-5 pt-4 border-t border-slate-100">
                    <p class="text-sm font-semibold text-slate-700 mb-2">
                        Rekomendasi
                    </p>

                    <p class="text-slate-600 leading-relaxed">
                        {{ $item->rekomendasi ?: 'Tidak ada rekomendasi tersimpan.' }}
                    </p>
                </div>

                @if($item->perlu_penanganan_darurat)
                    <div class="mt-4 bg-red-50 border border-red-200
                                rounded-lg p-4 text-red-800">
                        <p class="font-semibold">
                            Perhatian: Penanganan Darurat
                        </p>

                        <p class="text-sm mt-1">
                            Sistem menandai hasil ini sebagai kondisi
                            yang memerlukan perhatian medis darurat.
                        </p>
                    </div>
                @endif

            </div>

        @empty

            <div class="bg-slate-50 rounded-xl p-6
                        text-center text-slate-500">
                Belum ada hasil evaluasi tersimpan.
            </div>

        @endforelse

    </div>

    <!-- INFORMASI KESELAMATAN -->
    <div class="bg-amber-50 border border-amber-200
                rounded-xl p-5">

        <h4 class="font-semibold text-amber-900 mb-2">
            Informasi Penting
        </h4>

        <p class="text-sm text-amber-900 leading-relaxed">
            Hasil konsultasi merupakan skrining awal
            dan bukan diagnosis medis.

            Nilai Certainty Factor menunjukkan tingkat
            keyakinan berdasarkan aturan sistem pakar,
            bukan probabilitas medis seseorang mengalami stroke.

            Jika terdapat gejala stroke yang muncul mendadak,
            segera cari pertolongan medis darurat tanpa
            menunggu hasil perhitungan sistem.
        </p>

    </div>

@endsection
