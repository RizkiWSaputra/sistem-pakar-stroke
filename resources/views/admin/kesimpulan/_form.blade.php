@php
    $isEdit = isset($kesimpulan);
@endphp

<div class="space-y-6">

    <!-- KODE KESIMPULAN -->
    <div>
        <label for="kode_kesimpulan"
               class="block text-sm font-semibold text-slate-700 mb-2">
            Kode Kesimpulan
        </label>

        <input type="text"
               id="kode_kesimpulan"
               name="kode_kesimpulan"
               value="{{ old('kode_kesimpulan', $kesimpulan->kode_kesimpulan ?? '') }}"
               placeholder="Contoh: K04"
               maxlength="20"
               required
               class="w-full rounded-lg border border-slate-300
                      bg-white px-4 py-3 text-slate-800
                      focus:border-emerald-500 focus:ring-2
                      focus:ring-emerald-100 outline-none">

        @error('kode_kesimpulan')
            <p class="text-red-600 text-sm mt-2">
                {{ $message }}
            </p>
        @enderror
    </div>

    <!-- NAMA KESIMPULAN -->
    <div>
        <label for="nama_kesimpulan"
               class="block text-sm font-semibold text-slate-700 mb-2">
            Nama Kesimpulan
        </label>

        <input type="text"
               id="nama_kesimpulan"
               name="nama_kesimpulan"
               value="{{ old('nama_kesimpulan', $kesimpulan->nama_kesimpulan ?? '') }}"
               placeholder="Masukkan nama kesimpulan"
               required
               class="w-full rounded-lg border border-slate-300
                      bg-white px-4 py-3 text-slate-800
                      focus:border-emerald-500 focus:ring-2
                      focus:ring-emerald-100 outline-none">

        @error('nama_kesimpulan')
            <p class="text-red-600 text-sm mt-2">
                {{ $message }}
            </p>
        @enderror
    </div>

    <!-- DESKRIPSI -->
    <div>
        <label for="deskripsi"
               class="block text-sm font-semibold text-slate-700 mb-2">
            Deskripsi Kesimpulan
        </label>

        <textarea id="deskripsi"
                  name="deskripsi"
                  rows="5"
                  placeholder="Masukkan deskripsi kesimpulan"
                  class="w-full rounded-lg border border-slate-300
                         bg-white px-4 py-3 text-slate-800
                         focus:border-emerald-500 focus:ring-2
                         focus:ring-emerald-100 outline-none">{{ old('deskripsi', $kesimpulan->deskripsi ?? '') }}</textarea>

        @error('deskripsi')
            <p class="text-red-600 text-sm mt-2">
                {{ $message }}
            </p>
        @enderror
    </div>

    <!-- REKOMENDASI -->
    <div>
        <label for="rekomendasi"
               class="block text-sm font-semibold text-slate-700 mb-2">
            Rekomendasi
        </label>

        <textarea id="rekomendasi"
                  name="rekomendasi"
                  rows="5"
                  placeholder="Masukkan rekomendasi untuk pengguna"
                  class="w-full rounded-lg border border-slate-300
                         bg-white px-4 py-3 text-slate-800
                         focus:border-emerald-500 focus:ring-2
                         focus:ring-emerald-100 outline-none">{{ old('rekomendasi', $kesimpulan->rekomendasi ?? '') }}</textarea>

        @error('rekomendasi')
            <p class="text-red-600 text-sm mt-2">
                {{ $message }}
            </p>
        @enderror
    </div>

    <!-- INFORMASI -->
    <div class="bg-amber-50 border border-amber-200
                rounded-xl p-5">

        <h4 class="font-semibold text-amber-900 mb-2">
            Informasi Penting
        </h4>

        <p class="text-sm text-amber-800 leading-relaxed">
            Kesimpulan sistem digunakan sebagai hasil skrining
            awal berdasarkan aturan Forward Chaining dan
            Certainty Factor.

            Hasil sistem bukan diagnosis medis dan tidak
            boleh digunakan untuk menunda pertolongan darurat
            apabila terdapat gejala stroke mendadak.
        </p>
    </div>

    <!-- TOMBOL AKSI -->
    <div class="flex flex-wrap items-center gap-3
                border-t border-slate-100 pt-6">

        <button type="submit"
                class="bg-emerald-600 hover:bg-emerald-700
                       text-white font-semibold px-6 py-3
                       rounded-lg shadow-sm transition">

            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Kesimpulan' }}
        </button>

        <a href="{{ route('admin.kesimpulan.index') }}"
           class="bg-slate-100 hover:bg-slate-200
                  text-slate-700 font-semibold px-6 py-3
                  rounded-lg transition">
            Batal
        </a>

    </div>

</div>
