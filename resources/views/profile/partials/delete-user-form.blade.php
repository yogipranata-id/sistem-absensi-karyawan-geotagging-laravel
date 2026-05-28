<section class="space-y-6">
    <header class="border-b border-gray-200 pb-4">
        <div class="flex items-center mb-2">
            <div class="w-10 h-10 bg-gradient-to-br from-red-100 to-red-200 rounded-lg flex items-center justify-center mr-3">
                <i class="fas fa-exclamation-triangle text-red-600"></i>
            </div>
            <h2 class="text-2xl font-bold text-red-800">
                {{ __('Hapus Akun') }}
            </h2>
        </div>
        <p class="text-sm text-gray-600 ml-13">
            {{ __('Setelah akun Anda dihapus, semua sumber daya dan data akan dihapus secara permanen. Sebelum menghapus akun, harap unduh data atau informasi apa pun yang ingin Anda simpan.') }}
        </p>
    </header>

    <div class="p-4 bg-red-50 border-2 border-red-200 rounded-xl">
        <div class="flex items-start mb-4">
            <i class="fas fa-exclamation-circle text-red-600 text-xl mt-0.5 mr-3"></i>
            <div>
                <h3 class="font-bold text-red-900 mb-1">Peringatan!</h3>
                <p class="text-sm text-red-800 leading-relaxed">
                    Tindakan ini tidak dapat dibatalkan. Semua data Anda akan hilang secara permanen.
                </p>
            </div>
        </div>

        <x-danger-button
            x-data=""
            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
            class="w-full sm:w-auto">
            <i class="fas fa-trash-alt mr-2"></i>
            {{ __('Hapus Akun Saya') }}
        </x-danger-button>
    </div>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-8">
            @csrf
            @method('delete')

            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">
                    {{ __('Apakah Anda yakin?') }}
                </h2>
                <p class="text-sm text-gray-600">
                    {{ __('Tindakan ini tidak dapat dibatalkan dan semua data Anda akan dihapus secara permanen.') }}
                </p>
            </div>

            <div class="mb-6">
                <x-input-label for="password" :value="__('Konfirmasi dengan Password Anda')" />
                <div class="relative mt-2">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <i class="fas fa-lock text-gray-400"></i>
                    </div>
                    <x-text-input
                        id="password"
                        name="password"
                        type="password"
                        class="pl-12 w-full"
                        placeholder="{{ __('Masukkan password Anda') }}"
                    />
                </div>
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="flex flex-col-reverse sm:flex-row gap-3 justify-end">
                <x-secondary-button x-on:click="$dispatch('close')" class="w-full sm:w-auto justify-center">
                    <i class="fas fa-times mr-2"></i>
                    {{ __('Batal') }}
                </x-secondary-button>

                <x-danger-button class="w-full sm:w-auto justify-center">
                    <i class="fas fa-trash-alt mr-2"></i>
                    {{ __('Ya, Hapus Akun Saya') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>