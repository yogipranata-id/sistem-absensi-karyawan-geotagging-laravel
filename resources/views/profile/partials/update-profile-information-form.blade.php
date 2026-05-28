<section>
    <header class="border-b border-gray-200 pb-4 mb-6">
        <div class="flex items-center mb-2">
            <div class="w-10 h-10 bg-gradient-to-br from-plantation-100 to-plantation-200 rounded-lg flex items-center justify-center mr-3">
                <i class="fas fa-user text-plantation-600"></i>
            </div>
            <h2 class="text-2xl font-bold text-plantation-800">
                {{ __('Informasi Profile') }}
            </h2>
        </div>
        <p class="text-sm text-gray-600 ml-13">
            {{ __("Perbarui informasi profil dan alamat email akun Anda.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
        @csrf
        @method('patch')

        {{-- Name Field --}}
        <div>
            <x-input-label for="name" :value="__('Nama Lengkap')" />
            <div class="relative mt-1">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <i class="fas fa-user text-gray-400"></i>
                </div>
                <x-text-input 
                    id="name" 
                    name="name" 
                    type="text" 
                    class="pl-12 w-full" 
                    :value="old('name', $user->name)" 
                    required 
                    autofocus 
                    autocomplete="name" 
                    placeholder="Masukkan nama lengkap" />
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        {{-- Email Field --}}
        <div>
            <x-input-label for="email" :value="__('Alamat Email')" />
            <div class="relative mt-1">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <i class="fas fa-envelope text-gray-400"></i>
                </div>
                <x-text-input 
                    id="email" 
                    name="email" 
                    type="email" 
                    class="pl-12 w-full" 
                    :value="old('email', $user->email)" 
                    required 
                    autocomplete="username"
                    placeholder="nama@email.com" />
            </div>
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 p-4 bg-yellow-50 border border-yellow-200 rounded-xl">
                    <div class="flex items-start">
                        <i class="fas fa-exclamation-triangle text-yellow-600 mt-0.5 mr-3"></i>
                        <div class="flex-1">
                            <p class="text-sm text-yellow-800 mb-2">
                                {{ __('Alamat email Anda belum diverifikasi.') }}
                            </p>
                            <button 
                                form="send-verification" 
                                class="text-sm font-semibold text-yellow-700 hover:text-yellow-900 underline transition-colors">
                                {{ __('Klik di sini untuk mengirim ulang email verifikasi.') }}
                            </button>
                        </div>
                    </div>

                    @if (session('status') === 'verification-link-sent')
                        <div class="mt-3 p-3 bg-green-50 border border-green-200 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-check-circle text-green-600 mr-2"></i>
                                <p class="text-sm font-medium text-green-800">
                                    {{ __('Link verifikasi baru telah dikirim ke alamat email Anda.') }}
                                </p>
                            </div>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        {{-- Action Buttons --}}
        <div class="flex items-center justify-between pt-4 border-t border-gray-200">
            <div class="flex items-center gap-4">
                <x-primary-button>
                    <i class="fas fa-save mr-2"></i>
                    {{ __('Simpan Perubahan') }}
                </x-primary-button>

                @if (session('status') === 'profile-updated')
                    <div
                        x-data="{ show: true }"
                        x-show="show"
                        x-transition:enter="transition ease-out duration-300"
                        x-transition:enter-start="opacity-0 transform scale-90"
                        x-transition:enter-end="opacity-100 transform scale-100"
                        x-transition:leave="transition ease-in duration-300"
                        x-transition:leave-start="opacity-100 transform scale-100"
                        x-transition:leave-end="opacity-0 transform scale-90"
                        x-init="setTimeout(() => show = false, 3000)"
                        class="flex items-center px-4 py-2 bg-green-50 border border-green-200 rounded-lg">
                        <i class="fas fa-check-circle text-green-600 mr-2"></i>
                        <span class="text-sm font-medium text-green-800">{{ __('Tersimpan!') }}</span>
                    </div>
                @endif
            </div>
        </div>
    </form>
</section>