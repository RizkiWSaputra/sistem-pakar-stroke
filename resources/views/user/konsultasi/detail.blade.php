@extends('layouts.user')

@section('title', 'Detail Riwayat Konsultasi - Sistem Pakar Deteksi Dini Penyakit Stroke')

@section('content')

@php
    $hasilUtama = $hasil->first();

    $nilaiCF = $hasilUtama
        ? max(0, min(100, (float) $hasilUtama->nilai_cf * 100))
        : null;

    $pilihanCF = [
        '0.0' => 'Tidak',
        '0.2' => 'Tidak Yakin',
        '0.4' => 'Kurang Yakin',
        '0.6' => 'Cukup Yakin',
        '0.8' => 'Yakin',
        '1.0' => 'Sangat Yakin',
    ];

    $gejalaDilaporkan = $details->filter(
        fn ($detail) => (float) $detail->cf_user > 0
    );
@endphp

<div class="space-y-7">

    {{-- HEADER --}}
    <div>
        <p class="mb-2 text-sm font-medium text-emerald-700">
            Beranda / Riwayat / Detail
        </p>

        <h1 class="text-3xl font-bold text-slate-800">
            Detail Riwayat Konsultasi
        </h1>

        <p class="mt-2 leading-7 text-slate-600">
            Informasi lengkap hasil konsultasi yang tersimpan.
        </p>
    </div>

    {{-- PERINGATAN --}}
    <div class="rounded-2xl border border-amber-200
                bg-amber-50 p-5">

        <div class="flex items-start gap-3">
            <svg xmlns="http://www.w3.org/2000/svg"
                 width="24" height="24"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="2"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 class="mt-0.5 shrink-0 text-amber-700">
                <path d="m10.3 3.9-8.1 14A2 2 0 0 0 3.9 21h16.2a2 2 0 0 0 1.7-3l-8.1-14a2 2 0 0 0-3.4-.1Z"/>
                <path d="M12 9v4"/>
                <path d="M12 17h.01"/>
            </svg>

            <div>
                <h2 class="font-bold text-amber-900">
                    Informasi Medis Penting
                </h2>

                <p class="mt-2 text-sm leading-7 text-amber-900">
                    Hasil ini merupakan skrining awal dan bukan diagnosis
                    medis. Jika mengalami gejala stroke secara mendadak,
                    seperti wajah menurun sebelah, kelemahan satu sisi
                    tubuh, atau gangguan bicara, segera cari pertolongan
                    medis darurat tanpa bergantung pada nilai CF.
                </p>
            </div>
        </div>
    </div>

    {{-- INFORMASI KONSULTASI --}}
    <div class="rounded-2xl border border-emerald-100
                bg-white p-6 shadow-sm">

        <h2 class="text-lg font-bold text-slate-800">
            Informasi Konsultasi
        </h2>

        <div class="mt-5 grid gap-4 sm:grid-cols-3">

            <div class="rounded-xl bg-slate-50 p-4">
                <p class="text-sm text-slate-500">
                    Nomor Konsultasi
                </p>
                <p class="mt-2 font-bold text-slate-800">
                    #{{ $konsultasi->id }}
                </p>
            </div>

            <div class="rounded-xl bg-slate-50 p-4">
                <p class="text-sm text-slate-500">
                    Tanggal Konsultasi
                </p>
                <p class="mt-2 font-bold text-slate-800">
                    {{ \Carbon\Carbon::parse(
                        $konsultasi->tanggal_konsultasi
                    )->format('d/m/Y H:i') }} WIB
                </p>
            </div>

            <div class="rounded-xl bg-slate-50 p-4">
                <p class="text-sm text-slate-500">
                    Status
                </p>
                <p class="mt-2 font-bold text-emerald-700">
                    {{ ucfirst($konsultasi->status) }}
                </p>
            </div>

        </div>

    </div>

    {{-- HASIL UTAMA --}}
    @if($hasilUtama)

        <div class="rounded-2xl border border-emerald-100
                    bg-white p-6 shadow-sm md:p-8">

            <div class="flex items-center gap-3">
                <svg xmlns="http://www.w3.org/2000/svg"
                     width="24" height="24"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     class="text-emerald-700">
                    <rect x="5" y="4" width="14" height="17" rx="2"/>
                    <path d="M9 4.5h6"/>
                    <path d="M9 11h6"/>
                    <path d="M9 15h6"/>
                </svg>

                <h2 class="text-xl font-bold text-slate-800">
                    Hasil Utama Konsultasi
                </h2>
            </div>

            <div class="mt-6">

                <span class="inline-flex rounded-lg bg-emerald-50
                             px-3 py-1 text-sm font-bold
                             text-emerald-700">
                    {{ $hasilUtama->kode_kesimpulan }}
                </span>

                <h3 class="mt-3 text-xl font-bold
                           leading-relaxed text-slate-800">
                    {{ $hasilUtama->nama_kesimpulan }}
                </h3>

                @if($hasilUtama->deskripsi)
                    <p class="mt-3 leading-7 text-slate-600">
                        {{ $hasilUtama->deskripsi }}
                    </p>
                @endif

            </div>

            {{-- NILAI CF --}}
            <div class="mt-7 rounded-xl border border-emerald-100
                        bg-emerald-50 p-6">

                <p class="text-sm font-semibold text-slate-700">
                    Nilai Certainty Factor (CF)
                </p>

                <p class="mt-3 text-4xl font-bold text-emerald-700">
                    {{ number_format($nilaiCF, 2, ',', '.') }}%
                </p>

                <div class="mt-4 h-3 overflow-hidden
                            rounded-full bg-emerald-100">

                    <div class="h-full rounded-full bg-emerald-600"
                         style="width: {{ $nilaiCF }}%">
                    </div>

                </div>

                <p class="mt-3 text-sm leading-7 text-slate-600">
                    Nilai ini merupakan tingkat keyakinan hasil
                    inferensi sistem berdasarkan aturan dan bobot pakar.
                </p>

            </div>

            {{-- PENJELASAN CF --}}
            <div class="mt-6 rounded-xl border border-sky-100
                        bg-sky-50 p-5">

                <h3 class="font-bold text-sky-900">
                    Apa Arti Hasil Ini?
                </h3>

                <p class="mt-3 text-sm leading-7 text-sky-900">
                    Nilai Certainty Factor sebesar
                    <strong>
                        {{ number_format($nilaiCF, 2, ',', '.') }}%
                    </strong>
                    menunjukkan keyakinan hasil inferensi sistem
                    terhadap kesimpulan yang dihasilkan berdasarkan
                    gejala yang dilaporkan dan aturan yang terpenuhi.
                </p>

                <p class="mt-3 text-sm leading-7 text-sky-900">
                    Nilai tersebut bukan persentase kemungkinan
                    terkena stroke, bukan ukuran tingkat keparahan
                    penyakit, dan bukan diagnosis dokter.
                </p>

            </div>

            {{-- REKOMENDASI TERSIMPAN --}}
            <div class="mt-7">

                <h3 class="text-lg font-bold text-slate-800">
                    Rekomendasi Berdasarkan Hasil Sistem
                </h3>

                <div class="mt-4 rounded-xl border border-emerald-100
                            bg-emerald-50 p-5">

                    <p class="whitespace-pre-line leading-7
                              text-slate-700">
                        {{ $hasilUtama->rekomendasi
                            ?: 'Rekomendasi khusus belum tersimpan pada konsultasi ini. Jika mengalami gejala stroke mendadak, segera cari pertolongan medis darurat.' }}
                    </p>

                </div>

                <p class="mt-3 text-xs leading-6 text-slate-500">
                    Rekomendasi di atas berasal dari data hasil
                    konsultasi yang tersimpan pada saat konsultasi
                    dilakukan.
                </p>

            </div>

        </div>

        {{-- KESIMPULAN LAINNYA --}}
        @if($hasil->count() > 1)

            <div class="rounded-2xl border border-emerald-100
                        bg-white p-6 shadow-sm">

                <h2 class="text-lg font-bold text-slate-800">
                    Kesimpulan Sistem Lainnya
                </h2>

                <div class="mt-5 space-y-4">

                    @foreach($hasil->skip(1) as $item)

                        <div class="rounded-xl border border-slate-200 p-5">

                            <span class="text-xs font-bold text-emerald-700">
                                {{ $item->kode_kesimpulan }}
                            </span>

                            <h3 class="mt-2 font-bold text-slate-800">
                                {{ $item->nama_kesimpulan }}
                            </h3>

                            <p class="mt-3 text-lg font-bold text-emerald-700">
                                CF:
                                {{ number_format(
                                    (float) $item->nilai_cf * 100,
                                    2,
                                    ',',
                                    '.'
                                ) }}%
                            </p>

                            @if($item->rekomendasi)
                                <p class="mt-3 rounded-lg bg-emerald-50
                                          p-4 text-sm leading-7
                                          text-slate-700">
                                    {{ $item->rekomendasi }}
                                </p>
                            @endif

                        </div>

                    @endforeach

                </div>

            </div>

        @endif

    @else

        <div class="rounded-2xl border border-slate-200
                    bg-white p-6 shadow-sm">

            <h2 class="text-xl font-bold text-slate-800">
                Belum Ada Kesimpulan Sistem
            </h2>

            <p class="mt-3 leading-7 text-slate-600">
                Tidak ada aturan aktif yang menghasilkan kesimpulan
                pada konsultasi ini. Hasil tersebut tidak dapat
                digunakan untuk memastikan pengguna bebas dari stroke.
            </p>

        </div>

    @endif

    {{-- RINGKASAN GEJALA --}}
    <div class="rounded-2xl border border-emerald-100
                bg-white shadow-sm">

        <div class="border-b border-slate-100 p-6">

            <h2 class="text-lg font-bold text-slate-800">
                Ringkasan Jawaban Konsultasi
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Gejala yang dilaporkan saat konsultasi dilakukan.
            </p>

        </div>

        <div class="divide-y divide-slate-100">

            @forelse($gejalaDilaporkan as $detail)

                @php
                    $labelCF = $pilihanCF[
                        number_format(
                            (float) $detail->cf_user,
                            1,
                            '.',
                            ''
                        )
                    ] ?? 'CF Pengguna: '.$detail->cf_user;
                @endphp

                <div class="flex flex-col gap-3 px-6 py-4
                            sm:flex-row sm:items-center
                            sm:justify-between">

                    <p class="font-semibold text-slate-800">
                        {{ $detail->kode_gejala }}
                        -
                        {{ $detail->nama_gejala }}
                    </p>

                    <span class="inline-flex w-fit rounded-lg
                                 bg-emerald-100 px-3 py-2
                                 text-sm font-semibold text-emerald-800">
                        {{ $labelCF }}
                    </span>

                </div>

            @empty

                <div class="p-6 text-sm text-slate-600">
                    Tidak ada gejala yang dilaporkan.
                </div>

            @endforelse

        </div>

    </div>

    {{-- NAVIGASI --}}
    <div class="flex flex-col gap-3 sm:flex-row
                sm:justify-between">

        <a href="{{ route('user.konsultasi.riwayat') }}"
           class="inline-flex items-center justify-center
                  rounded-xl border border-slate-200
                  bg-white px-6 py-3 font-semibold
                  text-slate-700 hover:bg-slate-100">

            &larr; Kembali ke Riwayat

        </a>

        <a href="{{ route('user.konsultasi.create') }}"
           class="inline-flex items-center justify-center
                  rounded-xl bg-emerald-600 px-6 py-3
                  font-semibold text-white
                  hover:bg-emerald-700">

            Konsultasi Ulang

        </a>

    </div>

</div>

@endsection
