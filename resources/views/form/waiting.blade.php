<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menunggu Persetujuan - PT KAYABA</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; }

        .gradient-bg {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 50%, #991b1b 100%);
        }

        /* Clock icon frames */
        .clock-frames {
            position: relative;
            width: 96px;
            height: 96px;
        }

        .ping-ring {
            position: absolute;
            inset: 0;
            border-radius: 50%;
            background: #fee2e2;
            animation: ping 2s ease-in-out infinite;
            opacity: 0.25;
        }
        @keyframes ping {
            0%, 100% { transform: scale(1);    opacity: .25; }
            50%       { transform: scale(1.18); opacity: 0;   }
        }

        .spin-border {
            position: absolute;
            inset: 0;
            border-radius: 50%;
            border: 3px solid transparent;
            border-top-color: #ef4444;
            border-right-color: #fca5a5;
            animation: spin 2s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        .clock-inner {
            position: absolute;
            inset: 6px;
            background: #fef2f2;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* The cycling clock emoji / SVG icons */
        .clock-icon {
            position: absolute;
            font-size: 2rem;
            line-height: 1;
            opacity: 0;
            animation: fadeIcon 12s linear infinite;
        }
        .clock-icon:nth-child(1)  { animation-delay:  0s; }
        .clock-icon:nth-child(2)  { animation-delay:  1s; }
        .clock-icon:nth-child(3)  { animation-delay:  2s; }
        .clock-icon:nth-child(4)  { animation-delay:  3s; }
        .clock-icon:nth-child(5)  { animation-delay:  4s; }
        .clock-icon:nth-child(6)  { animation-delay:  5s; }
        .clock-icon:nth-child(7)  { animation-delay:  6s; }
        .clock-icon:nth-child(8)  { animation-delay:  7s; }
        .clock-icon:nth-child(9)  { animation-delay:  8s; }
        .clock-icon:nth-child(10) { animation-delay:  9s; }
        .clock-icon:nth-child(11) { animation-delay: 10s; }
        .clock-icon:nth-child(12) { animation-delay: 11s; }

        @keyframes fadeIcon {
            0%        { opacity: 0; }
            4%, 8%    { opacity: 1; }
            12%, 100% { opacity: 0; }
        }

        /* Progress shimmer */
        .progress-bar { height: 4px; border-radius: 999px; background: #fee2e2; overflow: hidden; }
        .progress-fill {
            height: 100%; width: 45%;
            background: linear-gradient(90deg, transparent, #ef4444, transparent);
            animation: sweep 2s ease-in-out infinite;
        }
        @keyframes sweep {
            0%   { transform: translateX(-200%); }
            100% { transform: translateX(400%); }
        }
    </style>
</head>

<body class="gradient-bg min-h-screen flex items-center justify-center p-4">

    {{-- Background blobs --}}
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-20 -left-20 w-80 h-80 bg-white/5 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-20 -right-20 w-96 h-96 bg-white/5 rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-white/[0.03] rounded-full blur-3xl"></div>
    </div>

    <div class="relative z-10 w-full max-w-md">
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">

            {{-- Accent bar --}}
            <div class="h-1.5 bg-gradient-to-r from-red-500 via-red-600 to-red-700"></div>

            <div class="px-8 pt-10 pb-8 text-center">

                {{-- Clock Icon Animation --}}
                <div class="flex justify-center mb-6 mt-6">
                    <div class="clock-frames">
                        <div class="ping-ring"></div>
                        <div class="spin-border"></div>
                        <div class="clock-inner">
                            <!-- 12 clock face emoji icons cycling -->
                            <span class="clock-icon">🕛</span>
                            <span class="clock-icon">🕐</span>
                            <span class="clock-icon">🕑</span>
                            <span class="clock-icon">🕒</span>
                            <span class="clock-icon">🕓</span>
                            <span class="clock-icon">🕔</span>
                            <span class="clock-icon">🕕</span>
                            <span class="clock-icon">🕖</span>
                            <span class="clock-icon">🕗</span>
                            <span class="clock-icon">🕘</span>
                            <span class="clock-icon">🕙</span>
                            <span class="clock-icon">🕚</span>
                        </div>
                    </div>
                </div>

                {{-- Title --}}
                <h1 class="text-2xl font-bold text-gray-900 mb-1.5">Menunggu Persetujuan</h1>
                <p class="text-sm text-gray-500 mb-5">Permintaan Anda telah berhasil dikirim</p>

                {{-- Dots --}}
                <div class="flex items-center justify-center gap-1.5 mb-5">
                    <span class="w-2 h-2 bg-red-400 rounded-full animate-pulse"></span>
                    <span class="w-2 h-2 bg-red-400 rounded-full animate-pulse" style="animation-delay:.2s"></span>
                    <span class="w-2 h-2 bg-red-400 rounded-full animate-pulse" style="animation-delay:.4s"></span>
                </div>

                {{-- Progress --}}
                <div class="progress-bar mb-6">
                    <div class="progress-fill"></div>
                </div>

                {{-- Status badge --}}
                <div class="mb-6">
                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-amber-50 text-amber-700 text-sm font-semibold border border-amber-200">
                        <span class="w-2 h-2 bg-amber-500 rounded-full animate-pulse"></span>
                        Status: Menunggu Konfirmasi
                    </span>
                </div>

                {{-- Info box --}}
                <div class="bg-gray-50 rounded-2xl p-5 mb-6 text-left border border-gray-100">
                    <h3 class="font-semibold text-gray-800 text-sm mb-3 flex items-center gap-2">
                        <svg class="w-4 h-4 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Informasi
                    </h3>
                    <ul class="space-y-2.5 text-sm text-gray-600">
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-red-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <span>Silakan cek email Anda untuk melihat status persetujuan</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-red-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Silakan menunggu di lobby area</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <svg class="w-4 h-4 text-red-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            <span>Pastikan membawa identitas yang valid</span>
                        </li>
                    </ul>
                </div>

                {{-- Button --}}
                <a href="{{ route('welcome') }}"
                    class="w-full inline-flex items-center justify-center gap-2 py-3 px-6 bg-gradient-to-r from-red-600 to-red-500 hover:from-red-700 hover:to-red-600 text-white font-semibold rounded-xl shadow-lg transition-all duration-200 hover:scale-[1.02] active:scale-[0.98]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Halaman Utama
                </a>

            </div>

            {{-- Footer --}}
            <div class="bg-gray-50 px-8 py-3 text-center border-t border-gray-100">
                <img class="h-7 mx-auto opacity-40" src="{{ asset('image/kayaba-logo.png') }}" alt="Kayaba Logo">
            </div>

        </div>

        <p class="text-center text-white/50 text-xs mt-5">&copy; {{ date('Y') }} PT KAYABA INDONESIA</p>
    </div>

</body>
</html>