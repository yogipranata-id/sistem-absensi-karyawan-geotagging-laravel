<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Manajemen Cuti Karyawan') }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('admin.leave.report') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150">
                    <i class="fas fa-file-alt mr-2"></i> Laporan
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12" x-data="{ showFilter: false, isLoading: false }" x-init="
        document.addEventListener('submit', () => isLoading = true);
        // Add listener for pagination links
        $el.addEventListener('click', (e) => {
            if (e.target.closest('a.page-link') || (e.target.tagName === 'A' && e.target.href && !e.target.target)) {
                // Check if it's a pagination link or internal link
                if (e.target.href.includes('admin/leave')) {
                    isLoading = true;
                }
            }
        });
    ">
        <!-- Loading Overlay -->
        <div x-show="isLoading" class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900 bg-opacity-50 backdrop-blur-sm" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
            <div class="bg-white p-5 rounded-lg flex items-center space-x-3 shadow-lg">
                <svg class="animate-spin h-6 w-6 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span class="text-gray-700 font-medium">Memuat data...</span>
            </div>
        </div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Notifications -->
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded shadow-sm relative" role="alert">
                    <div class="flex">
                        <div class="py-1"><svg class="fill-current h-6 w-6 text-green-500 mr-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M2.93 17.07A10 10 0 1 1 17.07 2.93 10 10 0 0 1 2.93 17.07zm12.73-1.41A8 8 0 1 0 4.34 4.34a8 8 0 0 0 11.32 11.32zM9 11V9h2v6H9v-4zm0-6h2v2H9V5z"/></svg></div>
                        <div>
                            <p class="font-bold">Sukses</p>
                            <p class="text-sm">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-sm relative" role="alert">
                    <div class="flex">
                        <div class="py-1"><svg class="fill-current h-6 w-6 text-red-500 mr-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M2.93 17.07A10 10 0 1 1 17.07 2.93 10 10 0 0 1 2.93 17.07zm12.73-1.41A8 8 0 1 0 4.34 4.34a8 8 0 0 0 11.32 11.32zM9 11V9h2v6H9v-4zm0-6h2v2H9V5z"/></svg></div>
                        <div>
                            <p class="font-bold">Error</p>
                            <p class="text-sm">{{ session('error') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Filters & Search -->
            <div class="bg-white overflow-hidden shadow-sm rounded-lg border border-gray-100">
                <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                    <h3 class="font-bold text-gray-700"><i class="fas fa-filter mr-2"></i>Filter Data</h3>
                    <button @click="showFilter = !showFilter" class="text-gray-500 hover:text-gray-700 focus:outline-none md:hidden">
                        <i class="fas fa-chevron-down" :class="{'transform rotate-180': showFilter}"></i>
                    </button>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4 items-end md:grid" :class="{'hidden': !showFilter, 'grid': showFilter}">
                    <form id="filterForm" method="GET" action="{{ route('admin.leave.index') }}" class="contents">
                        <!-- Nama Karyawan -->
                        <div class="relative">
                            <label class="block text-xs font-medium text-gray-500 mb-1">Nama Karyawan</label>
                            <input type="text" name="name" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-sm" value="{{ request('name') }}" placeholder="Cari nama..." aria-label="Filter by Name">
                        </div>

                        <!-- Status -->
                        <div class="relative">
                            <label class="block text-xs font-medium text-gray-500 mb-1">Status</label>
                            <select name="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-sm" aria-label="Filter by Status">
                                <option value="">Semua Status</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending (Menunggu)</option>
                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved (Disetujui)</option>
                                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected (Ditolak)</option>
                            </select>
                        </div>
                        
                        <!-- Departemen -->
                        <div class="relative">
                            <label class="block text-xs font-medium text-gray-500 mb-1">Departemen</label>
                            <select name="department_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-sm" onchange="document.getElementById('filterForm').submit()">
                                <option value="">Semua Departemen</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id_divisi }}" {{ request('department_id') == $dept->id_divisi ? 'selected' : '' }}>{{ $dept->nama_divisi }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Jenis Cuti -->
                        <div class="relative">
                            <label class="block text-xs font-medium text-gray-500 mb-1">Jenis Cuti</label>
                            <select name="leave_type_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-sm" onchange="document.getElementById('filterForm').submit()" aria-label="Filter by Leave Type">
                                <option value="">Semua Jenis</option>
                                @foreach($leaveTypes as $type)
                                    <option value="{{ $type->id }}" {{ request('leave_type_id') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Tanggal Mulai -->
                        <div class="relative">
                            <label class="block text-xs font-medium text-gray-500 mb-1">Dari Tanggal</label>
                            <input type="date" name="start_date" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-sm" value="{{ request('start_date') }}" onchange="document.getElementById('filterForm').submit()">
                        </div>

                        <!-- Tanggal Selesai -->
                        <div class="relative">
                            <label class="block text-xs font-medium text-gray-500 mb-1">Sampai Tanggal</label>
                            <input type="date" name="end_date" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 text-sm" value="{{ request('end_date') }}" onchange="document.getElementById('filterForm').submit()">
                        </div>

                        <div class="relative">
                                <a href="{{ route('admin.leave.index') }}" class="inline-flex items-center justify-center px-3 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition" title="Reset Filter">
                                    <i class="fas fa-undo"></i>
                                </a>
                                <button type="submit" class="inline-flex items-center justify-center bg-indigo-600 text-white px-3 py-2 rounded-md hover:bg-indigo-700 transition shadow-sm text-sm font-semibold" title="Tampilkan Filter">
                                    <i class="fas fa-search mr-2"></i> Tampilkan
                                </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Main Table -->
            <div class="bg-white overflow-hidden shadow-sm rounded-lg border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Karyawan</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden md:table-cell">Jenis Cuti</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal & Durasi</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden sm:table-cell">Dokumen</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th scope="col" class="px-6 py-3 text-end text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($requests as $req)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <!-- Karyawan -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold border border-indigo-200">
                                                    {{ substr($req->user->name, 0, 1) }}
                                                </div>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">{{ $req->user->name }}</div>
                                                <div class="text-xs text-gray-500">{{ $req->user->divisi->nama_divisi ?? 'Tanpa Divisi' }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Jenis -->
                                    <td class="px-6 py-4 whitespace-nowrap hidden md:table-cell">
                                        <div class="text-sm text-gray-900 font-medium">{{ $req->leaveType->name }}</div>
                                        <div class="text-xs text-gray-500 w-48 truncate" title="{{ $req->reason }}">{{ $req->reason }}</div>
                                    </td>

                                    <!-- Tanggal -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">
                                            {{ $req->start_date->format('d M') }} - {{ $req->end_date->format('d M Y') }}
                                        </div>
                                        <div class="text-xs text-gray-500 bg-gray-100 inline-block px-2 py-0.5 rounded mt-1">
                                            {{ $req->duration }} Hari
                                        </div>
                                    </td>

                                    <!-- Dokumen -->
                                    <td class="px-6 py-4 whitespace-nowrap hidden sm:table-cell">
                                        @if($req->document_path)
                                            <a href="{{ Storage::url($req->document_path) }}" target="_blank" class="inline-flex items-center text-sm text-blue-600 hover:text-blue-800 transition">
                                                <i class="fas fa-paperclip mr-1"></i> Lihat
                                            </a>
                                        @else
                                            <span class="text-xs text-gray-400 italic">Tidak ada</span>
                                        @endif
                                    </td>

                                    <!-- Status -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $statusClasses = [
                                                'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                                'approved' => 'bg-green-100 text-green-800 border-green-200',
                                                'rejected' => 'bg-red-100 text-red-800 border-red-200',
                                                'cancelled' => 'bg-gray-100 text-gray-800 border-gray-200',
                                            ];
                                            $statusLabel = [
                                                'pending' => 'Menunggu',
                                                'approved' => 'Disetujui',
                                                'rejected' => 'Ditolak',
                                                'cancelled' => 'Dibatalkan',
                                            ];
                                        @endphp
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full border {{ $statusClasses[$req->status] ?? 'bg-gray-100 text-gray-800' }}">
                                            {{ $statusLabel[$req->status] ?? ucfirst($req->status) }}
                                        </span>
                                    </td>

                                    <!-- Aksi -->
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <button 
                                            x-data=""
                                            x-on:click.prevent="$dispatch('open-modal', 'review-leave-{{ $req->id }}')"
                                            class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-md transition"
                                        >
                                            Detail
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center justify-center text-gray-400">
                                            <i class="fas fa-inbox text-4xl mb-3"></i>
                                            <p class="text-lg font-medium">Belum ada data pengajuan cuti.</p>
                                            <p class="text-sm">Silakan ubah filter atau tunggu pengajuan baru.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                @if($requests->hasPages())
                    <div class="bg-gray-50 px-4 py-3 border-t border-gray-200 sm:px-6">
                        {{ $requests->withQueryString()->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modals (Rendered inside loop but utilizing standard component structure) -->
    @foreach($requests as $req)
        <x-modal name="review-leave-{{ $req->id }}" focusable>
            <div class="p-6">
                <div class="flex justify-between items-start mb-4">
                    <h2 class="text-lg font-medium text-gray-900">
                        Detail Pengajuan Cuti
                    </h2>
                    <button x-on:click="$dispatch('close')" class="text-gray-400 hover:text-gray-500">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <div class="bg-gray-50 rounded-lg p-4 mb-6 space-y-3 border border-gray-100">
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="block text-gray-500 text-xs">Nama Karyawan</span>
                            <span class="font-semibold text-gray-800">{{ $req->user->name }}</span>
                        </div>
                        <div>
                            <span class="block text-gray-500 text-xs">Divisi</span>
                            <span class="font-semibold text-gray-800">{{ $req->user->divisi->nama_divisi ?? '-' }}</span>
                        </div>
                        <div>
                            <span class="block text-gray-500 text-xs">Jenis Cuti</span>
                            <span class="font-semibold text-gray-800">{{ $req->leaveType->name }}</span>
                        </div>
                        <div>
                            <span class="block text-gray-500 text-xs">Durasi</span>
                            <span class="font-semibold text-gray-800">{{ $req->duration }} Hari</span>
                        </div>
                        <div class="col-span-2">
                            <span class="block text-gray-500 text-xs">Tanggal</span>
                            <span class="font-semibold text-gray-800">{{ $req->start_date->format('d F Y') }} s/d {{ $req->end_date->format('d F Y') }}</span>
                        </div>
                        <div class="col-span-2">
                            <span class="block text-gray-500 text-xs">Alasan</span>
                            <p class="text-gray-700 mt-1 italic">"{{ $req->reason }}"</p>
                        </div>
                        @if($req->document_path)
                        <div class="col-span-2">
                            <span class="block text-gray-500 text-xs mb-1">Dokumen Pendukung</span>
                            <a href="{{ Storage::url($req->document_path) }}" target="_blank" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 transition">
                                <i class="fas fa-file-download mr-2 text-blue-500"></i> Lihat Dokumen
                            </a>
                        </div>
                        @endif
                    </div>
                </div>

                @if($req->status === 'pending')
                    <div class="mt-6 flex justify-end space-x-3" x-data="{ showReject: false }">
                        <!-- Action Buttons -->
                        <div x-show="!showReject" class="flex space-x-3 w-full justify-end">
                            <button x-on:click="showReject = true" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                <i class="fas fa-times mr-2"></i> Tolak
                            </button>
                            
                            <form action="{{ route('admin.leave.update', $req->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="approved">
                                <button type="submit" class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500 active:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150" onclick="return confirm('Apakah Anda yakin ingin menyetujui pengajuan ini? Sisa cuti karyawan akan otomatis terpotong.')">
                                    <i class="fas fa-check mr-2"></i> Setujui
                                </button>
                            </form>
                        </div>

                        <!-- Reject Form -->
                        <div x-show="showReject" class="w-full bg-red-50 p-4 rounded-md border border-red-100" x-transition>
                            <form action="{{ route('admin.leave.update', $req->id) }}" method="POST">
                                @csrf
                                <input type="hidden" name="status" value="rejected">
                                <label class="block text-sm font-medium text-red-800 mb-2">Alasan Penolakan</label>
                                <textarea name="rejection_reason" rows="2" class="w-full rounded-md border-red-300 shadow-sm focus:border-red-500 focus:ring focus:ring-red-200 focus:ring-opacity-50 text-sm mb-3" placeholder="Tuliskan alasan penolakan..." required></textarea>
                                <div class="flex justify-end space-x-2">
                                    <button type="button" x-on:click="showReject = false" class="px-3 py-1.5 bg-white text-gray-700 border border-gray-300 rounded-md text-xs font-semibold hover:bg-gray-50">Batal</button>
                                    <button type="submit" class="px-3 py-1.5 bg-red-600 text-white rounded-md text-xs font-semibold hover:bg-red-700 shadow-sm">Kirim Penolakan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="mt-6 border-t pt-4">
                        <p class="text-sm text-gray-500">
                            Status: <span class="font-bold {{ $req->status == 'approved' ? 'text-green-600' : ($req->status == 'rejected' ? 'text-red-600' : 'text-gray-600') }}">{{ ucfirst($req->status) }}</span>
                            @if($req->status == 'rejected' && $req->rejection_reason)
                                <br><span class="text-red-500 mt-1 block text-xs">Alasan: {{ $req->rejection_reason }}</span>
                            @endif
                            @if($req->approved_by)
                                <br><span class="text-xs text-gray-400">Diproses oleh Admin ID: {{ $req->approved_by }} pada {{ $req->approved_at }}</span>
                            @endif
                        </p>
                        <div class="mt-4 flex justify-end">
                            <button x-on:click="$dispatch('close')" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-md text-sm font-semibold hover:bg-gray-200">Tutup</button>
                        </div>
                    </div>
                @endif
            </div>
        </x-modal>
    @endforeach

</x-app-layout>