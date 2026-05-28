<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pengaturan Geotagging') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if (session('success'))
                        <div class="mb-4 font-medium text-sm text-green-600">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.geotagging.update') }}">
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <div class="mb-4">
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" name="is_enabled" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" {{ $setting->is_enabled ? 'checked' : '' }}>
                                        <span class="ms-2 text-sm text-gray-600">{{ __('Aktifkan Pembatasan Geotagging') }}</span>
                                    </label>
                                </div>

                                <div class="mb-4">
                                    <x-input-label for="location_name" :value="__('Nama Lokasi')" />
                                    <x-text-input id="location_name" name="location_name" type="text" class="mt-1 block w-full" :value="old('location_name', $setting->location_name)" placeholder="Contoh: Jl. Contoh No. 123, Pekanbaru" />
                                    <x-input-error class="mt-2" :messages="$errors->get('location_name')" />
                                </div>

                                <div class="mb-4">
                                    <x-input-label for="radius" :value="__('Radius Absensi (Meter)')" />
                                    <x-text-input id="radius" name="radius" type="number" class="mt-1 block w-full" :value="old('radius', $setting->radius)" required />
                                    <p class="text-xs text-gray-500 mt-1">Karyawan hanya bisa absen jika berada dalam radius ini dari titik pusat.</p>
                                    <x-input-error class="mt-2" :messages="$errors->get('radius')" />
                                </div>

                                <div class="grid grid-cols-2 gap-4 mb-4">
                                    <div>
                                        <x-input-label for="latitude" :value="__('Latitude')" />
                                        <x-text-input id="latitude" name="latitude" type="text" class="mt-1 block w-full" :value="old('latitude', $setting->latitude)" required readonly />
                                        <x-input-error class="mt-2" :messages="$errors->get('latitude')" />
                                    </div>
                                    <div>
                                        <x-input-label for="longitude" :value="__('Longitude')" />
                                        <x-text-input id="longitude" name="longitude" type="text" class="mt-1 block w-full" :value="old('longitude', $setting->longitude)" required readonly />
                                        <x-input-error class="mt-2" :messages="$errors->get('longitude')" />
                                    </div>
                                </div>

                                <div class="flex items-center gap-4">
                                    <x-primary-button>{{ __('Simpan Pengaturan') }}</x-primary-button>
                                </div>
                            </div>

                            <div>
                                <h3 class="text-sm font-medium text-gray-700 mb-2">Pilih Lokasi di Peta</h3>
                                <p class="text-xs text-gray-500 mb-2">Geser penanda (marker) untuk menentukan titik pusat lokasi absensi.</p>
                                <div id="map" class="w-full h-96 rounded-lg border border-gray-300"></div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Leaflet CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const latInput = document.getElementById('latitude');
            const lngInput = document.getElementById('longitude');
            const radiusInput = document.getElementById('radius');

            const initialLat = parseFloat(latInput.value) || {{ config('app.office_latitude') }};
            const initialLng = parseFloat(lngInput.value) || {{ config('app.office_longitude') }};
            const initialRadius = parseInt(radiusInput.value) || {{ config('app.max_attendance_radius_meters') }};

            const map = L.map('map').setView([initialLat, initialLng], 15);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            let marker = L.marker([initialLat, initialLng], {
                draggable: true
            }).addTo(map);

            let circle = L.circle([initialLat, initialLng], {
                color: 'blue',
                fillColor: '#30f',
                fillOpacity: 0.2,
                radius: initialRadius
            }).addTo(map);

            marker.on('dragend', function(event) {
                const position = marker.getLatLng();
                latInput.value = position.lat.toFixed(8);
                lngInput.value = position.lng.toFixed(8);
                circle.setLatLng(position);
                map.panTo(position);
            });

            radiusInput.addEventListener('input', function() {
                const radius = parseInt(this.value) || 0;
                circle.setRadius(radius);
            });

            map.on('click', function(e) {
                marker.setLatLng(e.latlng);
                circle.setLatLng(e.latlng);
                latInput.value = e.latlng.lat.toFixed(8);
                lngInput.value = e.latlng.lng.toFixed(8);
            });
        });
    </script>
</x-app-layout>
