<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - PT KAYABA</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .purpose-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .purpose-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 25px 50px -12px rgba(220, 38, 38, 0.25);
        }

        .gradient-bg {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 50%, #991b1b 100%);
        }

        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }
        }
    </style>
</head>

<body class="gradient-bg min-h-screen flex items-center justify-center p-4">
    <!-- Decorative Elements -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-10 w-72 h-72 bg-white/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-white/5 rounded-full blur-3xl"></div>
    </div>

    <div class="relative z-10 w-full max-w-4xl mx-auto px-4">
        <!-- Main Card -->
        <div class="glass-card rounded-3xl shadow-2xl overflow-hidden">
            <!-- Header -->
            <header class="bg-white border-b border-gray-100 px-6 py-6 sm:px-8">
                <div class="flex flex-col items-center text-center">
                    <img class="h-20 w-auto mb-4 floating" src="{{ asset('image/kayaba-logo.png') }}" alt="Kayaba Logo">
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Selamat Datang</h1>
                    <p class="text-gray-500 mt-1">PT KAYABA INDONESIA</p>
                </div>

            </header>

            <!-- Content -->
            <section class="p-6 sm:p-8">
                <div class="text-center mb-8">
                    <h2 class="text-xl font-semibold text-gray-800 mb-2">Pilih Tujuan Kunjungan</h2>
                    <p class="text-gray-500 text-sm">Silakan pilih departemen yang ingin Anda kunjungi</p>
                </div>

                <!-- Purpose Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 gap-4 mb-8">


                    <!-- Supplier -->



                    <!-- Visitor -->
                    <a href="{{ route('form.form-visitor') }}"
                        class="group transition-all duration-300 hover:-translate-y-2 hover:scale-105">
                        <div
                            class="bg-gradient-to-br from-red-500 to-red-600 p-4 sm:p-6 rounded-2xl text-center text-white shadow-lg">

                            <div
                                class="w-16 h-16 mx-auto mb-3 bg-white/20 rounded-xl flex items-center justify-center group-hover:scale-110 transition">
                                <i class="bi bi-people-fill text-3xl"></i>
                            </div>

                            <span class="font-semibold text-sm sm:text-base">Visitor</span>
                        </div>
                    </a>


                    <!-- Contractor (TRUCK BESAR 🚚) -->
                    <a href="{{ route('form.form-contraktor') }}"
                        class="group transition-all duration-300 hover:-translate-y-2  hover:scale-105">
                        <div
                            class="bg-gradient-to-br from-blue-500 to-blue-600 p-4 sm:p-6 rounded-2xl text-center text-white shadow-lg">

                            <div
                                class="w-16 h-16 mx-auto mb-3 bg-white/20 rounded-xl flex items-center justify-center group-hover:scale-110 transition">

                                <!-- ICON TRUCK BESAR -->
                                <i class="bi bi-truck text-3xl"></i>

                            </div>

                            <span class="font-semibold text-sm sm:text-base">Contractor</span>
                        </div>
                    </a>

                </div>

            </section>

            <!-- Footer -->

        </div>
    </div>
</body>

</html>