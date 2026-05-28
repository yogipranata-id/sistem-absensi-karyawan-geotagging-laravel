<x-guest-layout>
    {{-- Page Title --}}
    <div class="mb-8 text-center">
        <div class="w-16 h-16 bg-plantation-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-key text-plantation-600 text-2xl"></i>
        </div>
        <h2 class="text-3xl font-bold text-plantation-800 mb-2">Lupa Password?</h2>
        <p class="text-gray-600">
            Tidak masalah! Masukkan email Anda dan kami akan mengirimkan link untuk mereset password.
        </p>
    </div>

    {{-- Session Status --}}
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
        @csrf

        {{-- Email Input --}}
        <div>
            <x-input-label for="email" :value="__('Alamat Email')" />
            <div class="relative mt-1">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <i class="fas fa-envelope text-gray-400"></i>
                </div>
                <x-text-input 
                    id="email" 
                    class="pl-12 w-full" 
                    type="email" 
                    name="email" 
                    :value="old('email')" 
                    required 
                    autofocus
                    placeholder="Contoh: admin@example.com" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- Submit Button --}}
        <div class="pt-2">
            <x-primary-button class="w-full justify-center py-4 text-base">
                <i class="fas fa-paper-plane mr-2"></i>
                {{ __('Kirim Link Reset Password') }}
            </x-primary-button>
        </div>

        {{-- Back to Login --}}
        <div class="text-center">
            <a href="{{ route('login') }}" class="inline-flex items-center text-sm text-plantation-600 hover:text-plantation-800 font-medium transition-colors">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali ke halaman login
            </a>
        </div>
    </form>
</x-guest-layout>
