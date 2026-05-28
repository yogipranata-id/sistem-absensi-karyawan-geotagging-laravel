<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Data Divisi') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{-- Form akan dikirim ke route 'admin.divisi.update' dengan parameter ID divisi --}}
                    <form action="{{ route('admin.divisi.update', $divisi->id_divisi) }}" method="POST">
                        @csrf
                        @method('PUT') {{-- Memberitahu Laravel bahwa ini adalah request UPDATE --}}

                        <div>
                            <label for="nama_divisi" class="block font-medium text-sm text-gray-700">Nama Divisi</label>
                            
                            {{-- Mengisi input dengan data lama atau data dari database --}}
                            <input 
                                type="text" 
                                name="nama_divisi" 
                                id="nama_divisi" 
                                class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" 
                                value="{{ old('nama_divisi', $divisi->nama_divisi) }}" 
                                required>
                            
                            {{-- Menampilkan pesan error jika validasi gagal --}}
                            @error('nama_divisi')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('admin.divisi.index') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">
                                Batal
                            </a>
                            <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700">
                                Perbarui
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>