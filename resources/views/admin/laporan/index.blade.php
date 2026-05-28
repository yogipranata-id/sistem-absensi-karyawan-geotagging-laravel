<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laporan Absensi Karyawan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="mb-6 p-4 bg-gray-50 rounded-lg border">
                        <form method="GET" action="{{ route('admin.laporan.index') }}" id="filterForm">
                            <input type="hidden" name="mode" id="filterMode" value="{{ $mode ?? 'monthly' }}">
                            
                            <div class="mb-4">
                                <label class="block font-medium text-sm text-gray-700 mb-2">Pilih Mode Rekapan</label>
                                <div class="flex space-x-4">
                                    <button type="button" onclick="setFilterMode('monthly')" id="btnModeMonthly" class="px-4 py-2 rounded-md text-sm font-medium transition-all {{ ($mode ?? 'monthly') === 'monthly' ? 'bg-blue-600 text-white shadow-md' : 'bg-white text-gray-700 border hover:bg-gray-50' }}">
                                        Rekap Bulanan
                                    </button>
                                    <button type="button" onclick="setFilterMode('range')" id="btnModeRange" class="px-4 py-2 rounded-md text-sm font-medium transition-all {{ ($mode ?? 'monthly') === 'range' ? 'bg-blue-600 text-white shadow-md' : 'bg-white text-gray-700 border hover:bg-gray-50' }}">
                                        Rentang Tanggal
                                    </button>
                                    <button type="button" onclick="setFilterMode('daily')" id="btnModeDaily" class="px-4 py-2 rounded-md text-sm font-medium transition-all {{ ($mode ?? 'monthly') === 'daily' ? 'bg-blue-600 text-white shadow-md' : 'bg-white text-gray-700 border hover:bg-gray-50' }}">
                                        Harian
                                    </button>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                                <div class="lg:col-span-2">
                                    <label for="search" class="block font-medium text-sm text-gray-700">Cari Karyawan (Nama)</label>
                                    <input type="text" name="search" id="search" value="{{ $search }}" placeholder="Ketik nama karyawan..." class="block mt-1 w-full rounded-md shadow-sm border-gray-300">
                                </div>

                                <!-- Mode Monthly -->
                                <div class="filter-group-monthly {{ ($mode ?? 'monthly') === 'monthly' ? '' : 'hidden opacity-50 pointer-events-none' }}">
                                    <label for="bulan" class="block font-medium text-sm text-gray-700">Bulan</label>
                                    <select name="bulan" id="bulan" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 filter-input-monthly">
                                        <option value="" {{ !$bulan ? 'selected' : '' }} disabled>-- Input Bulan --</option>
                                        @for ($m=1; $m<=12; $m++)
                                            @php $val = sprintf('%02d', $m); @endphp
                                            <option value="{{ $val }}" {{ $bulan == $val ? 'selected' : '' }}>
                                                {{ date('F', mktime(0,0,0,$m, 1)) }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="filter-group-monthly {{ ($mode ?? 'monthly') === 'monthly' ? '' : 'hidden opacity-50 pointer-events-none' }}">
                                    <label for="tahun" class="block font-medium text-sm text-gray-700">Tahun</label>
                                    <select name="tahun" id="tahun" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 filter-input-monthly">
                                        <option value="" {{ !$tahun ? 'selected' : '' }} disabled>-- Input Tahun --</option>
                                        @php $currentYear = date('Y'); @endphp
                                        @for ($y=$currentYear; $y>=$currentYear-5; $y--)
                                            <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                                        @endfor
                                    </select>
                                </div>

                                <!-- Mode Daily -->
                                <div class="filter-group-daily {{ ($mode ?? 'monthly') === 'daily' ? '' : 'hidden opacity-50 pointer-events-none' }}">
                                    <label for="tanggal" class="block font-medium text-sm text-gray-700">Pilih Tanggal</label>
                                    <input type="date" name="tanggal" id="tanggal" value="{{ $tanggal ?? '' }}" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 filter-input-daily">
                                </div>

                                <!-- Mode Range -->
                                <div class="filter-group-range {{ ($mode ?? 'monthly') === 'range' ? '' : 'hidden opacity-50 pointer-events-none' }}">
                                    <label for="tanggal_mulai" class="block font-medium text-sm text-gray-700">Mulai</label>
                                    <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="{{ $tanggal_mulai ?? '' }}" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 filter-input-range">
                                </div>
                                <div class="filter-group-range {{ ($mode ?? 'monthly') === 'range' ? '' : 'hidden opacity-50 pointer-events-none' }}">
                                    <label for="tanggal_akhir" class="block font-medium text-sm text-gray-700">Akhir</label>
                                    <input type="date" name="tanggal_akhir" id="tanggal_akhir" value="{{ $tanggal_akhir ?? '' }}" class="block mt-1 w-full rounded-md shadow-sm border-gray-300 filter-input-range">
                                </div>
                            </div>

                            <div class="mt-4 flex flex-col md:flex-row space-y-2 md:space-y-0 md:space-x-2">
                                <button type="submit" class="inline-flex items-center justify-center px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition shadow-sm font-semibold">
                                    <span id="btnText">Filter Data</span>
                                    <svg id="loadingSpinner" class="hidden animate-spin ml-2 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </button>
                                <a href="{{ route('admin.laporan.index') }}" class="inline-flex items-center justify-center px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition font-medium border border-gray-300">
                                    Reset Filter
                                </a>
                                <a href="{{ route('admin.laporan.cetak', array_merge(request()->query(), ['stream' => 1])) }}" target="_blank" class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-500 transition shadow-sm font-semibold">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                    Preview PDF
                                </a>
                                <a href="{{ route('admin.laporan.cetak', request()->query()) }}" target="_blank" class="inline-flex items-center justify-center px-4 py-2 bg-green-700 text-white rounded-md hover:bg-green-600 transition shadow-sm font-semibold">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    Export PDF
                                </a>
                            </div>
                        </form>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Karyawan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jam Masuk</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jam Keluar</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse ($absensi->flatten() as $data)
                                    <tr>
                                        <td class="px-6 py-4">{{ $data->user->name }}</td>
                                        <td class="px-6 py-4">{{ \Carbon\Carbon::parse($data->tanggal)->isoFormat('D MMMM YYYY') }}</td>
                                        <td class="px-6 py-4">{{ $data->jam_masuk }}</td>
                                        <td class="px-6 py-4">{{ $data->jam_keluar ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-4 text-center">Tidak ada data absensi untuk periode ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function setFilterMode(mode) {
            document.getElementById('filterMode').value = mode;
            
            // Update button styles
            const modes = ['monthly', 'range', 'daily'];
            modes.forEach(m => {
                const btn = document.getElementById('btnMode' + m.charAt(0).toUpperCase() + m.slice(1));
                const groups = document.querySelectorAll('.filter-group-' + m);
                const inputs = document.querySelectorAll('.filter-input-' + m);
                
                if (m === mode) {
                    btn.classList.add('bg-blue-600', 'text-white', 'shadow-md');
                    btn.classList.remove('bg-white', 'text-gray-700', 'border');
                    groups.forEach(g => {
                        g.classList.remove('hidden', 'opacity-50', 'pointer-events-none');
                    });
                    inputs.forEach(i => {
                        i.disabled = false;
                    });
                } else {
                    btn.classList.remove('bg-blue-600', 'text-white', 'shadow-md');
                    btn.classList.add('bg-white', 'text-gray-700', 'border');
                    groups.forEach(g => {
                        g.classList.add('hidden', 'opacity-50', 'pointer-events-none');
                    });
                    inputs.forEach(i => {
                        i.disabled = true;
                        // Optional: Reset value when disabled
                        // i.value = '';
                    });
                }
            });
        }

        document.getElementById('filterForm').addEventListener('submit', function(e) {
            const mode = document.getElementById('filterMode').value;
            let isValid = true;

            if (mode === 'monthly') {
                const bulan = document.getElementById('bulan').value;
                const tahun = document.getElementById('tahun').value;
                if (!bulan || !tahun) {
                    alert('Silakan pilih bulan dan tahun.');
                    isValid = false;
                }
            } else if (mode === 'daily') {
                const tanggal = document.getElementById('tanggal').value;
                if (!tanggal) {
                    alert('Silakan pilih tanggal.');
                    isValid = false;
                }
            } else if (mode === 'range') {
                const tglMulai = document.getElementById('tanggal_mulai').value;
                const tglAkhir = document.getElementById('tanggal_akhir').value;
                if (!tglMulai || !tglAkhir) {
                    alert('Silakan pilih rentang tanggal lengkap.');
                    isValid = false;
                }
            }

            if (!isValid) {
                e.preventDefault();
                return false;
            }

            document.getElementById('btnText').textContent = 'Memproses...';
            document.getElementById('loadingSpinner').classList.remove('hidden');
        });

        // Initialize on load
        window.addEventListener('load', () => {
            const currentMode = document.getElementById('filterMode').value;
            setFilterMode(currentMode);
        });
    </script>
</x-app-layout>