<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Peserta - Manajemen Ujian BNSP</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body class="bg-linear-to-br from-blue-50 via-indigo-50 to-purple-50 font-[Poppins]">
    <div class="min-h-screen flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-2xl">
            <!-- Header Section -->
            <div class="text-center mb-10">
                <div
                    class="inline-flex items-center justify-center w-16 h-16 bg-linear-to-br from-blue-500 to-indigo-600 rounded-2xl shadow-lg mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z">
                        </path>
                    </svg>
                </div>
                <h1 class="text-4xl font-bold text-gray-900 mb-3">Pendaftaran Peserta</h1>
                <p class="text-lg text-gray-600">Bergabunglah dengan program pelatihan BNSP kami</p>
            </div>

            <!-- Form Card -->
            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
                <!-- Error Messages -->
                @if ($errors->any())
                    <div class="bg-red-50 border-l-4 border-red-500 p-6">
                        <div class="flex">
                            <div class="shrink-0">
                                <svg class="h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-sm font-medium text-red-800">Terjadi kesalahan</h3>
                                <ul class="mt-2 list-disc list-inside text-sm text-red-700">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('pendaftaran.store') }}" class="p-8 space-y-6">
                    @csrf
                    @auth
                        <div class="rounded-xl bg-blue-50 p-4 text-sm text-blue-800">Anda login sebagai <strong>{{ auth()->user()->name }}</strong>. Lengkapi pilihan Uji Kompetensi untuk mendaftar dengan akun ini.</div>
                    @endauth

                    @guest
                    <!-- Section 1: Data Pribadi -->
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                            <span
                                class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 text-blue-600 font-semibold mr-3">1</span>
                            Data Pribadi
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Nama Lengkap -->
                            <div class="md:col-span-2">
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap
                                    <span class="text-red-500">*</span></label>
                                <input type="text" name="name" id="name" value="{{ old('name') }}"
                                    placeholder="Masukkan nama lengkap Anda"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                    required>
                            </div>

                            <!-- Email -->
                            <div class="md:col-span-2">
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email <span
                                        class="text-red-500">*</span></label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}"
                                    placeholder="Masukkan email Anda"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                    required>
                            </div>

                            <!-- Password -->
                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password
                                    <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <input type="password" name="password" id="password"
                                        placeholder="Minimal 3 karakter"
                                        class="w-full px-4 py-3 pr-12 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                        required>
                                    <button type="button" data-toggle-password data-target="password"
                                        aria-label="Tampilkan password" aria-pressed="false"
                                        class="absolute inset-y-0 right-0 px-3 text-gray-500 hover:text-gray-700 focus:outline-none">
                                        <svg data-icon="show" class="h-5 w-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.269 2.943 9.542 7-1.273 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                            </path>
                                        </svg>
                                        <svg data-icon="hide" class="hidden h-5 w-5" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.956 9.956 0 012.493-4.205M6.223 6.223A9.953 9.953 0 0112 5c4.478 0 8.269 2.943 9.542 7a9.964 9.964 0 01-4.132 5.411M15 12a3 3 0 00-4.03-2.823M9.88 9.88A3 3 0 0014.12 14.12M3 3l18 18">
                                            </path>
                                        </svg>
                                        <span data-label class="sr-only">Tampilkan</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Konfirmasi Password -->
                            <div>
                                <label for="password_confirmation"
                                    class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password <span
                                        class="text-red-500">*</span></label>
                                <div class="relative">
                                    <input type="password" name="password_confirmation" id="password_confirmation"
                                        placeholder="Ulangi password Anda"
                                        class="w-full px-4 py-3 pr-12 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                        required>
                                    <button type="button" data-toggle-password data-target="password_confirmation"
                                        aria-label="Tampilkan konfirmasi password" aria-pressed="false"
                                        class="absolute inset-y-0 right-0 px-3 text-gray-500 hover:text-gray-700 focus:outline-none">
                                        <svg data-icon="show" class="h-5 w-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.269 2.943 9.542 7-1.273 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                            </path>
                                        </svg>
                                        <svg data-icon="hide" class="hidden h-5 w-5" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.956 9.956 0 012.493-4.205M6.223 6.223A9.953 9.953 0 0112 5c4.478 0 8.269 2.943 9.542 7a9.964 9.964 0 01-4.132 5.411M15 12a3 3 0 00-4.03-2.823M9.88 9.88A3 3 0 0014.12 14.12M3 3l18 18">
                                            </path>
                                        </svg>
                                        <span data-label class="sr-only">Tampilkan</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Jenis Kelamin -->
                            <div>
                                <label for="jenis_kelamin" class="block text-sm font-medium text-gray-700 mb-2">Jenis
                                    Kelamin <span class="text-red-500">*</span></label>
                                <select name="jenis_kelamin" id="jenis_kelamin"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white">
                                    <option value="">Pilih jenis kelamin</option>
                                    <option value="Laki-laki"
                                        {{ old('jenis_kelamin') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan"
                                        {{ old('jenis_kelamin') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>

                            <!-- Agama -->
                            <div>
                                <label for="agama" class="block text-sm font-medium text-gray-700 mb-2">Agama <span
                                        class="text-red-500">*</span></label>
                                <select name="agama" id="agama"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition bg-white">
                                    <option value="">Pilih agama</option>
                                    <option value="Islam" {{ old('agama') === 'Islam' ? 'selected' : '' }}>Islam
                                    </option>
                                    <option value="Kristen" {{ old('agama') === 'Kristen' ? 'selected' : '' }}>Kristen
                                    </option>
                                    <option value="Katholik" {{ old('agama') === 'Katholik' ? 'selected' : '' }}>
                                        Katholik</option>
                                    <option value="Hindu" {{ old('agama') === 'Hindu' ? 'selected' : '' }}>Hindu
                                    </option>
                                    <option value="Buddha" {{ old('agama') === 'Buddha' ? 'selected' : '' }}>Buddha
                                    </option>
                                    <option value="Konghucu" {{ old('agama') === 'Konghucu' ? 'selected' : '' }}>
                                        Konghucu</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Divider -->
                    <div class="border-t border-gray-200"></div>

                    <!-- Section 2: Data Kelahiran -->
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                            <span
                                class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 font-semibold mr-3">2</span>
                            Data Kelahiran
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Tempat Lahir -->
                            <div>
                                <label for="tempat_lahir" class="block text-sm font-medium text-gray-700 mb-2">Tempat
                                    Lahir <span class="text-red-500">*</span></label>
                                <input type="text" name="tempat_lahir" id="tempat_lahir"
                                    value="{{ old('tempat_lahir') }}" placeholder="Masukkan tempat lahir"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                            </div>

                            <!-- Tanggal Lahir -->
                            <div>
                                <label for="tanggal_lahir"
                                    class="block text-sm font-medium text-gray-700 mb-2">Tanggal Lahir <span
                                        class="text-red-500">*</span></label>
                                <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                                    value="{{ old('tanggal_lahir') }}"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition">
                            </div>

                            <!-- Golongan Darah -->
                            {{-- <div>
                                <label for="golongan_darah" class="block text-sm font-medium text-gray-700 mb-2">Golongan Darah</label>
                                <select
                                    name="golongan_darah"
                                    id="golongan_darah"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition bg-white">
                                    <option value="">Pilih golongan darah</option>
                                    <option value="A" {{ old('golongan_darah') === 'A' ? 'selected' : '' }}>A</option>
                                    <option value="B" {{ old('golongan_darah') === 'B' ? 'selected' : '' }}>B</option>
                                    <option value="AB" {{ old('golongan_darah') === 'AB' ? 'selected' : '' }}>AB</option>
                                    <option value="O" {{ old('golongan_darah') === 'O' ? 'selected' : '' }}>O</option>
                                </select>
                            </div> --}}
                        </div>
                    </div>

                    <!-- Divider -->
                    <div class="border-t border-gray-200"></div>

                    <!-- Section 3: Data Identitas & Kontak -->
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                            <span
                                class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-purple-100 text-purple-600 font-semibold mr-3">3</span>
                            Identitas & Kontak
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- NISN -->
                            <div>
                                <label for="nisn" class="block text-sm font-medium text-gray-700 mb-2">NISN <span
                                        class="text-red-500">*</span></label>
                                <input type="text" name="nisn" id="nisn" value="{{ old('nisn') }}"
                                    placeholder="Masukkan NISN Anda"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition">
                            </div>

                            <!-- No. HP -->
                            <div>
                                <label for="no_hp" class="block text-sm font-medium text-gray-700 mb-2">Nomor HP
                                    <span class="text-red-500">*</span></label>
                                <input type="text" name="no_hp" id="no_hp" value="{{ old('no_hp') }}"
                                    placeholder="Masukkan nomor HP Anda"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition">
                            </div>

                            <!-- Alamat -->
                            {{-- <div class="md:col-span-2">
                                <label for="alamat" class="block text-sm font-medium text-gray-700 mb-2">Alamat Lengkap <span class="text-red-500">*</span></label>
                                <textarea
                                    name="alamat"
                                    id="alamat"
                                    rows="3"
                                    placeholder="Masukkan alamat lengkap Anda"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition resize-none">{{ old('alamat') }}</textarea>
                            </div> --}}
                        </div>
                    </div>

                    <!-- Divider -->
                    <div class="border-t border-gray-200"></div>

                    @endguest

                    <!-- Section 4: Ujikompetensi dan Instansi -->
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                            <span
                                class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-green-100 text-green-600 font-semibold mr-3">4</span>
                            Ujikompetensi
                        </h2>

                        <div class="grid grid-cols-1 gap-6">
                            <!-- Ujikompetensi -->
                            <div>
                                <label for="uji_kompetensi_id"
                                    class="block text-sm font-medium text-gray-700 mb-2">Pilih Ujikompetensi <span
                                        class="text-red-500">*</span></label>
                                <select name="uji_kompetensi_id" id="uji_kompetensi_id"
                                    class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition bg-white"
                                    required>
                                    <option value="">Pilih ujikompetensi</option>
                                    @foreach ($ujiKompetensis as $uji)
                                        <option value="{{ $uji->id }}"
                                            {{ old('uji_kompetensi_id') == $uji->id ? 'selected' : '' }}>
                                            {{ $uji->skema }} - {{ $uji->instansi->nama_instansi }}
                                            ({{ \Carbon\Carbon::parse($uji->waktu_uji)->format('d M Y') }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Divider -->
                        <div class="border-t border-gray-200 my-5"></div>

                        <!-- Form Actions -->
                        <div class="flex gap-4">
                            <a href="{{ route('welcome') }}"
                                class="flex-1 px-6 py-3 rounded-lg border-2 border-gray-300 text-gray-700 font-semibold hover:bg-gray-50 transition text-center">
                                Batal
                            </a>
                            <button type="submit" id="submitBtn"
                                class="flex-1 px-6 py-3 rounded-lg bg-linear-to-r from-blue-500 to-indigo-600 text-white font-semibold hover:shadow-lg hover:scale-[1.02] transition flex items-center justify-center gap-2">
                                <svg id="loadingSpinner" class="hidden animate-spin h-5 w-5 text-white"
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10"
                                        stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                </svg>
                                <span id="submitText">Daftar Sekarang</span>
                            </button>
                        </div>
                </form>
                <!-- Footer Info -->
                @guest
                    <div class="text-center mt-8 text-gray-600">
                        <p>Sudah memiliki akun? <a href="{{ url('dashboard-ujikom/login') }}" class="text-blue-600 font-semibold hover:underline">Login di sini</a></p>
                    </div>
                @endguest
            </div>


        </div>
    </div>
    <script>
        document.querySelectorAll('[data-toggle-password]').forEach(function(button) {
            button.addEventListener('click', function() {
                const targetId = button.getAttribute('data-target');
                const input = document.getElementById(targetId);

                if (!input) {
                    return;
                }

                const isPasswordType = input.type === 'password';
                input.type = isPasswordType ? 'text' : 'password';

                button.setAttribute('aria-pressed', String(isPasswordType));

                const showIcon = button.querySelector('[data-icon="show"]');
                const hideIcon = button.querySelector('[data-icon="hide"]');
                const label = button.querySelector('[data-label]');

                if (showIcon && hideIcon) {
                    showIcon.classList.toggle('hidden', isPasswordType);
                    hideIcon.classList.toggle('hidden', !isPasswordType);
                }

                if (label) {
                    label.textContent = isPasswordType ? 'Sembunyikan' : 'Tampilkan';
                }
            });
        });

        const registrationForm = document.querySelector('form');
        const draftKey = 'pendaftaran-peserta-draft';
        const draftFields = Array.from(registrationForm.querySelectorAll('input[name], select[name], textarea[name]'))
            .filter(function(field) {
                return !['password', 'password_confirmation', 'hidden', 'submit', 'button'].includes(field.type);
            });

        try {
            const savedDraft = JSON.parse(localStorage.getItem(draftKey) || '{}');
            draftFields.forEach(function(field) {
                // Prioritaskan old() dari Laravel setelah validasi gagal.
                if (field.value === '' && Object.prototype.hasOwnProperty.call(savedDraft, field.name)) {
                    field.value = savedDraft[field.name];
                }
            });
        } catch (error) {
            localStorage.removeItem(draftKey);
        }

        function saveDraft() {
            const draft = {};
            draftFields.forEach(function(field) {
                draft[field.name] = field.value;
            });
            localStorage.setItem(draftKey, JSON.stringify(draft));
        }

        draftFields.forEach(function(field) {
            field.addEventListener('input', saveDraft);
            field.addEventListener('change', saveDraft);
        });

        registrationForm.addEventListener('submit', function() {
            const btn = document.getElementById('submitBtn');
            const spinner = document.getElementById('loadingSpinner');
            const text = document.getElementById('submitText');

            btn.disabled = true;
            btn.classList.remove('hover:shadow-lg', 'hover:scale-[1.02]');
            btn.classList.add('opacity-75', 'cursor-not-allowed');
            spinner.classList.remove('hidden');
            text.textContent = 'Memproses...';
        });
    </script>
</body>

</html>
