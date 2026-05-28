<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased">
    <div class="min-h-screen flex">
        <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-plantation-800 via-plantation-700 to-plantation-600 relative overflow-hidden items-center justify-center p-12">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-10 left-10 h-20 w-20 rounded-full border border-white"></div>
                <div class="absolute bottom-32 right-20 h-28 w-28 rounded-full border border-white"></div>
                <div class="absolute top-40 right-32 h-10 w-10 rounded-full bg-white"></div>
            </div>

            <div class="relative z-10 text-white text-center max-w-md">
                <div class="mb-8 animate-scale-in">
                    <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-white shadow-2xl mb-6 overflow-hidden">
                        <img src="{{ asset('images/logo.jpg') }}" alt="{{ config('app.name') }}" class="w-full h-full object-cover">
                    </div>
                </div>

                <h1 class="text-4xl font-extrabold mb-4 animate-fade-in-up">
                    {{ config('app.name') }}
                </h1>
                <p class="text-lg text-plantation-100 leading-relaxed animate-fade-in-up" style="animation-delay: 0.2s;">
                    Portal demo untuk absensi, cuti, dan laporan kehadiran karyawan.
                </p>

                <div class="grid grid-cols-2 gap-4 mt-12 animate-fade-in-up" style="animation-delay: 0.4s;">
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
                        <p class="text-3xl font-bold text-gold-400">Demo</p>
                        <p class="text-sm text-plantation-200 mt-1">Akun</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
                        <p class="text-3xl font-bold text-gold-400">Dummy</p>
                        <p class="text-sm text-plantation-200 mt-1">Data</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="w-full lg:w-1/2 flex flex-col justify-center items-center p-6 sm:p-12 bg-gray-50">
            <div class="lg:hidden mb-8 animate-scale-in text-center">
                <a href="/" class="inline-flex w-20 h-20 rounded-full bg-white items-center justify-center shadow-xl overflow-hidden">
                    <img src="{{ asset('images/logo.jpg') }}" alt="{{ config('app.name') }}" class="w-full h-full object-cover">
                </a>
                <h1 class="mt-4 text-xl font-bold text-plantation-800 text-center">
                    {{ config('app.name') }}
                </h1>
            </div>

            <div class="w-full max-w-md">
                <div class="bg-white rounded-2xl shadow-xl p-8 sm:p-10 animate-fade-in-up">
                    {{ $slot }}
                </div>

                <div class="text-center mt-6">
                    <a href="/" class="inline-flex items-center text-sm text-plantation-600 hover:text-plantation-800 font-medium transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
