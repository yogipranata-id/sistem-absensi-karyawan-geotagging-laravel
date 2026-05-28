<x-app-layout>
    {{-- Slot header tidak lagi digunakan di sini, judul diatur langsung di dalam konten --}}
    
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="mb-6 flex justify-between items-center">
                <div>
                    <h2 class="text-3xl font-bold text-gray-800">Dashboard</h2>
                    <p class="text-gray-500">Selamat datang kembali, {{ Auth::user()->name }}!</p>
                </div>
                <div class="text-right">
                    <div id="header-clock" class="font-semibold text-lg text-gray-800"></div>
                    <div id="header-date" class="text-sm text-gray-500"></div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-6">
                <div class="bg-white p-6 rounded-xl shadow-lg flex flex-col justify-between transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                    <div class="flex justify-between items-start">
                        <h3 class="font-bold text-gray-600">Total Karyawan</h3>
                        <div class="bg-blue-100 text-blue-600 rounded-lg h-10 w-10 flex items-center justify-center">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                    <p class="text-4xl font-extrabold mt-4">{{ $totalKaryawan }}</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-lg flex flex-col justify-between transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                    <div class="flex justify-between items-start">
                        <h3 class="font-bold text-gray-600">Hadir Hari Ini</h3>
                        <div class="bg-green-100 text-green-600 rounded-lg h-10 w-10 flex items-center justify-center">
                            <i class="fas fa-user-check"></i>
                        </div>
                    </div>
                    <p class="text-4xl font-extrabold mt-4">{{ $hadirHariIni }}</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-lg flex flex-col justify-between transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                    <div class="flex justify-between items-start">
                        <h3 class="font-bold text-gray-600">Terlambat</h3>
                        <div class="bg-yellow-100 text-yellow-600 rounded-lg h-10 w-10 flex items-center justify-center">
                            <i class="fas fa-user-clock"></i>
                        </div>
                    </div>
                    <p class="text-4xl font-extrabold mt-4">{{ $terlambatHariIni }}</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-lg flex flex-col justify-between transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                    <div class="flex justify-between items-start">
                        <h3 class="font-bold text-gray-600">Tidak Hadir</h3>
                        <div class="bg-red-100 text-red-600 rounded-lg h-10 w-10 flex items-center justify-center">
                            <i class="fas fa-user-slash"></i>
                        </div>
                    </div>
                    <p class="text-4xl font-extrabold mt-4">{{ $tidakHadirHariIni }}</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-lg flex flex-col justify-between transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                    <div class="flex justify-between items-start">
                        <h3 class="font-bold text-gray-600">Divisi Aktif</h3>
                        <div class="bg-indigo-100 text-indigo-600 rounded-lg h-10 w-10 flex items-center justify-center">
                            <i class="fas fa-sitemap"></i>
                        </div>
                    </div>
                    <p class="text-4xl font-extrabold mt-4">{{ $totalDivisi }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                <!-- Quick Access: Manajemen Cuti -->
                <a href="{{ route('admin.leave.index') }}" class="bg-white p-6 rounded-xl shadow-lg flex items-center space-x-4 hover:shadow-xl transition-all duration-300 group cursor-pointer border-l-4 border-purple-500">
                    <div class="bg-purple-100 text-purple-600 rounded-lg h-12 w-12 flex items-center justify-center group-hover:bg-purple-600 group-hover:text-white transition-colors">
                        <i class="fas fa-calendar-check text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800 group-hover:text-purple-600 transition-colors">Manajemen Cuti</h3>
                        <p class="text-sm text-gray-500">Kelola pengajuan cuti</p>
                    </div>
                </a>

                <!-- Quick Access: Laporan -->
                 <a href="{{ route('admin.laporan.index') }}" class="bg-white p-6 rounded-xl shadow-lg flex items-center space-x-4 hover:shadow-xl transition-all duration-300 group cursor-pointer border-l-4 border-orange-500">
                    <div class="bg-orange-100 text-orange-600 rounded-lg h-12 w-12 flex items-center justify-center group-hover:bg-orange-600 group-hover:text-white transition-colors">
                        <i class="fas fa-file-alt text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800 group-hover:text-orange-600 transition-colors">Laporan Absensi</h3>
                        <p class="text-sm text-gray-500">Lihat & export laporan</p>
                    </div>
                </a>
                
                <!-- Quick Access: Data Karyawan -->
                 <a href="{{ route('admin.karyawan.index') }}" class="bg-white p-6 rounded-xl shadow-lg flex items-center space-x-4 hover:shadow-xl transition-all duration-300 group cursor-pointer border-l-4 border-blue-500">
                    <div class="bg-blue-100 text-blue-600 rounded-lg h-12 w-12 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition-colors">
                        <i class="fas fa-users text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800 group-hover:text-blue-600 transition-colors">Data Karyawan</h3>
                        <p class="text-sm text-gray-500">Kelola data pegawai</p>
                    </div>
                </a>

                 <!-- Quick Access: Divisi -->
                 <a href="{{ route('admin.divisi.index') }}" class="bg-white p-6 rounded-xl shadow-lg flex items-center space-x-4 hover:shadow-xl transition-all duration-300 group cursor-pointer border-l-4 border-indigo-500">
                    <div class="bg-indigo-100 text-indigo-600 rounded-lg h-12 w-12 flex items-center justify-center group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                        <i class="fas fa-sitemap text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800 group-hover:text-indigo-600 transition-colors">Data Divisi</h3>
                        <p class="text-sm text-gray-500">Kelola struktur divisi</p>
                    </div>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-lg">
                    <h3 class="font-bold text-lg mb-4 text-gray-800">Absensi Hari Ini per Divisi</h3>
                    <div class="space-y-4">
                        @forelse ($statistikDivisi as $divisi)
                            @php
                                $percentage = ($divisi->users_count > 0) ? ($divisi->hadir_hari_ini / $divisi->users_count) * 100 : 0;
                            @endphp
                            <div>
                                <div class="flex justify-between mb-1">
                                    <span class="text-base font-medium text-gray-700">{{ $divisi->nama_divisi }}</span>
                                    <span class="text-sm font-medium text-gray-700">{{ $divisi->hadir_hari_ini }}/{{ $divisi->users_count }} hadir</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2.5">
                                    <div class="bg-gradient-to-r from-green-400 to-blue-500 h-2.5 rounded-full" style="width: {{ $percentage }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500">Belum ada data divisi.</p>
                        @endforelse
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-lg">
                    <h3 class="font-bold text-lg mb-4 text-gray-800">Aktivitas Terbaru</h3>
                    <div class="space-y-4">
                         @forelse ($aktivitasTerbaru as $aktivitas)
                            <div class="flex items-center justify-between border-b border-gray-100 pb-3 last:border-b-0 last:pb-0">
                                <div>
                                    <p class="font-medium text-gray-800">{{ $aktivitas->user->name ?? 'User Dihapus' }}</p>
                                    <p class="text-sm text-gray-500">
                                        {{ $aktivitas->jam_keluar ? 'Absen pulang' : 'Absen masuk' }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-sm text-gray-800">
                                        {{ $aktivitas->jam_keluar ? \Carbon\Carbon::parse($aktivitas->jam_keluar)->format('H:i') : \Carbon\Carbon::parse($aktivitas->jam_masuk)->format('H:i') }}
                                    </p>
                                    @if ($aktivitas->jam_keluar)
                                        <span class="text-xs font-semibold inline-block py-1 px-2 uppercase rounded-full text-blue-600 bg-blue-200">
                                          Selesai
                                        </span>
                                    @elseif (\Carbon\Carbon::parse($aktivitas->jam_masuk)->gt(\Carbon\Carbon::parse(config('app.waktu_masuk_kantor'))))
                                        <span class="text-xs font-semibold inline-block py-1 px-2 uppercase rounded-full text-red-600 bg-red-200">
                                          Terlambat
                                        </span>
                                    @else
                                        <span class="text-xs font-semibold inline-block py-1 px-2 uppercase rounded-full text-green-600 bg-green-200">
                                          Tepat Waktu
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500">Belum ada aktivitas hari ini.</p>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        function updateHeaderClock() {
            const clockElement = document.getElementById('header-clock');
            const dateElement = document.getElementById('header-date');
            if (clockElement && dateElement) {
                const now = new Date();
                const hours = String(now.getHours()).padStart(2, '0');
                const minutes = String(now.getMinutes()).padStart(2, '0');
                const dateOptions = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
                const dateString = now.toLocaleDateString('id-ID', dateOptions);

                clockElement.textContent = `${hours}:${minutes}`;
                dateElement.textContent = dateString;
            }
        }
        setInterval(updateHeaderClock, 1000);
        updateHeaderClock();
    </script>
</x-app-layout>