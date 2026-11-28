@php
    $isEdit = isset($aturan);

    $detailLama = $isEdit
        ? $aturan->details->map(fn ($detail) => [
            'gejala_id' => $detail->gejala_id,
            'cf_pakar' => $detail->cf_pakar,
        ])->values()->all()
        : [];

    $detailForm = old('details', $detailLama);

    if (empty($detailForm)) {
        $detailForm = [
            ['gejala_id' => '', 'cf_pakar' => '']
        ];
    }
@endphp

<div class="space-y-6">

    <!-- KODE ATURAN -->
    <div>
        <label class="block text-sm font-semibold mb-2">
            Kode Aturan
        </label>

        <input type="text"
               name="kode_aturan"
               value="{{ old('kode_aturan', $aturan->kode_aturan ?? '') }}"
               placeholder="Contoh: R02"
               required
               class="w-full border border-slate-300 rounded-lg
                      px-4 py-3 focus:ring-2
                      focus:ring-emerald-200
                      focus:border-emerald-500 outline-none">

        @error('kode_aturan')
            <p class="text-red-600 text-sm mt-2">
                {{ $message }}
            </p>
        @enderror
    </div>

    <!-- KESIMPULAN -->
    <div>
        <label class="block text-sm font-semibold mb-2">
            Kesimpulan
        </label>

        <select name="kesimpulan_id"
                required
                class="w-full border border-slate-300 rounded-lg
                       px-4 py-3 bg-white focus:ring-2
                       focus:ring-emerald-200
                       focus:border-emerald-500 outline-none">

            <option value="">-- Pilih Kesimpulan --</option>

            @foreach($kesimpulans as $kesimpulan)
                <option value="{{ $kesimpulan->id }}"
                    @selected(old('kesimpulan_id', $aturan->kesimpulan_id ?? '') == $kesimpulan->id)>

                    {{ $kesimpulan->kode_kesimpulan }}
                    - {{ $kesimpulan->nama_kesimpulan }}

                </option>
            @endforeach
        </select>

        @error('kesimpulan_id')
            <p class="text-red-600 text-sm mt-2">
                {{ $message }}
            </p>
        @enderror
    </div>

    <!-- OPERATOR -->
    <div>
        <label class="block text-sm font-semibold mb-2">
            Operator Forward Chaining
        </label>

        <select name="operator"
                required
                class="w-full border border-slate-300 rounded-lg
                       px-4 py-3 bg-white focus:ring-2
                       focus:ring-emerald-200
                       focus:border-emerald-500 outline-none">

            <option value="AND"
                @selected(old('operator', $aturan->operator ?? 'AND') == 'AND')>
                AND - Semua gejala harus terpenuhi
            </option>

            <option value="OR"
                @selected(old('operator', $aturan->operator ?? '') == 'OR')>
                OR - Salah satu gejala terpenuhi
            </option>

        </select>
    </div>

    <!-- DESKRIPSI -->
    <div>
        <label class="block text-sm font-semibold mb-2">
            Deskripsi Aturan
        </label>

        <textarea name="deskripsi"
                  rows="4"
                  placeholder="Masukkan penjelasan aturan"
                  class="w-full border border-slate-300 rounded-lg
                         px-4 py-3 focus:ring-2
                         focus:ring-emerald-200
                         focus:border-emerald-500 outline-none">{{ old('deskripsi', $aturan->deskripsi ?? '') }}</textarea>
    </div>

    <!-- DETAIL GEJALA -->
    <div class="border-t border-slate-200 pt-6">

        <h3 class="text-lg font-bold text-slate-800 mb-2">
            Gejala dan Nilai CF Pakar
        </h3>

        <p class="text-sm text-slate-500 mb-5">
            Tentukan gejala yang digunakan dalam aturan
            beserta nilai keyakinan pakar.
        </p>

        <div id="detail-container" class="space-y-4">

            @foreach($detailForm as $index => $detail)
                <div class="detail-row bg-emerald-50
                            border border-emerald-100
                            rounded-xl p-5">

                    <div class="grid md:grid-cols-12 gap-4 items-end">

                        <div class="md:col-span-7">
                            <label class="block text-sm font-semibold mb-2">
                                Pilih Gejala
                            </label>

                            <select name="details[{{ $index }}][gejala_id]"
                                    required
                                    class="w-full border border-slate-300
                                           rounded-lg px-3 py-3 bg-white">

                                <option value="">-- Pilih Gejala --</option>

                                @foreach($gejalas as $gejala)
                                    <option value="{{ $gejala->id }}"
                                        @selected(($detail['gejala_id'] ?? '') == $gejala->id)>
                                        {{ $gejala->kode_gejala }}
                                        - {{ $gejala->nama_gejala }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="md:col-span-3">
                            <label class="block text-sm font-semibold mb-2">
                                CF Pakar
                            </label>

                            <input type="number"
                                   name="details[{{ $index }}][cf_pakar]"
                                   value="{{ $detail['cf_pakar'] ?? '' }}"
                                   min="0"
                                   max="1"
                                   step="0.0001"
                                   placeholder="0.9000"
                                   required
                                   class="w-full border border-slate-300
                                          rounded-lg px-3 py-3">
                        </div>

                        <div class="md:col-span-2">
                            <button type="button"
                                    onclick="hapusGejala(this)"
                                    class="w-full bg-red-50 hover:bg-red-100
                                           text-red-600 rounded-lg
                                           px-3 py-3 font-semibold">
                                Hapus
                            </button>
                        </div>

                    </div>
                </div>
            @endforeach

        </div>

        <button type="button"
                onclick="tambahGejala()"
                class="mt-5 bg-emerald-100 hover:bg-emerald-200
                       text-emerald-800 font-semibold
                       px-5 py-3 rounded-lg transition">
            + Tambah Gejala
        </button>

        <p class="text-xs text-slate-500 mt-3">
            Nilai CF Pakar menggunakan rentang 0 sampai 1
            untuk bobot keyakinan positif.
        </p>

        @error('details')
            <p class="text-red-600 text-sm mt-2">
                {{ $message }}
            </p>
        @enderror

        @error('details.*.gejala_id')
            <p class="text-red-600 text-sm mt-2">
                {{ $message }}
            </p>
        @enderror

        @error('details.*.cf_pakar')
            <p class="text-red-600 text-sm mt-2">
                {{ $message }}
            </p>
        @enderror
    </div>

    <!-- STATUS -->
    <div class="flex items-center gap-3">
    <input
        type="checkbox"
        id="is_active"
        name="is_active"
        value="1"
        @checked(old('is_active', $aturan->is_active ?? true))
        class="w-5 h-5 accent-emerald-600"
    >

    <label for="is_active" class="font-medium text-slate-700">
        Aturan Aktif
    </label>
    </div>  

    <!-- TOMBOL -->
    <div class="border-t border-slate-200 pt-6
                flex flex-wrap gap-3">

        <button type="submit"
                class="bg-emerald-600 hover:bg-emerald-700
                       text-white font-semibold
                       px-6 py-3 rounded-lg transition">

            {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Aturan' }}

        </button>

        <a href="{{ route('admin.aturan.index') }}"
           class="bg-slate-100 hover:bg-slate-200
                  text-slate-700 font-semibold
                  px-6 py-3 rounded-lg transition">
            Batal
        </a>
    </div>

</div>

<script>
let detailIndex = {{ count($detailForm) }};

function tambahGejala() {
    const container = document.getElementById('detail-container');
    const template = container.querySelector('.detail-row');
    const clone = template.cloneNode(true);

    clone.querySelectorAll('input, select').forEach((element) => {
        element.name = element.name.replace(
            /details\[\d+\]/,
            `details[${detailIndex}]`
        );

        element.value = '';
    });

    container.appendChild(clone);
    detailIndex++;
}

function hapusGejala(button) {
    const container = document.getElementById('detail-container');
    const rows = container.querySelectorAll('.detail-row');

    if (rows.length <= 1) {
        alert('Minimal satu gejala harus tersedia.');
        return;
    }

    button.closest('.detail-row').remove();
}
</script>
