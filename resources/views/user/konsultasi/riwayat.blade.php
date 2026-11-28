@extends('layouts.user')

@section('title', 'Riwayat Konsultasi - Sistem Pakar Deteksi Dini Penyakit Stroke')

@section('content')

<div class="space-y-7">

    {{-- HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <p class="mb-2 text-sm font-medium text-emerald-700">
                Beranda / Konsultasi / Riwayat
            </p>

            <h1 class="text-3xl font-bold text-slate-800">
                Riwayat Konsultasi
            </h1>

            <p class="mt-2 text-slate-600">
                Lihat kembali hasil skrining awal yang pernah dilakukan.
            </p>
        </div>

        <a href="{{ route('user.konsultasi.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl
                  bg-emerald-600 px-5 py-3 font-semibold text-white
                  transition-colors hover:bg-emerald-700">

            <svg xmlns="http://www.w3.org/2000/svg"
                 width="20"
                 height="20"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 aria-hidden="true">
                <path d="M12 5v14"/>
                <path d="M5 12h14"/>
            </svg>

            Konsultasi Baru
        </a>
    </div>


    {{-- INFORMASI --}}
    <div class="rounded-2xl border border-emerald-100
                bg-emerald-50 p-5">

        <div class="flex items-start gap-3">

            <svg xmlns="http://www.w3.org/2000/svg"
                 width="22"
                 height="22"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 class="mt-0.5 shrink-0 text-emerald-700"
                 aria-hidden="true">
                <circle cx="12" cy="12" r="10"/>
                <path d="M12 16v-4"/>
                <path d="M12 8h.01"/>
            </svg>

            <p class="text-sm leading-7 text-emerald-900">
                Riwayat berikut merupakan hasil inferensi sistem pakar,
                bukan diagnosis medis. Nilai Certainty Factor menunjukkan
                keyakinan hasil aturan, bukan probabilitas terkena stroke.
            </p>

        </div>
    </div>


    {{-- DAFTAR RIWAYAT --}}
    <div class="space-y-4">

        @forelse($konsultasis as $konsultasi)

            @php
                // Hasil konsultasi berdasarkan ID database asli.
                $hasilKonsultasi = $hasil->get(
                    $konsultasi->id,
                    collect()
                );

                $hasilUtama = $hasilKonsultasi->first();

                // Mengubah nilai CF menjadi persentase.
                $nilaiCF = $hasilUtama
                    ? max(
                        0,
                        min(
                            100,
                            (float) $hasilUtama->nilai_cf * 100
                        )
                    )
                    : null;

                // Nomor urut milik pengguna, bukan ID database.
                $nomorKonsultasi = $konsultasi->nomor_urut;
            @endphp


            <div class="rounded-2xl border border-emerald-100
                        bg-white p-6 shadow-sm
                        transition-shadow hover:shadow-md">

                <div class="flex flex-col gap-5
                            md:flex-row md:items-center md:justify-between">


                    {{-- INFORMASI KONSULTASI --}}
                    <div class="min-w-0 flex-1">

                        <div class="flex flex-wrap items-center gap-3">

                            {{-- NOMOR KONSULTASI PENGGUNA --}}
                            <span class="rounded-lg bg-emerald-50
                                         px-3 py-1 text-sm font-bold
                                         text-emerald-700">

                                Konsultasi #{{ $nomorKonsultasi }}

                            </span>


                            {{-- STATUS --}}
                            <span class="rounded-lg bg-slate-100
                                         px-3 py-1 text-xs font-semibold
                                         text-slate-600">

                                {{ ucfirst($konsultasi->status) }}

                            </span>

                        </div>


                        {{-- TANGGAL --}}
                        <p class="mt-3 text-sm text-slate-500">

                            {{ \Carbon\Carbon::parse(
                                $konsultasi->tanggal_konsultasi
                            )->format('d/m/Y H:i') }} WIB

                        </p>


                        {{-- HASIL UTAMA --}}
                        <h2 class="mt-3 text-lg font-bold
                                   leading-relaxed text-slate-800">

                            {{ $hasilUtama?->nama_kesimpulan
                                ?? 'Belum ada kesimpulan dari aturan sistem' }}

                        </h2>


                        {{-- KODE KESIMPULAN --}}
                        @if($hasilUtama)

                            <p class="mt-1 text-sm text-slate-500">

                                Kode Kesimpulan:
                                {{ $hasilUtama->kode_kesimpulan }}

                            </p>

                        @else

                            <p class="mt-2 text-sm leading-6 text-slate-500">

                                Belum ada aturan aktif yang menghasilkan
                                kesimpulan untuk jawaban konsultasi ini.

                            </p>

                        @endif

                    </div>


                    {{-- CERTAINTY FACTOR DAN TOMBOL DETAIL --}}
                    <div class="flex flex-col gap-3
                                md:min-w-44 md:items-end">

                        @if($nilaiCF !== null)

                            <div class="md:text-right">

                                <p class="text-xs font-semibold text-slate-500">
                                    Certainty Factor
                                </p>

                                <p class="mt-1 text-2xl font-bold
                                          text-emerald-700">

                                    {{ number_format(
                                        $nilaiCF,
                                        2,
                                        ',',
                                        '.'
                                    ) }}%

                                </p>

                            </div>

                        @else

                            <p class="text-sm font-medium text-slate-500">
                                CF tidak tersedia
                            </p>

                        @endif


                        {{-- DETAIL TETAP MENGGUNAKAN ID DATABASE --}}
                        <a href="{{ route(
                            'user.konsultasi.detail',
                            $konsultasi->id
                        ) }}"
                           class="inline-flex items-center
                                  justify-center gap-2 rounded-xl
                                  bg-emerald-600 px-5 py-3
                                  text-sm font-semibold text-white
                                  transition-colors hover:bg-emerald-700">

                            <svg xmlns="http://www.w3.org/2000/svg"
                                 width="18"
                                 height="18"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="2"
                                 stroke-linecap="round"
                                 stroke-linejoin="round"
                                 aria-hidden="true">

                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                                <circle cx="12" cy="12" r="3"/>

                            </svg>

                            Lihat Detail

                        </a>

                    </div>

                </div>

            </div>


        @empty

            {{-- JIKA BELUM ADA RIWAYAT --}}
            <div class="rounded-2xl border border-emerald-100
                        bg-white p-10 text-center shadow-sm">

                <div class="mx-auto flex h-16 w-16
                            items-center justify-center
                            rounded-2xl bg-emerald-100
                            text-emerald-700">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="30"
                         height="30"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round"
                         aria-hidden="true">

                        <path d="M3 12a9 9 0 1 0 3-6.7"/>
                        <path d="M3 3v6h6"/>
                        <path d="M12 7v5l3 2"/>

                    </svg>

                </div>


                <h2 class="mt-5 text-xl font-bold text-slate-800">
                    Belum Ada Riwayat Konsultasi
                </h2>


                <p class="mx-auto mt-2 max-w-md leading-7 text-slate-600">

                    Kamu belum memiliki riwayat konsultasi.
                    Mulai konsultasi untuk menggunakan sistem
                    skrining awal berdasarkan gejala.

                </p>


                <a href="{{ route('user.konsultasi.create') }}"
                   class="mt-6 inline-flex rounded-xl
                          bg-emerald-600 px-6 py-3
                          font-semibold text-white
                          transition-colors hover:bg-emerald-700">

                    Mulai Konsultasi

                </a>

            </div>

        @endforelse

    </div>


    {{-- PAGINATION --}}
    @if($konsultasis->hasPages())

        <div class="rounded-xl border border-emerald-100
                    bg-white p-4">

            {{ $konsultasis->links() }}

        </div>

    @endif


    {{-- KEMBALI KE DASHBOARD --}}
    <div>

        <a href="{{ route('user.dashboard') }}"
           class="inline-flex items-center gap-2
                  rounded-xl border border-slate-200
                  bg-white px-5 py-3 font-semibold
                  text-slate-700 transition-colors
                  hover:bg-slate-100">

            <span aria-hidden="true">&larr;</span>

            Kembali ke Dashboard

        </a>

    </div>

</div>

@endsection
