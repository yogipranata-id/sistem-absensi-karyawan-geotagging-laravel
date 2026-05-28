<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} - {{ config('company.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/css/welcome.css', 'resources/js/app.js'])
</head>
<body class="antialiased font-sans bg-gray-50 text-gray-800">

    <section class="relative min-h-screen bg-gradient-to-br from-plantation-800 via-plantation-700 to-plantation-600 flex items-center justify-center text-white overflow-hidden">
        <div class="absolute inset-0 hero-pattern opacity-30"></div>

        <div class="absolute top-[10%] left-[5%] h-20 w-20 rounded-full border border-white/10"></div>
        <div class="absolute bottom-[14%] right-[8%] h-28 w-28 rounded-full border border-white/10"></div>
        <div class="absolute top-[24%] right-[18%] h-12 w-12 rounded-full bg-white/5"></div>

        <div class="relative z-10 text-center max-w-4xl mx-auto px-6 animate-fade-in-up">
            <div class="flex justify-center mb-8 animate-scale-in">
                <div class="h-28 w-28 rounded-full bg-white flex items-center justify-center logo-glow animate-float shadow-2xl overflow-hidden">
                    <img src="{{ asset('images/logo.jpg') }}" alt="{{ config('app.name') }}" class="w-full h-full object-cover">
                </div>
            </div>

            <h1 class="text-5xl md:text-6xl font-extrabold leading-tight mb-4 animate-fade-in-up" style="animation-delay: 0.2s;">
                {{ config('app.name') }}
            </h1>
            <p class="text-2xl md:text-3xl font-bold text-plantation-200 mb-6 animate-fade-in-up" style="animation-delay: 0.4s;">
                {{ config('company.name') }}
            </p>

            <p class="text-xl font-light mb-12 max-w-2xl mx-auto text-plantation-100 animate-fade-in-up" style="animation-delay: 0.6s;">
                Platform demo untuk memantau absensi, pengajuan cuti, lokasi kerja, dan laporan kehadiran karyawan secara terpusat.
            </p>

            @if (Route::has('login'))
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4 animate-fade-in-up" style="animation-delay: 0.8s;">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="w-full sm:w-auto px-10 py-4 bg-gradient-to-r from-gold-400 to-gold-500 text-plantation-900 text-lg font-bold rounded-full shadow-lg hover:shadow-2xl hover:from-gold-300 hover:to-gold-400 transition-all transform hover:scale-105 btn-shine">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="w-full sm:w-auto px-10 py-4 bg-gradient-to-r from-gold-400 to-gold-500 text-plantation-900 text-lg font-bold rounded-full shadow-lg hover:shadow-2xl hover:from-gold-300 hover:to-gold-400 transition-all transform hover:scale-105 btn-shine">
                            Masuk
                        </a>
                    @endauth
                </div>
            @endif
        </div>
    </section>

    <section class="py-20 bg-gradient-to-br from-plantation-50 to-blue-50">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <div class="mb-16 animate-fade-in-up">
                <h3 class="text-4xl md:text-5xl font-extrabold text-plantation-800 mb-4">
                    Absensi Karyawan Lebih Terpantau
                </h3>
                <p class="text-xl text-plantation-600 max-w-2xl mx-auto">
                    Data demo disiapkan agar project dapat dicoba tanpa membawa informasi internal perusahaan mana pun.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-3 card-gradient-border animate-fade-in-up" style="animation-delay: 0.1s;">
                    <div class="bg-gradient-to-br from-plantation-100 to-plantation-200 text-plantation-600 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-6 transition-transform duration-300 hover:scale-110 hover:rotate-6">
                        <i class="fas fa-map-marker-alt text-4xl"></i>
                    </div>
                    <h4 class="text-2xl font-bold text-plantation-800 mb-3">Geotagging Lokasi</h4>
                    <p class="text-gray-600 leading-relaxed">
                        Membantu memastikan absensi dilakukan dari area kerja yang sudah ditentukan pada data demo.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-3 card-gradient-border animate-fade-in-up" style="animation-delay: 0.2s;">
                    <div class="bg-gradient-to-br from-blue-100 to-blue-200 text-blue-600 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-6 transition-transform duration-300 hover:scale-110 hover:rotate-6">
                        <i class="fas fa-users text-4xl"></i>
                    </div>
                    <h4 class="text-2xl font-bold text-plantation-800 mb-3">Manajemen Tim</h4>
                    <p class="text-gray-600 leading-relaxed">
                        Admin dapat mengelola data karyawan, divisi, dan riwayat kehadiran melalui dashboard.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-3 card-gradient-border animate-fade-in-up" style="animation-delay: 0.3s;">
                    <div class="bg-gradient-to-br from-purple-100 to-purple-200 text-purple-600 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-6 transition-transform duration-300 hover:scale-110 hover:rotate-6">
                        <i class="fas fa-chart-line text-4xl"></i>
                    </div>
                    <h4 class="text-2xl font-bold text-plantation-800 mb-3">Laporan PDF</h4>
                    <p class="text-gray-600 leading-relaxed">
                        Rekap absensi dan cuti dapat dicetak untuk kebutuhan evaluasi dan dokumentasi.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-gradient-to-br from-plantation-800 to-plantation-700 text-white">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div class="animate-slide-in-left">
                <h3 class="text-4xl md:text-5xl font-extrabold mb-6">
                    Tentang {{ config('company.name') }}
                </h3>
                <p class="text-lg leading-relaxed mb-8 text-plantation-100">
                    {{ config('company.description') }}
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div class="glass-effect p-6 rounded-2xl backdrop-blur-lg hover:bg-white/20 transition-all duration-300 transform hover:-translate-y-2 stat-card-enhanced">
                        <p class="text-5xl font-bold text-gold-400 mb-2">Demo</p>
                        <p class="text-sm text-plantation-200">Data Karyawan</p>
                    </div>
                    <div class="glass-effect p-6 rounded-2xl backdrop-blur-lg hover:bg-white/20 transition-all duration-300 transform hover:-translate-y-2 stat-card-enhanced">
                        <p class="text-5xl font-bold text-gold-400 mb-2">Aman</p>
                        <p class="text-sm text-plantation-200">Untuk Repository Publik</p>
                    </div>
                </div>
            </div>

            <div class="image-zoom-container shadow-2xl animate-slide-in-right">
                <img src="{{ asset('images/building.jpeg') }}"
                     alt="Gedung perusahaan demo"
                     class="w-full h-auto object-cover image-zoom">
            </div>
        </div>
    </section>

    <footer class="bg-gray-900 text-gray-300 py-12">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <div class="mb-2">
                <i class="fas fa-map-marker-alt text-gold-400 mr-2"></i>
                <span class="text-sm">{{ config('company.address') }}</span>
            </div>
            <div class="mb-4 text-sm">
                {{ config('company.phone') }} | {{ config('company.email') }}
            </div>
            <p class="text-xs text-gray-500">
                &copy; {{ date('Y') }} {{ config('company.name') }}. Data yang ditampilkan adalah data demo.
            </p>
        </div>
    </footer>

</body>
</html>
