<nav x-data="{ open: false }" class="bg-green-800 border-b border-green-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center">
                        <img src="{{ asset('images/logo.jpg') }}" alt="{{ config('app.name') }}" class="block h-10 w-10 rounded-full object-cover bg-white">
                        <span class="ml-3 hidden lg:block text-sm font-semibold text-green-50">
                            {{ config('app.name') }}
                        </span>
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-green-100 hover:text-white focus:border-yellow-300">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    @if(Auth::user()->role == 'admin')
                    <x-nav-link :href="route('admin.divisi.index')" :active="request()->routeIs('admin.divisi.*')" class="text-green-100 hover:text-white focus:border-yellow-300">
                        {{ __('Divisi') }}
                    </x-nav-link>
                    <x-nav-link :href="route('admin.karyawan.index')" :active="request()->routeIs('admin.karyawan.*')" class="text-green-100 hover:text-white focus:border-yellow-300">
                        {{ __('Karyawan') }}
                    </x-nav-link>
                    <x-nav-link :href="route('admin.geotagging.index')" :active="request()->routeIs('admin.geotagging.*')" class="text-green-100 hover:text-white focus:border-yellow-300">
                        {{ __('Geotagging') }}
                    </x-nav-link>
                    <x-nav-link :href="route('admin.laporan.index')" :active="request()->routeIs('admin.laporan.*')" class="text-green-100 hover:text-white focus:border-yellow-300">
                        {{ __('Laporan') }}
                    </x-nav-link>
                    <x-nav-link :href="route('admin.leave.index')" :active="request()->routeIs('admin.leave.*')" class="text-green-100 hover:text-white focus:border-yellow-300">
                        {{ __('Manajemen Cuti') }}
                    </x-nav-link>
                    @endif
                    @if(Auth::user()->role == 'karyawan')
                    <x-nav-link :href="route('karyawan.riwayat.index')" :active="request()->routeIs('karyawan.riwayat.*')" class="text-green-100 hover:text-white focus:border-yellow-300">
                        {{ __('Riwayat Absensi') }}
                    </x-nav-link>
                    <x-nav-link :href="route('leave.index')" :active="request()->routeIs('leave.*')" class="text-green-100 hover:text-white focus:border-yellow-300">
                        {{ __('Cuti & Izin') }}
                    </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-green-700 hover:text-gray-200 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1"><svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg></div>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">{{ __('Log Out') }}</x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-green-300 hover:text-white hover:bg-green-700 focus:outline-none focus:bg-green-700 focus:text-white transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                class="text-green-100 hover:text-white focus:border-amber-400">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            @if (Auth::user()->role == 'admin')
                <x-responsive-nav-link :href="route('admin.divisi.index')" :active="request()->routeIs('admin.divisi.*')"
                    class="text-green-100 hover:text-white focus:border-amber-400">
                    {{ __('Divisi') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.karyawan.index')" :active="request()->routeIs('admin.karyawan.*')"
                    class="text-green-100 hover:text-white focus:border-amber-400">
                    {{ __('Karyawan') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.laporan.index')" :active="request()->routeIs('admin.laporan.*')"
                    class="text-green-100 hover:text-white focus:border-amber-400">
                    {{ __('Laporan') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.leave.index')" :active="request()->routeIs('admin.leave.*')"
                    class="text-green-100 hover:text-white focus:border-amber-400">
                    {{ __('Manajemen Cuti') }}
                </x-responsive-nav-link>
            @endif

            @if (Auth::user()->role == 'karyawan')
                <x-responsive-nav-link :href="route('karyawan.riwayat.index')" :active="request()->routeIs('karyawan.riwayat.*')"
                    class="text-green-100 hover:text-white focus:border-amber-400">
                    {{ __('Riwayat Absensi') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('leave.index')" :active="request()->routeIs('leave.*')"
                    class="text-green-100 hover:text-white focus:border-amber-400">
                    {{ __('Cuti & Izin') }}
                </x-responsive-nav-link>
            @endif

        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200 dark:border-gray-600">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800 dark:text-gray-200">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')"
                class="text-green-100 hover:text-white focus:border-amber-400">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();"
                                        class="text-green-100 hover:text-white focus:border-amber-400">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
