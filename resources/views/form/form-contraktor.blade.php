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

<body class="gradient-bg min-h-screen flex items-center justify-center p-4">
    <!-- Decorative Elements -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-10 w-72 h-72 bg-white/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-white/5 rounded-full blur-3xl"></div>
    </div>

    <div class="relative z-10 w-full max-w-2xl">
        <!-- Main Card -->
        <div class="glass-card rounded-3xl shadow-2xl overflow-hidden">
            <!-- Header -->
            <header class="bg-white border-b border-gray-100 px-8 py-6">
                <div class="flex flex-col items-center text-center">
                    <img class="h-16 w-auto mb-3" src="{{ asset('image/kayaba-logo.png') }}" alt="Kayaba Logo">
                    <h1 class="text-2xl font-bold text-gray-800">Form Kunjungan</h1>
                    <p class="text-sm text-gray-400">PT KAYABA INDONESIA</p>

                    <span
                        class="mt-2 inline-flex items-center px-4 py-1.5 rounded-full text-sm font-medium bg-red-100 text-red-700">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Contraktor
                    </span>
                </div>
            </header>

            <!-- Form -->
            <section class="p-8">
                <form action="{{ route('form.store-visitor') }}" method="POST" class="space-y-5">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <!-- Date Field -->
                        <div>
                            <label class="block text-xs font-semibold text-red-600 uppercase tracking-wider mb-2">
                                Tanggal Kerja <span class="text-red-400">*</span>
                            </label>
                            <input type="date" name="tanggal" required
                                class="input-field w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent text-gray-800">
                            @error('tanggal')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Name Field -->
                        <div>
                            <label class="block text-xs font-semibold text-red-600 uppercase tracking-wider mb-2">
                                Nama PT <span class="text-red-400">*</span>
                            </label>
                            <input type="text" name="nama_pt" required
                                class="input-field w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent text-gray-800"
                                placeholder="Masukkan nama lengkap Anda">
                            @error('name_pt')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-red-600 uppercase tracking-wider mb-2">
                                Nama Perusahaan <span class="text-red-400">*</span>
                            </label>
                            <input type="text" name="nama_pekerjaan" required
                                class="input-field w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent text-gray-800"
                                placeholder="Masukkan nama lengkap Anda">
                            @error('nama_pekerjaan')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>


                    <!-- Company -->

                    <div>
                        <label class="block text-xs font-semibold text-red-600 uppercase tracking-wider mb-2">
                            Area Pekerjaan <span class="text-red-400">*</span>
                        </label>
                        <input type="text" name="area_pekerjaan" required
                            class="input-field w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent text-gray-800"
                            placeholder="Area pekerjaan">
                        @error('area_pekerjaan')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label class="block text-xs font-semibold text-red-600 uppercase tracking-wider mb-2">
                                No Police <span class="text-red-400">*</span>
                            </label>
                            <input type="text" name="no_police" required
                                class="input-field w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent text-gray-800"
                                placeholder="B 1234 ">
                            @error('no_police')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-xs font-semibold text-red-600 uppercase tracking-wider mb-2">
                                email <span class="text-red-400">*</span>
                            </label>
                            <input type="text" name="email" required
                                class="input-field w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent text-gray-800"
                                placeholder="example@email.com">
                            @error('email')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <!-- Two Column Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">


                        <div>
                            <label class="block text-xs font-semibold text-red-600 uppercase tracking-wider mb-2">
                                user Pic <span class="text-red-400">*</span>
                            </label>
                            <input type="text" name="pic" required
                                class="input-field w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent text-gray-800"
                                placeholder="08xxxxxxxxxx">
                            @error('pic')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <!-- Email -->
                        <div>
                            <label class="block text-xs font-semibold text-red-600 uppercase tracking-wider mb-2">
                                Jumlah MP <span class="text-red-400">*</span>
                            </label>
                            <input type="number" name="jumlah_mp" min="0" required
                                class="input-field w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent text-gray-800"
                                placeholder="Nomor Handphone">
                            @error('jumlah_mp')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">


                        <!-- Phone -->
                        <div>
                            <label class="block text-xs font-semibold text-red-600 uppercase tracking-wider mb-2">
                                Saffty Officer Name <span class="text-red-400">*</span>
                            </label>
                            <input type="text" name="safety_officer_nama" required
                                class="input-field w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent text-gray-800"
                                placeholder="Name">
                            @error('safety_officer_nama')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <!-- Email -->
                        <div>
                            <label class="block text-xs font-semibold text-red-600 uppercase tracking-wider mb-2">
                                Saffty Officer No Telp <span class="text-red-400">*</span>
                            </label>
                            <input type="text" name="safety_officer_hp" required
                                class="input-field w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent text-gray-800"
                                placeholder="Nomor Handphone">
                            @error('safety_officer_hp')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>



                    <!-- Submit Button -->
                    <div class="pt-4">
                        <button type="submit"
                            class="w-full py-4 bg-gradient-to-r from-red-600 to-red-500 hover:from-red-700 hover:to-red-600 text-white font-semibold text-lg rounded-xl shadow-lg hover:shadow-xl transform hover:scale-[1.02] transition-all duration-300 flex items-center justify-center gap-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Submit Kunjungan</span>
                        </button>
                    </div>
                </form>

                <!-- Back Link -->
                <div class="mt-6 text-center">
                    <a href="{{ route('welcome') }}"
                        class="inline-flex items-center text-gray-500 hover:text-red-600 transition-colors text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Kembali ke halaman sebelumnya
                    </a>
                </div>
            </section>
        </div>
    </div>
</body>

</html>