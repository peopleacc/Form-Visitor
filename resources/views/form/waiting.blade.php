<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menunggu Persetujuan - PT KAYABA</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    @vite('resources/css/app.css')
</head>

<body
    class="bg-gradient-to-br from-red-600 via-red-700 to-red-900 min-h-screen flex items-center justify-center p-4 font-[Inter]">

    {{-- Decorative blurred circles --}}
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-20 -left-20 w-80 h-80 bg-white/5 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-20 -right-20 w-96 h-96 bg-white/5 rounded-full blur-3xl"></div>
        <div
            class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-white/[0.03] rounded-full blur-3xl">
        </div>
    </div>

    <div class="relative z-10 w-full max-w-md">
        {{-- Main Card --}}
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">

            {{-- Red accent bar --}}
            <div class="h-1.5 bg-gradient-to-r from-red-500 via-red-600 to-red-700"></div>

            {{-- Card Content --}}
            <div class="px-8 pt-10 pb-8 text-center">

                {{-- Waiting Icon --}}
                <div class="mb-8">
                    <div class="relative w-24 h-24 mx-auto">
                        {{-- Pulsing ring --}}
                        <div class="absolute inset-0 rounded-full bg-red-100 animate-ping opacity-20"></div>
                        {{-- Spinning border --}}
                        <div class="absolute inset-0 rounded-full border-[3px] border-transparent border-t-red-500 border-r-red-300 animate-spin"
                            style="animation-duration: 3s;"></div>
                        {{-- Icon circle --}}
                        <div class="relative w-full h-full bg-red-50 rounded-full flex items-center justify-center animate-bounce"
                            style="animation-duration: 3s;">
                            <svg class="w-11 h-11 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </div>
                    </div>
                </div>

                {{-- Title & Subtitle --}}
                <h1 class="text-2xl font-bold text-gray-900 mb-1.5">Menunggu Persetujuan</h1>
                <p class="text-sm text-gray-500 mb-6">Permintaan Anda telah berhasil dikirim</p>

                {{-- Animated dots --}}
                <div class="flex items-center justify-center gap-1.5 mb-6">
                    <span class="w-2 h-2 bg-red-400 rounded-full animate-pulse"></span>
                    <span class="w-2 h-2 bg-red-400 rounded-full animate-pulse" style="animation-delay: 0.2s;"></span>
                    <span class="w-2 h-2 bg-red-400 rounded-full animate-pulse" style="animation-delay: 0.4s;"></span>
                </div>

                {{-- Shimmer progress bar --}}
                <div class="h-1 rounded-full bg-gradient-to-r from-red-100 via-red-300 to-red-100 mb-8 animate-pulse">
                </div>

                {{-- Status Badge --}}
                <div class="mb-8">
                    <span
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-amber-50 text-amber-700 text-sm font-semibold border border-amber-200">
                        <span class="w-2 h-2 bg-amber-500 rounded-full animate-pulse"></span>
                        Status: Menunggu Konfirmasi
                    </span>
                </div>

                {{-- Info Box --}}
                <div class="bg-gray-50 rounded-2xl p-5 mb-6 text-left border border-gray-100">
                    <h3 class="font-semibold text-gray-800 text-sm mb-3.5 flex items-center gap-2">
                        <svg class="w-4.5 h-4.5 text-red-500 shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Informasi
                    </h3>
                    <ul class="space-y-3 text-sm text-gray-600">
                        <li class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-red-400 mt-0.5 shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <span>Silakan cek email Anda untuk melihat status persetujuan</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-red-400 mt-0.5 shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Silakan menunggu di lobby area</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-red-400 mt-0.5 shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            <span>Pastikan membawa identitas yang valid</span>
                        </li>
                    </ul>
                </div>

                {{-- Action Button --}}
                <a href="{{ route('welcome') }}"
                    class="w-full inline-flex items-center justify-center gap-2 py-3.5 px-6 bg-gradient-to-r from-red-600 to-red-500 hover:from-red-700 hover:to-red-600 text-white font-semibold rounded-xl shadow-lg shadow-red-500/25 hover:shadow-xl hover:shadow-red-500/30 transform hover:scale-[1.02] active:scale-[0.98] transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Halaman Utama
                </a>
            </div>

            {{-- Footer --}}
            <div class="bg-gray-50 px-8 py-3.5 text-center border-t border-gray-100">
                <img class="h-7 w-auto mx-auto opacity-40" src="{{ asset('image/kayaba-logo.png') }}" alt="Kayaba Logo">
            </div>
        </div>

        {{-- Bottom text --}}
        <p class="text-center text-white/50 text-xs mt-5">&copy; {{ date('Y') }} PT KAYABA INDONESIA</p>
    </div>
</body>

</html>