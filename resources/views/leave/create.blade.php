<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Ajukan Cuti Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm rounded-lg">
                <div class="p-8 text-gray-900">
                    <div class="mb-6 border-b pb-4">
                        <h3 class="text-lg font-bold text-gray-800">Form Pengajuan Cuti/Izin</h3>
                        <p class="text-sm text-gray-500">Silakan lengkapi data di bawah ini.</p>
                    </div>

                    <form action="{{ route('leave.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        
                        <!-- Jenis Cuti -->
                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-2" for="leave_type_id">
                                Jenis Cuti <span class="text-red-500">*</span>
                            </label>
                            <select name="leave_type_id" id="leave_type_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200 focus:ring-opacity-50 transition duration-150 ease-in-out" required onchange="toggleDocument(this)">
                                <option value="">-- Pilih Jenis Cuti --</option>
                                @foreach($types as $type)
                                    <option value="{{ $type->id }}" data-requires-doc="{{ $type->requires_document }}">{{ $type->name }}</option>
                                @endforeach
                            </select>
                            @error('leave_type_id') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Start Date -->
                            <div>
                                <label class="block text-gray-700 text-sm font-semibold mb-2" for="start_date">
                                    Tanggal Mulai <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="start_date" id="start_date" class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200 focus:ring-opacity-50 transition duration-150 ease-in-out" required min="{{ date('Y-m-d') }}">
                                @error('start_date') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
                            </div>

                            <!-- End Date -->
                            <div>
                                <label class="block text-gray-700 text-sm font-semibold mb-2" for="end_date">
                                    Tanggal Selesai <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="end_date" id="end_date" class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200 focus:ring-opacity-50 transition duration-150 ease-in-out" required min="{{ date('Y-m-d') }}">
                                @error('end_date') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <!-- Reason -->
                        <div>
                            <label class="block text-gray-700 text-sm font-semibold mb-2" for="reason">
                                Alasan <span class="text-red-500">*</span>
                            </label>
                            <textarea name="reason" id="reason" rows="4" class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring focus:ring-green-200 focus:ring-opacity-50 transition duration-150 ease-in-out" required placeholder="Jelaskan alasan pengajuan cuti Anda..."></textarea>
                            @error('reason') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Document -->
                        <div id="document-container" style="display: none;" class="bg-yellow-50 p-4 rounded-md border border-yellow-200">
                            <label class="block text-gray-800 text-sm font-bold mb-2" for="document">
                                Dokumen Pendukung (PDF/JPG/PNG) <span class="text-red-500">*</span>
                            </label>
                            <input type="file" name="document" id="document" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100 transition">
                            <p class="text-xs text-gray-600 mt-2">Maksimal ukuran file: 2MB.</p>
                            @error('document') <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex items-center justify-end pt-4 border-t">
                            <a href="{{ route('leave.index') }}" class="text-gray-600 hover:text-gray-800 font-medium mr-4">Batal</a>
                            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-md shadow-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-150 ease-in-out">
                                Kirim Pengajuan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleDocument(select) {
            const option = select.options[select.selectedIndex];
            const requiresDoc = option.getAttribute('data-requires-doc');
            const docContainer = document.getElementById('document-container');
            const docInput = document.getElementById('document');

            if (requiresDoc == '1') {
                docContainer.style.display = 'block';
                docInput.required = true;
            } else {
                docContainer.style.display = 'none';
                docInput.required = false;
            }
        }
    </script>
</x-app-layout>
