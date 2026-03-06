<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Kunjungan - PT KAYABA</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    @vite('resources/css/app.css')
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
        }

        .input-field {
            transition: all 0.3s ease;
        }

        .input-field:focus {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(220, 38, 38, 0.1);
        }

        .gradient-bg {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 50%, #991b1b 100%);
        }

        .floating-label {
            transition: all 0.2s ease;
        }
    </style>
</head>

<body class="gradient-bg min-h-screen flex items-center justify-center p-4 font-[Inter]">

    <div class="relative z-10 w-full max-w-2xl my-6">
        {{-- Main Card --}}
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">

            {{-- Red accent bar --}}
            <div class="h-1.5 bg-red-600"></div>

            {{-- Header --}}
            <header class="px-8 pt-7 pb-5 text-center border-b border-gray-100">
                <img class="h-14 w-auto mx-auto mb-3" src="{{ asset('image/kayaba-logo.png') }}" alt="Kayaba Logo">
                <h1 class="text-2xl font-bold text-gray-900">Form Kunjungan</h1>
                <span
                    class="mt-2.5 inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-sm font-medium bg-red-50 text-red-600 border border-red-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    Visitor
                </span>
            </header>

            {{-- Form --}}
            <section class="px-8 py-6">
                <form action="{{ route('form.store-visitor') }}" method="POST" class="space-y-4" id="visitorForm">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ auth()->user()->id ?? '' }}">

                    {{-- Row 1: Nama & Email --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                                Nama Lengkap <span class="text-red-400">*</span>
                            </label>
                            <input type="text" name="name_tamu" required
                                class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-800 placeholder-gray-400 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-red-500/40 focus:border-red-500 focus:bg-white focus:shadow-sm"
                                placeholder="Masukkan nama lengkap Anda">
                            @error('nama_tamu')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                                Email <span class="text-red-400">*</span>
                            </label>
                            <input type="email" name="email" required
                                class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-800 placeholder-gray-400 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-red-500/40 focus:border-red-500 focus:bg-white focus:shadow-sm"
                                placeholder="Masukkan email Anda">
                            @error('email')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Row 2: Alamat --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                                Alamat Perusahaan <span class="text-red-400">*</span>
                            </label>
                            <input type="text" name="Alamat" required
                                class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-800 placeholder-gray-400 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-red-500/40 focus:border-red-500 focus:bg-white focus:shadow-sm"
                                placeholder="Masukkan alamat perusahaan Anda">
                            @error('Alamat')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                                No. Telepon <span class="text-red-400">*</span>
                            </label>
                            <input type="tel" name="no_telp" required
                                class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-800 placeholder-gray-400 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-red-500/40 focus:border-red-500 focus:bg-white focus:shadow-sm"
                                placeholder="08xxxxxxxxxx">
                            @error('no_telp')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Row 3: Telepon & Yang Ditemui --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                                Yang Ditemui <span class="text-red-400">*</span>
                            </label>
                            <input type="text" name="user_meeting" required
                                class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-800 placeholder-gray-400 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-red-500/40 focus:border-red-500 focus:bg-white focus:shadow-sm"
                                placeholder="Nama orang yang ditemui">
                            @error('user_meeting')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                                No. Telepon Yang ditemuai<span class="text-red-400">*</span>
                            </label>
                            <input type="tel" name="no_telp_user" required
                                class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-800 placeholder-gray-400 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-red-500/40 focus:border-red-500 focus:bg-white focus:shadow-sm"
                                placeholder="08xxxxxxxxxx">
                            @error('no_telp_user')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                            Institution <span class="text-red-400">*</span>
                        </label>
                        <input type="text" name="institution" required
                            class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-800 placeholder-gray-400 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-red-500/40 focus:border-red-500 focus:bg-white focus:shadow-sm"
                            placeholder="Institution">
                        @error('institution')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="relative">
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                            Institution <span class="text-red-400">*</span>
                        </label>

                        {{-- Hidden input untuk submit form --}}
                        <input type="hidden" name="institution" id="institutionValue" value="{{ old('institution') }}">

                        {{-- Search Input (tampilan) --}}
                        <div class="relative">
                            <input type="text" id="institutionSearch" autocomplete="off" required name="dept"
                                placeholder="-- Cari Department --" value="{{ old('institution') }}"
                                class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-800 placeholder-gray-400 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-red-500/40 focus:border-red-500 focus:bg-white focus:shadow-sm cursor-pointer">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7" />
                                </svg>
                            </span>
                        </div>

                        {{-- Dropdown List --}}
                        <div id="institutionDropdown"
                            class="hidden absolute z-50 w-full mt-1 bg-white border border-gray-200 rounded-xl shadow-lg max-h-56 overflow-y-auto">
                            <ul id="institutionList" class="py-1 text-sm text-gray-800">
                                @foreach ($dept as $dapeter)
                                    <li class="institution-option px-4 py-2.5 hover:bg-red-50 hover:text-red-600 cursor-pointer transition-colors duration-150"
                                        data-value="{{ $dapeter->department }}">
                                        {{ $dapeter->department }}
                                    </li>
                                @endforeach
                            </ul>
                            <p id="institutionNoResult" class="hidden px-4 py-2.5 text-gray-400 text-sm">
                                Department tidak ditemukan
                            </p>
                        </div>

                        @error('institution')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>



                    {{-- Vehicle Section --}}
                    <div class="space-y-3">
                        <div class="flex items-center gap-2">
                            <div class="w-1 h-5 bg-red-600 rounded-full"></div>
                            <h3 class="text-sm font-semibold text-gray-700">Informasi Kendaraan</h3>
                        </div>

                        <div class="bg-gray-50 p-4 rounded-xl border border-gray-200">
                            <label class="block text-sm font-medium text-gray-700 mb-3">
                                Apakah Anda membawa kendaraan? <span class="text-red-400">*</span>
                            </label>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                {{-- Option: Ya --}}
                                <label class="relative cursor-pointer group">
                                    <input type="radio" name="vehicle_option" id="vehicleYes" value="yes"
                                        class="peer absolute opacity-0 w-0 h-0" checked>
                                    <div
                                        class="p-3 rounded-xl border-2 border-gray-200 bg-white flex items-center transition-all duration-200 peer-checked:border-red-500 peer-checked:bg-red-50 group-hover:border-red-300 group-hover:bg-red-50/50">
                                        <div
                                            class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-3 shrink-0">
                                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4-4m-4 4l4 4"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-800 text-sm">Ya, membawa kendaraan</p>
                                            <p class="text-xs text-gray-500">Isi nomor polisi kendaraan Anda</p>
                                        </div>
                                    </div>
                                </label>

                                {{-- Option: Tidak --}}
                                <label class="relative cursor-pointer group">
                                    <input type="radio" name="vehicle_option" id="vehicleNo" value="no"
                                        class="peer absolute opacity-0 w-0 h-0">
                                    <div
                                        class="p-3 rounded-xl border-2 border-gray-200 bg-white flex items-center transition-all duration-200 peer-checked:border-red-500 peer-checked:bg-red-50 group-hover:border-red-300 group-hover:bg-red-50/50">
                                        <div
                                            class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center mr-3 shrink-0">
                                            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636">
                                                </path>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-800 text-sm">Tidak membawa kendaraan
                                            </p>
                                            <p class="text-xs text-gray-500">Anda datang tanpa kendaraan</p>
                                        </div>
                                    </div>
                                </label>
                            </div>

                            {{-- Police Number Input (shown when Yes) --}}
                            <div id="policeInputSection" class="mt-3 transition-all duration-300">
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <input type="text" name="no_police" id="no_police"
                                        class="w-full pl-11 pr-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-800 placeholder-gray-400 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-red-500/40 focus:border-red-500 focus:shadow-sm"
                                        placeholder="Masukkan nomor polisi (contoh: B 1234 XYZ)">
                                </div>
                                <p class="text-xs text-gray-400 mt-1.5 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Isi dengan nomor polisi kendaraan yang Anda bawa
                                </p>
                            </div>

                            {{-- No Vehicle Info (shown when No) --}}
                            <div id="noVehicleInfo" class="mt-4 hidden transition-all duration-300">
                                <div
                                    class="bg-gradient-to-br from-gray-50 to-gray-100 border border-gray-200 p-4 rounded-xl flex items-start gap-3">
                                    <div
                                        class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center shrink-0">
                                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                            </path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">Anda tidak membawa kendaraan
                                        </p>
                                        <p class="text-xs text-gray-500 mt-0.5">Silakan lanjutkan ke langkah
                                            berikutnya.
                                            Anda tidak perlu mengisi nomor polisi.</p>
                                    </div>
                                </div>
                                <input type="hidden" name="no_police" value="tidak membawa kendaraan">
                            </div>

                            @error('no_police')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Urusan --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                            Urusan <span class="text-red-400">*</span>
                        </label>
                        <textarea name="keperluan" rows="2" required
                            class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-800 placeholder-gray-400 resize-none transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-red-500/40 focus:border-red-500 focus:bg-white focus:shadow-sm"
                            placeholder="Urusan kunjungan"></textarea>
                        @error('keperluan')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Row 4: Jumlah & Tanggal --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                                Jumlah <span class="text-red-400">*</span>
                            </label>
                            <input name="jumlah_pengunjung" type="number" required
                                class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-800 placeholder-gray-400 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-red-500/40 focus:border-red-500 focus:bg-white focus:shadow-sm"
                                placeholder="Jumlah pengunjung">
                            @error('jumlah_pengunjung')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                                Tanggal Masuk <span class="text-red-400">*</span>
                            </label>
                            <input type="date" name="tanggal_masuk" required
                                class="w-full px-3.5 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-800 placeholder-gray-400 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-red-500/40 focus:border-red-500 focus:bg-white focus:shadow-sm"
                                placeholder="Tanggal masuk kunjungan">
                            @error('tanggal_masuk')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Confirmation --}}
                    <div class="p-4 bg-gray-50 rounded-xl border border-gray-200">
                        <div class="flex items-start gap-3">
                            <input type="checkbox" id="confirmationCheck" required name="penting"
                                class="mt-0.5 w-4 h-4 text-red-600 border-gray-300 rounded focus:ring-red-500 shrink-0 cursor-pointer accent-red-600">
                            <label for="confirmationCheck" class="text-sm text-gray-600 leading-relaxed cursor-pointer">
                                Saya menyatakan bahwa data yang saya isi adalah benar dan dapat
                                dipertanggungjawabkan. Saya menyetujui bahwa data ini akan disimpan
                                dan digunakan sesuai dengan kebijakan privasi perusahaan.
                            </label>
                        </div>

                        <div class="mt-3 flex items-center gap-2 p-3 bg-blue-50 border border-blue-100 rounded-lg">
                            <svg class="w-4 h-4 text-blue-500 shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="text-xs text-blue-600">
                                Data yang Anda berikan akan disimpan dalam sistem kami dan hanya akan
                                digunakan untuk keperluan administrasi kunjungan.
                            </span>
                        </div>
                    </div>

                    {{-- Submit Button --}}
                    <div class="pt-2">
                        <button type="submit" id="submitBtn"
                            class="w-full py-3.5 bg-gradient-to-r from-red-600 to-red-500 hover:from-red-700 hover:to-red-600 text-white font-semibold text-base rounded-xl shadow-lg shadow-red-500/25 hover:shadow-xl hover:shadow-red-500/30 transform hover:scale-[1.02] active:scale-[0.98] transition-all duration-200 flex items-center justify-center gap-2.5 cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Submit Kunjungan
                        </button>
                    </div>
                </form>

                {{-- Back Link --}}
                <div class="mt-5 text-center">
                    <a href="{{ route('welcome') }}"
                        class="inline-flex items-center gap-1.5 text-gray-400 hover:text-red-500 transition-colors duration-200 text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Kembali ke halaman sebelumnya
                    </a>
                </div>
            </section>
        </div>

        {{-- Copyright --}}
        <p class="text-center text-white/50 text-xs mt-5">&copy; {{ date('Y') }} PT KAYABA INDONESIA</p>
    </div>

    <script>
        (function () {
            const searchInput = document.getElementById('institutionSearch');
            const hiddenInput = document.getElementById('institutionValue');
            const dropdown = document.getElementById('institutionDropdown');
            const options = document.querySelectorAll('.institution-option');
            const noResult = document.getElementById('institutionNoResult');

            // Buka dropdown saat input di-klik atau di-focus
            searchInput.addEventListener('focus', () => dropdown.classList.remove('hidden'));
            searchInput.addEventListener('click', () => dropdown.classList.remove('hidden'));

            // Filter saat mengetik
            searchInput.addEventListener('input', function () {
                const keyword = this.value.toLowerCase();
                let found = 0;

                options.forEach(option => {
                    const match = option.dataset.value.toLowerCase().includes(keyword);
                    option.classList.toggle('hidden', !match);
                    if (match) found++;
                });

                noResult.classList.toggle('hidden', found > 0);
                hiddenInput.value = '';  // reset hidden value saat mengetik ulang
                dropdown.classList.remove('hidden');
            });

            // Pilih option
            options.forEach(option => {
                option.addEventListener('click', function () {
                    const value = this.dataset.value;
                    searchInput.value = value;
                    hiddenInput.value = value;
                    dropdown.classList.add('hidden');
                });
            });

            // Tutup dropdown saat klik di luar
            document.addEventListener('click', function (e) {
                if (!searchInput.contains(e.target) && !dropdown.contains(e.target)) {
                    dropdown.classList.add('hidden');

                    // Jika user mengetik tapi tidak memilih, reset
                    if (!hiddenInput.value) searchInput.value = '';
                }
            });
        })();
        document.addEventListener('DOMContentLoaded', function () {
            const vehicleYes = document.getElementById('vehicleYes');
            const vehicleNo = document.getElementById('vehicleNo');
            const policeInputSection = document.getElementById('policeInputSection');
            const noVehicleInfo = document.getElementById('noVehicleInfo');
            const policeInput = document.getElementById('no_police');

            function updateVehicleSection() {
                if (vehicleYes.checked) {
                    policeInputSection.classList.remove('hidden');
                    noVehicleInfo.classList.add('hidden');
                    policeInput.required = true;
                    policeInput.disabled = false;
                } else if (vehicleNo.checked) {
                    policeInputSection.classList.add('hidden');
                    noVehicleInfo.classList.remove('hidden');
                    policeInput.required = false;
                    policeInput.disabled = true;
                }
            }

            updateVehicleSection();
            vehicleYes.addEventListener('change', updateVehicleSection);
            vehicleNo.addEventListener('change', updateVehicleSection);

            // Form submission handling
            const form = document.getElementById('visitorForm');
            const confirmationCheck = document.getElementById('confirmationCheck');
            const submitBtn = document.getElementById('submitBtn');

            form.addEventListener('submit', function (e) {
                if (!confirmationCheck.checked) {
                    e.preventDefault();
                    showAlert();
                    highlightCheckbox();
                }
            });

            submitBtn.addEventListener('click', function (e) {
                if (!confirmationCheck.checked) {
                    e.preventDefault();
                    highlightCheckbox();
                }
            });

            function showAlert() {
                const alertDiv = document.createElement('div');
                alertDiv.className = 'fixed top-4 right-4 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg shadow-lg z-50 flex items-center gap-2 translate-x-full transition-transform duration-300';
                alertDiv.innerHTML = `
                    <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-sm text-red-700">Harap centang kotak konfirmasi bahwa data Anda akan disimpan</p>
                `;
                document.body.appendChild(alertDiv);

                // Slide in
                requestAnimationFrame(() => {
                    alertDiv.classList.remove('translate-x-full');
                    alertDiv.classList.add('translate-x-0');
                });

                setTimeout(() => {
                    alertDiv.classList.remove('translate-x-0');
                    alertDiv.classList.add('translate-x-full');
                    setTimeout(() => alertDiv.remove(), 300);
                }, 4000);
            }

            function highlightCheckbox() {
                confirmationCheck.scrollIntoView({ behavior: 'smooth', block: 'center' });
                confirmationCheck.classList.add('ring-2', 'ring-red-500');
                setTimeout(() => {
                    confirmationCheck.classList.remove('ring-2', 'ring-red-500');
                }, 3000);
            }
        });
    </script>
</body>

</html>