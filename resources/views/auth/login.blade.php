<x-guest-layout>
    {{-- Page Title --}}
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-plantation-800 mb-2">Selamat Datang!</h2>
        <p class="text-gray-600">Silakan masuk ke akun Anda</p>
    </div>

    {{-- Session Status --}}
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        {{-- Email Input --}}
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <i class="fas fa-envelope text-gray-400"></i>
                </div>
                <x-text-input 
                    id="email" 
                    class="pl-12" 
                    type="email" 
                    name="email" 
                    :value="old('email')" 
                    required 
                    autofocus 
                    autocomplete="username"
                    placeholder="Contoh: admin@example.com" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- Password Input --}}
        <div>
            <x-input-label for="password" :value="__('Password')" />
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <i class="fas fa-lock text-gray-400"></i>
                </div>
                <x-text-input 
                    id="password" 
                    class="pl-12"
                    type="password"
                    name="password"
                    required 
                    autocomplete="current-password"
                    placeholder="••••••••" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- Remember Me & Forgot Password --}}
        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                <input 
                    id="remember_me" 
                    type="checkbox" 
                    class="rounded border-gray-300 text-plantation-600 shadow-sm focus:ring-plantation-500 focus:ring-offset-0 cursor-pointer transition" 
                    name="remember">
                <span class="ml-2 text-sm text-gray-700 group-hover:text-plantation-700 transition">
                    {{ __('Ingat saya') }}
                </span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-plantation-600 hover:text-plantation-800 font-medium transition-colors" 
                   href="{{ route('password.request') }}">
                    {{ __('Lupa password?') }}
                </a>
            @endif
        </div>

        {{-- Submit Button --}}
        <div class="pt-2">
            <x-primary-button class="w-full justify-center py-4 text-base">
                <i class="fas fa-sign-in-alt mr-2"></i>
                {{ __('Masuk') }}
            </x-primary-button>
        </div>

        {{-- Info Text --}}
        <div class="mt-6 p-4 bg-plantation-50 border border-plantation-200 rounded-xl">
            <div class="flex items-start">
                <i class="fas fa-info-circle text-plantation-600 mt-0.5 mr-3"></i>
                <p class="text-sm text-plantation-700 leading-relaxed">
                    Akun hanya dapat dibuat oleh Administrator. Hubungi admin jika Anda memerlukan akses ke sistem.
                </p>
            </div>
        </div>
    </form>
</x-guest-layout>
