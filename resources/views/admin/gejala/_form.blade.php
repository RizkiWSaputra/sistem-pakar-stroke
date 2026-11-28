@php
    $isEdit = isset($gejala);
@endphp

<div class="space-y-6">

    <!-- KODE GEJALA -->
    <div>
        <label for="kode_gejala"
               class="block text-sm font-semibold text-slate-700 mb-2">
            Kode Gejala
        </label>

        <input type="text"
               id="kode_gejala"
               name="kode_gejala"
               value="{{ old('kode_gejala', $gejala->kode_gejala ?? '') }}"
               placeholder="Contoh: G01"
               maxlength="20"
               required
               class="w-full rounded-lg border border-slate-300
                      bg-white px-4 py-3 text-slate-800
                      focus:border-emerald-500 focus:ring-2
                      focus:ring-emerald-100 outline-none">

        @error('kode_gejala')
            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
        @enderror
    </div>

    <!-- NAMA GEJALA -->
    <div>
        <label for="nama_gejala"
               class="block text-sm font-semibold text-slate-700 mb-2">
            Nama Gejala
        </label>

        <input type="text"
               id="nama_gejala"
               name="nama_gejala"
               value="{{ old('nama_gejala', $gejala->nama_gejala ?? '') }}"
               placeholder="Masukkan nama gejala stroke"
               required
               class="w-full rounded-lg border border-slate-300
                      bg-white px-4 py-3
                      focus:border-emerald-500 focus:ring-2
                      focus:ring-emerald-100 outline-none">

        @error('nama_gejala')
            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
        @enderror
    </div>

    <!-- DESKRIPSI -->
    <div>
        <label for="deskripsi"
               class="block text-sm font-semibold text-slate-700 mb-2">
            Deskripsi Gejala
        </label>

        <textarea id="deskripsi"
                  name="deskripsi"
                  rows="5"
                  placeholder="Jelaskan gejala secara singkat dan jelas"
                  class="w-full rounded-lg border border-slate-300
                         bg-white px-4 py-3
                         focus:border-emerald-500 focus:ring-2
                         focus:ring-emerald-100 outline-none">{{ old('deskripsi', $gejala->deskripsi ?? '') }}</textarea>

        @error('deskripsi')
            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
        @enderror
    </div>

    <!-- STATUS GEJALA -->
    <div class="rounded-xl border border-emerald-100
                bg-emerald-50 p-4">

        <input type="hidden" name="is_active" value="0">

        <label class="flex items-center gap-3 cursor-pointer">
            <input type="checkbox"
                   name="is_active"
                   value="1"
                   @checked(old('is_active', $gejala->is_active ?? true))
                   class="w-5 h-5 rounded border-slate-300
                          text-emerald-600 focus:ring-emerald-500">

            <span>
                <span class="block font-semibold text-slate-800">
                    Gejala Aktif
                </span>
                <span class="block text-sm text-slate-500">
                    Gejala aktif dapat digunakan dalam konsultasi.
                </span>
            </span>
        </label>
    </div>

    <!-- TOMBOL AKSI -->
    <div class="flex flex-wrap items-center gap-3
                border-t border-slate-100 pt-6">

        <button type="submit"
                class="bg-emerald-600 hover:bg-emerald-700
                       text-white font-semibold px-6 py-3
                       rounded-lg shadow-sm transition">

            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Gejala' }}
        </button>

        <a href="{{ route('admin.gejala.index') }}"
           class="bg-slate-100 hover:bg-slate-200
                  text-slate-700 font-semibold px-6 py-3
                  rounded-lg transition">
            Batal
        </a>

    </div>

</div>
