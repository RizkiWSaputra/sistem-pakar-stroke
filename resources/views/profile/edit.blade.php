@extends(
    auth()->user()->role === 'admin'
        ? 'layouts.admin'
        : 'layouts.user'
)

@section('title', 'Pengaturan Profil - Sistem Pakar Stroke')

@section('content')
<div class="space-y-7">

    {{-- HEADER --}}
    <div>
        <p class="mb-2 text-sm font-medium text-emerald-700">
            Akun / Pengaturan Profil
        </p>

        <h1 class="text-3xl font-bold text-slate-800">
            Pengaturan Profil
        </h1>

        <p class="mt-2 text-slate-600">
            Kelola informasi pribadi dan keamanan akun Anda.
        </p>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('status') === 'profile-updated')
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800">
            Profil berhasil diperbarui.
        </div>
    @endif

    @if(session('status') === 'password-updated')
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800">
            Password berhasil diperbarui.
        </div>
    @endif

    {{-- FORM PROFIL --}}
    <section id="informasi-akun"
             class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-sm md:p-8">

        <h2 class="text-xl font-bold text-slate-800">
            Informasi Profil
        </h2>

        <p class="mt-2 text-sm text-slate-500">
            Perbarui foto profil, nama, nomor handphone, dan alamat email.
        </p>

        <form id="profile-form"
              method="POST"
              action="{{ route('profile.update') }}"
              enctype="multipart/form-data"
              class="mt-7 space-y-6">

            @csrf
            @method('PATCH')

            {{-- FOTO PROFIL --}}
            <div class="rounded-2xl bg-emerald-50 p-6">

                <div class="flex flex-col items-center gap-4">

                    <div id="avatar-preview"
                         class="flex h-28 w-28 items-center justify-center
                                overflow-hidden rounded-full bg-emerald-600
                                text-4xl font-bold text-white
                                ring-4 ring-white shadow-md">

                        @if($user->profile_photo)
                            <img src="{{ asset('storage/' . $user->profile_photo) }}"
                                 alt="Foto profil"
                                 class="h-full w-full object-cover">
                        @else
                            {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                        @endif
                    </div>

                    <div class="text-center">
                        <h3 class="font-semibold text-slate-800">
                            Foto Profil
                        </h3>
                        <p class="mt-1 text-xs text-slate-500">
                            JPG, PNG, WEBP. Maksimal 2 MB.
                        </p>
                    </div>

                    <input type="file"
                           id="photo-picker"
                           accept="image/jpeg,image/png,image/webp"
                           class="hidden">

                    <input type="file"
                           id="profile_photo"
                           name="profile_photo"
                           accept="image/jpeg"
                           class="hidden">

                    <input type="hidden"
                           id="remove_photo"
                           name="remove_photo"
                           value="0">

                    <div class="flex flex-wrap justify-center gap-3">

                        <button type="button"
                                id="choose-photo"
                                class="inline-flex items-center gap-2
                                       rounded-xl bg-emerald-600 px-5 py-3
                                       text-sm font-semibold text-white
                                       transition hover:bg-emerald-700">

                            <svg width="18" height="18"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="2">
                                <path d="M12 5v14M5 12h14"/>
                            </svg>

                            Pilih Foto
                        </button>

                        <button type="button"
                                id="remove-photo-button"
                                class="rounded-xl border border-red-200
                                       bg-white px-5 py-3 text-sm
                                       font-semibold text-red-600
                                       transition hover:bg-red-50">
                            Hapus Foto
                        </button>

                    </div>

                    <p id="photo-status"
                       role="status"
                       class="text-center text-xs text-slate-500">
                        Foto yang dipilih akan dipotong sebelum disimpan.
                    </p>

                    @error('profile_photo')
                        <p class="text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>
            </div>

            {{-- NAMA --}}
            <div>
                <label for="name"
                       class="mb-2 block text-sm font-semibold text-slate-700">
                    Nama Lengkap
                </label>

                <input id="name"
                       name="name"
                       type="text"
                       required
                       maxlength="255"
                       value="{{ old('name', $user->name) }}"
                       class="w-full rounded-xl border border-slate-200
                              px-4 py-3 focus:border-emerald-500
                              focus:ring-emerald-500">

                @error('name')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- NOMOR HANDPHONE --}}
            <div>
                <label for="phone"
                       class="mb-2 block text-sm font-semibold text-slate-700">
                    Nomor Handphone
                </label>

                <input id="phone"
                       name="phone"
                       type="tel"
                       inputmode="tel"
                       autocomplete="tel"
                       placeholder="Contoh: 081234567890"
                       value="{{ old('phone', $user->phone) }}"
                       class="w-full rounded-xl border border-slate-200
                              px-4 py-3 focus:border-emerald-500
                              focus:ring-emerald-500">

                @error('phone')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- EMAIL --}}
            <div>
                <label for="email"
                       class="mb-2 block text-sm font-semibold text-slate-700">
                    Alamat Email
                </label>

                <input id="email"
                       name="email"
                       type="email"
                       required
                       autocomplete="email"
                       value="{{ old('email', $user->email) }}"
                       class="w-full rounded-xl border border-slate-200
                              px-4 py-3 focus:border-emerald-500
                              focus:ring-emerald-500">

                @error('email')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- INFORMASI AKUN --}}
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-sm text-slate-500">Tanggal Bergabung</p>
                    <p class="mt-2 font-bold text-slate-800">
                        {{ $user->created_at?->format('d/m/Y') ?? '-' }}
                    </p>
                </div>

            </div>

            <div class="flex justify-end">
                <button type="submit"
                        class="rounded-xl bg-emerald-600 px-6 py-3
                               font-semibold text-white
                               transition hover:bg-emerald-700">
                    Simpan Perubahan Profil
                </button>
            </div>

        </form>
    </section>

    {{-- UBAH PASSWORD --}}
    <section id="ubah-password"
             class="rounded-2xl border border-emerald-100
                    bg-white p-6 shadow-sm md:p-8">

        <h2 class="text-xl font-bold text-slate-800">
            Ubah Password
        </h2>

        <p class="mt-2 text-sm text-slate-500">
            Gunakan password yang kuat dan tidak digunakan pada akun lain.
        </p>

        <form method="POST"
              action="{{ route('password.update') }}"
              class="mt-7 space-y-5">

            @csrf
            @method('PUT')

            <div>
                <label for="current_password"
                       class="mb-2 block text-sm font-semibold text-slate-700">
                    Password Saat Ini
                </label>

                <input id="current_password"
                       name="current_password"
                       type="password"
                       required
                       autocomplete="current-password"
                       class="w-full rounded-xl border border-slate-200
                              px-4 py-3 focus:border-emerald-500
                              focus:ring-emerald-500">

                @error('current_password', 'updatePassword')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password"
                       class="mb-2 block text-sm font-semibold text-slate-700">
                    Password Baru
                </label>

                <input id="password"
                       name="password"
                       type="password"
                       required
                       autocomplete="new-password"
                       class="w-full rounded-xl border border-slate-200
                              px-4 py-3 focus:border-emerald-500
                              focus:ring-emerald-500">

                @error('password', 'updatePassword')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation"
                       class="mb-2 block text-sm font-semibold text-slate-700">
                    Konfirmasi Password Baru
                </label>

                <input id="password_confirmation"
                       name="password_confirmation"
                       type="password"
                       required
                       autocomplete="new-password"
                       class="w-full rounded-xl border border-slate-200
                              px-4 py-3 focus:border-emerald-500
                              focus:ring-emerald-500">
            </div>

            <div class="flex justify-end">
                <button type="submit"
                        class="rounded-xl bg-emerald-600 px-6 py-3
                               font-semibold text-white
                               transition hover:bg-emerald-700">
                    Perbarui Password
                </button>
            </div>

        </form>
    </section>

    {{-- KEMBALI KE DASHBOARD SESUAI ROLE --}}
    @php
        $dashboardRoute = auth()->user()->role === 'admin'
            ? 'admin.dashboard'
            : 'user.dashboard';
    @endphp

    <a href="{{ route($dashboardRoute) }}"
    class="inline-flex items-center gap-2 rounded-xl
            border border-slate-200 bg-white px-5 py-3
            font-semibold text-slate-700
            transition hover:bg-emerald-50">
        &larr; Kembali ke Dashboard
    </a>

