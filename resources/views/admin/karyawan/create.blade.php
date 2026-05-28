<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Karyawan Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('admin.karyawan.store') }}" method="POST">
                        @csrf
                        
                        <div>
                            <label for="name">Nama</label>
                            <input type="text" name="name" id="name" class="block mt-1 w-full rounded-md" value="{{ old('name') }}" required>
                            @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div class="mt-4">
                            <label for="email">Email</label>
                            <input type="email" name="email" id="email" class="block mt-1 w-full rounded-md" value="{{ old('email') }}" required>
                            @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div class="mt-4">
                            <label for="id_divisi">Divisi</label>
                            <select name="id_divisi" id="id_divisi" class="block mt-1 w-full rounded-md" required>
                                <option value="">Pilih Divisi</option>
                                @foreach ($divisis as $divisi)
                                    <option value="{{ $divisi->id_divisi }}">{{ $divisi->nama_divisi }}</option>
                                @endforeach
                            </select>
                            @error('id_divisi')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        
                        <div class="mt-4">
                            <label for="alamat">Alamat</label>
                            <textarea name="alamat" id="alamat" class="block mt-1 w-full rounded-md">{{ old('alamat') }}</textarea>
                        </div>

                        <div class="mt-4">
                            <label for="no_telp">No. Telepon</label>
                            <input type="text" name="no_telp" id="no_telp" class="block mt-1 w-full rounded-md" value="{{ old('no_telp') }}">
                        </div>

                        <div class="mt-4">
                            <label for="password">Password</label>
                            <input type="password" name="password" id="password" class="block mt-1 w-full rounded-md" required>
                            @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div class="mt-4">
                            <label for="password_confirmation">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="block mt-1 w-full rounded-md" required>
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('admin.karyawan.index') }}" class="text-sm text-gray-600 hover:text-gray-900 mr-4">Batal</a>
                            <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-md">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>