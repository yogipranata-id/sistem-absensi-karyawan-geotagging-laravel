<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Karyawan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- BLOK NOTIFIKASI --}}
            @if(session('success'))
                <div class="font-medium text-sm text-green-600 bg-green-100 border border-green-400 p-4 rounded-lg">{{ session('success') }}</div>
            @endif
            @if(session('keterlambatan'))
                <div class="font-medium text-sm text-orange-600 bg-orange-100 border border-orange-400 p-4 rounded-lg">
                    Anda terlambat <strong>{{ session('keterlambatan') }}</strong>. Harap lebih tepat waktu di kemudian hari.
                </div>
            @endif
            @if(session('pulang_awal'))
                <div class="font-medium text-sm text-indigo-600 bg-indigo-100 border border-indigo-400 p-4 rounded-lg">
                    Anda pulang <strong>{{ session('pulang_awal') }}</strong> lebih awal dari jadwal.
                </div>
            @endif
            @if(session('error'))
                <div class="font-medium text-sm text-red-600 bg-red-100 border border-red-400 p-4 rounded-lg">{{ session('error') }}</div>
            @endif
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-lg shadow-sm"><h3 class="text-sm font-medium text-gray-500">Keterlambatan</h3><p class="text-3xl font-bold mt-2">{{ $totalKeterlambatan }}</p><p class="text-xs text-gray-400">Kali bulan ini</p></div>
                <div class="bg-white p-6 rounded-lg shadow-sm"><h3 class="text-sm font-medium text-gray-500">Status Hari Ini</h3><p class="text-3xl font-bold mt-2">{{ $statusHariIni }}</p><p class="text-xs text-gray-400">Status Kehadiran</p></div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow-sm text-center">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-bold text-lg">Absensi Hari Ini</h3>
                        <span class="text-sm font-semibold px-3 py-1 rounded-full {{ $absensiHariIni ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $absensiHariIni ? 'Sudah Absen Masuk' : 'Belum Absen Masuk' }}
                        </span>
                    </div>
                    
                    <div id="digital-clock" class="text-5xl font-extrabold text-gray-800">00:00:00</div>
                    <div id="date-display" class="text-gray-500 mb-6">{{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM YYYY') }}</div>

                    <div id="location-area" class="bg-gray-50 p-4 rounded-lg">
                        <div id="location-result" class="hidden text-left mb-2">
                             <h4 class="font-bold text-green-600">Lokasi Terverifikasi</h4>
                             <p class="text-xs text-gray-500" id="location-address"></p>
                             <p class="text-xs text-gray-500" id="location-coords"></p>
                        </div>
                        <div id="loading-bar" class="hidden w-full bg-gray-200 rounded-full h-2.5 mb-4">
                            <div class="bg-blue-600 h-2.5 rounded-full animate-pulse" style="width: 100%"></div>
                        </div>
                        <button id="cek-lokasi-btn" class="w-full justify-center px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700">
                            Cek Lokasi
                        </button>
                    </div>

                    <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <form id="form-masuk" method="POST" action="{{ route('karyawan.absensi.masuk') }}">
                            @csrf
                            <input type="hidden" name="latitude" id="latitude-masuk">
                            <input type="hidden" name="longitude" id="longitude-masuk">
                            <button type="submit" id="btn-masuk" class="w-full px-4 py-3 bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:bg-gray-400" disabled>Absen Masuk</button>
                        </form>
                        <div>
                            <form id="form-keluar" method="POST" action="{{ route('karyawan.absensi.keluar') }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="latitude" id="latitude-keluar">
                                <input type="hidden" name="longitude" id="longitude-keluar">
                                <button type="submit" id="btn-keluar" class="w-full px-4 py-3 bg-red-600 text-white rounded-md hover:bg-red-700 disabled:bg-gray-400" disabled>Absen Keluar</button>
                            </form>
                            @if ($absensiHariIni && !$absensiHariIni->jam_keluar && !$bisaAbsenKeluar)
                                <p class="text-xs text-gray-500 mt-1">Anda baru bisa absen keluar setelah jam 16:00.</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-lg shadow-sm">
                        <h3 class="font-bold text-lg mb-4">Informasi Anda</h3>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between"><span>Nama</span> <span class="font-semibold">{{ Auth::user()->name }}</span></div>
                            <div class="flex justify-between"><span>Divisi</span> <span class="font-semibold">{{ Auth::user()->divisi->nama_divisi ?? 'N/A' }}</span></div>
                            <div class="flex justify-between"><span>Status</span> <span class="font-semibold px-2 py-0.5 bg-blue-100 text-blue-800 rounded-full">Aktif</span></div>
                        </div>
                    </div>
                     <div class="bg-white p-6 rounded-lg shadow-sm">
                        <h3 class="font-bold text-lg mb-4">Lokasi Kantor</h3>
                        <p class="text-sm text-gray-600">{{ $lokasiKantor }}</p>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow-sm mt-6">
                        <h3 class="font-bold text-lg mb-4">Cuti & Izin</h3>
                        <a href="{{ route('leave.index') }}" class="flex items-center justify-between p-4 bg-green-50 rounded-lg border border-green-200 hover:bg-green-100 transition">
                            <div class="flex items-center space-x-3">
                                <div class="bg-green-500 text-white rounded-full p-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <span class="font-semibold text-green-900">Ajukan Cuti atau Izin</span>
                            </div>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            
        </div>
    </div>

    <script>
        // 1. Digital Clock
        function updateClock() {
            const clockElement = document.getElementById('digital-clock');
            if (clockElement) {
                const now = new Date();
                const hours = String(now.getHours()).padStart(2, '0');
                const minutes = String(now.getMinutes()).padStart(2, '0');
                const seconds = String(now.getSeconds()).padStart(2, '0');
                clockElement.textContent = `${hours}:${minutes}:${seconds}`;
            }
        }
        setInterval(updateClock, 1000);
        updateClock();

        // 2. Location Check and Attendance Workflow
        document.addEventListener('DOMContentLoaded', function() {
            const cekLokasiBtn = document.getElementById('cek-lokasi-btn');
            const loadingBar = document.getElementById('loading-bar');
            const locationResult = document.getElementById('location-result');
            const locationCoords = document.getElementById('location-coords');
            const locationAddress = document.getElementById('location-address');
            
            const btnMasuk = document.getElementById('btn-masuk');
            const btnKeluar = document.getElementById('btn-keluar');

            const sudahAbsenMasuk = {{ $absensiHariIni ? 'true' : 'false' }};
            const sudahAbsenKeluar = {{ $absensiHariIni && $absensiHariIni->jam_keluar ? 'true' : 'false' }};
            const bisaAbsenKeluar = {{ $bisaAbsenKeluar ? 'true' : 'false' }};

            if (cekLokasiBtn) {
                cekLokasiBtn.addEventListener('click', function() {
                    loadingBar.style.display = 'block';
                    cekLokasiBtn.style.display = 'none';
                    locationResult.style.display = 'none';
                    
                    navigator.geolocation.getCurrentPosition(async function(position) {
                        const lat = position.coords.latitude;
                        const lon = position.coords.longitude;
                        
                        document.getElementById('latitude-masuk').value = lat;
                        document.getElementById('longitude-masuk').value = lon;
                        document.getElementById('latitude-keluar').value = lat;
                        document.getElementById('longitude-keluar').value = lon;

                        locationCoords.textContent = `Koordinat: ${lat.toFixed(6)}, ${lon.toFixed(6)}`;

                        try {
                            const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}`);
                            const data = await response.json();
                            locationAddress.textContent = data.display_name || 'Alamat tidak ditemukan';
                        } catch (error) {
                            locationAddress.textContent = 'Gagal memuat nama alamat.';
                        }

                        loadingBar.style.display = 'none';
                        locationResult.style.display = 'block';

                        if (!sudahAbsenMasuk) {
                            btnMasuk.disabled = false;
                        }
                        if (sudahAbsenMasuk && !sudahAbsenKeluar && bisaAbsenKeluar) {
                            btnKeluar.disabled = false;
                        }

                    }, function(error) {
                        loadingBar.style.display = 'none';
                        cekLokasiBtn.style.display = 'block';
                        alert('Gagal mendapatkan lokasi. Pastikan izin lokasi telah diberikan pada browser Anda.');
                    }, { enableHighAccuracy: true });
                });
            }
        });
    </script>
</x-app-layout>