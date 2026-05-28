<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-gradient-to-br from-plantation-500 to-plantation-600 rounded-xl flex items-center justify-center mr-4 shadow-lg">
                    <i class="fas fa-user-circle text-white text-2xl"></i>
                </div>
                <div>
                    <h2 class="font-bold text-2xl text-plantation-800 leading-tight">
                        {{ __('Pengaturan Profile') }}
                    </h2>
                    <p class="text-sm text-gray-600 mt-1">Kelola informasi akun dan keamanan Anda</p>
                </div>
            </div>
            <a href="{{ route('dashboard') }}" class="hidden sm:inline-flex items-center px-4 py-2 bg-white border-2 border-plantation-300 rounded-lg text-sm font-semibold text-plantation-700 hover:bg-plantation-50 hover:border-plantation-400 transition-all">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            {{-- Profile Information Card --}}
            <div class="bg-white shadow-lg sm:rounded-2xl overflow-hidden border border-gray-100 hover:shadow-xl transition-shadow duration-300">
                <div class="p-6 sm:p-8">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            {{-- Update Password Card --}}
            <div class="bg-white shadow-lg sm:rounded-2xl overflow-hidden border border-gray-100 hover:shadow-xl transition-shadow duration-300">
                <div class="p-6 sm:p-8">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            {{-- Delete Account Card --}}
            <div class="bg-white shadow-lg sm:rounded-2xl overflow-hidden border border-red-100 hover:shadow-xl transition-shadow duration-300">
                <div class="p-6 sm:p-8">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>

    {{-- Back Button for Mobile --}}
    <div class="sm:hidden fixed bottom-6 right-6">
        <a href="{{ route('dashboard') }}" class="flex items-center justify-center w-14 h-14 bg-plantation-600 text-white rounded-full shadow-lg hover:bg-plantation-700 transition-all">
            <i class="fas fa-arrow-left text-lg"></i>
        </a>
    </div>
</x-app-layout>