{{-- ============================================== --}}
{{-- MODAL CROP FOTO PROFIL --}}
{{-- ============================================== --}}

<div id="crop-modal"
     role="dialog"
     aria-modal="true"
     aria-labelledby="crop-title"
     class="fixed inset-0 z-100 hidden items-center
            justify-center bg-slate-950/70 p-4">

    <div class="flex max-h-[95vh] w-full max-w-xl
                flex-col overflow-hidden rounded-2xl
                bg-white shadow-2xl">

        {{-- HEADER MODAL --}}
        <div class="flex items-center justify-between
                    border-b border-slate-100 px-6 py-4">

            <div>
                <h2 id="crop-title"
                    class="text-xl font-bold text-slate-800">
                    Potong Foto Profil
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    Geser dan perbesar foto untuk memilih area.
                </p>
            </div>

            <button type="button"
                    id="crop-close"
                    aria-label="Tutup pemotongan foto"
                    class="rounded-lg px-3 py-2 text-xl
                           text-slate-500 hover:bg-slate-100">
                &times;
            </button>

        </div>

        {{-- AREA GAMBAR --}}
        <div class="min-h-0 overflow-y-auto p-5">

            <div class="h-72 overflow-hidden rounded-xl
                        bg-slate-900 sm:h-80">

                <img id="crop-image"
                     alt="Gambar yang akan dipotong"
                     class="block max-w-full">
            </div>

            {{-- ZOOM --}}
            <div class="mt-5 flex items-center justify-center gap-3">

                <button type="button"
                        id="zoom-out"
                        class="rounded-xl border border-slate-200
                               px-5 py-2 font-bold text-slate-700
                               hover:bg-slate-50">
                    −
                </button>

                <span class="text-sm font-medium text-slate-600">
                    Perbesar / Perkecil
                </span>

                <button type="button"
                        id="zoom-in"
                        class="rounded-xl border border-slate-200
                               px-5 py-2 font-bold text-slate-700
                               hover:bg-slate-50">
                    +
                </button>

            </div>

            <p class="mt-3 text-center text-xs text-slate-500">
                Area persegi akan menjadi foto profil berbentuk lingkaran.
            </p>

        </div>

        {{-- FOOTER MODAL --}}
        <div class="flex justify-end gap-3
                    border-t border-slate-100 p-5">

            <button type="button"
                    id="crop-cancel"
                    class="rounded-xl border border-slate-200
                           px-5 py-3 font-semibold text-slate-700
                           hover:bg-slate-50">
                Batal
            </button>

            <button type="button"
                    id="crop-apply"
                    class="rounded-xl bg-emerald-600
                           px-5 py-3 font-semibold text-white
                           hover:bg-emerald-700">
                Terapkan Crop
            </button>

        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const picker = document.getElementById('photo-picker');
    const photoInput = document.getElementById('profile_photo');
    const chooseButton = document.getElementById('choose-photo');
    const removeButton = document.getElementById('remove-photo-button');
    const removeInput = document.getElementById('remove_photo');

    const modal = document.getElementById('crop-modal');
    const cropImage = document.getElementById('crop-image');
    const avatarPreview = document.getElementById('avatar-preview');
    const status = document.getElementById('photo-status');

    const applyButton = document.getElementById('crop-apply');
    const cancelButton = document.getElementById('crop-cancel');
    const closeButton = document.getElementById('crop-close');

    const zoomIn = document.getElementById('zoom-in');
    const zoomOut = document.getElementById('zoom-out');

    const userInitial = @json(strtoupper(mb_substr($user->name, 0, 1)));

    let cropper = null;
    let objectUrl = null;
    let previewUrl = null;

    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');

        document.body.style.overflow = '';

        if (cropper) {
            cropper.destroy();
            cropper = null;
        }

        if (objectUrl) {
            URL.revokeObjectURL(objectUrl);
            objectUrl = null;
        }

        cropImage.removeAttribute('src');
        picker.value = '';
        chooseButton.focus();
    }

    function showPreview(url) {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }

        previewUrl = url;

        avatarPreview.innerHTML = '';

        const image = document.createElement('img');
        image.src = url;
        image.alt = 'Pratinjau foto profil';
        image.className = 'h-full w-full object-cover';

        avatarPreview.appendChild(image);
    }

    chooseButton.addEventListener('click', function () {
        if (typeof window.Cropper === 'undefined') {
            alert('Cropper.js belum dimuat. Periksa npm dan Vite.');
            return;
        }

        picker.click();
    });

    picker.addEventListener('change', function () {
        const file = picker.files[0];

        if (!file) return;

        const accepted = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!accepted.includes(file.type)) {
            alert('Pilih gambar JPG, PNG, atau WEBP.');
            picker.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2 MB.');
            picker.value = '';
            return;
        }

        objectUrl = URL.createObjectURL(file);

        modal.classList.remove('hidden');
        modal.classList.add('flex');

        document.body.style.overflow = 'hidden';

        cropImage.onload = function () {
            if (cropper) {
                cropper.destroy();
            }

            cropper = new window.Cropper(cropImage, {
                aspectRatio: 1,
                viewMode: 1,
                dragMode: 'move',
                autoCropArea: 0.85,
                background: false,
                responsive: true,
                movable: true,
                zoomable: true,
                scalable: false,
                rotatable: false,
                cropBoxMovable: false,
                cropBoxResizable: false,
                toggleDragModeOnDblclick: false
            });
        };

        cropImage.onerror = function () {
            alert('Gambar tidak dapat dibuka.');
            closeModal();
        };

        cropImage.src = objectUrl;
    });

    zoomIn.addEventListener('click', function () {
        if (cropper) cropper.zoom(0.1);
    });

    zoomOut.addEventListener('click', function () {
        if (cropper) cropper.zoom(-0.1);
    });

    cancelButton.addEventListener('click', closeModal);
    closeButton.addEventListener('click', closeModal);

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' &&
            !modal.classList.contains('hidden')) {
            closeModal();
        }
    });

    applyButton.addEventListener('click', function () {
        if (!cropper) return;

        const canvas = cropper.getCroppedCanvas({
            width: 512,
            height: 512,
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high',
            fillColor: '#ffffff'
        });

        if (!canvas) {
            alert('Gagal memotong foto.');
            return;
        }

        applyButton.disabled = true;
        applyButton.textContent = 'Memproses...';

        canvas.toBlob(function (blob) {
            applyButton.disabled = false;
            applyButton.textContent = 'Terapkan Crop';

            if (!blob) {
                alert('Gagal memproses gambar.');
                return;
            }

            if (blob.size > 2 * 1024 * 1024) {
                alert('Hasil crop terlalu besar. Gunakan foto lain.');
                return;
            }

            const file = new File(
                [blob],
                'foto-profil.jpg',
                { type: 'image/jpeg' }
            );

            const transfer = new DataTransfer();
            transfer.items.add(file);

            photoInput.files = transfer.files;
            removeInput.value = '0';

            showPreview(URL.createObjectURL(blob));

            status.textContent =
                'Foto berhasil dipotong. Klik Simpan Perubahan Profil untuk menyimpan.';

            status.classList.add('text-emerald-700');

            closeModal();

        }, 'image/jpeg', 0.9);
    });

    removeButton.addEventListener('click', function () {
        photoInput.value = '';
        removeInput.value = '1';

        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        avatarPreview.innerHTML = '';
        avatarPreview.textContent = userInitial;

        status.textContent =
            'Foto akan dihapus setelah Simpan Perubahan Profil diklik.';
    });

});
</script>
@endpush
