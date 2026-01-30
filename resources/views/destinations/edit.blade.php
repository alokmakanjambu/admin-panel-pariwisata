@extends('layouts.admin')

@section('title', 'Edit Destinasi')

@php
$breadcrumbs = ['Destinasi' => route('destinations.index'), $destination->name => route('destinations.show', $destination), 'Edit' => null];
@endphp

@section('content')
<div x-data="destinationForm()" class="max-w-5xl mx-auto">
    <!-- Progress Steps -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <template x-for="(step, index) in steps" :key="index">
                <div class="flex items-center" :class="index < steps.length - 1 ? 'flex-1' : ''">
                    <div class="flex items-center justify-center w-10 h-10 rounded-full font-semibold text-sm transition-all duration-300"
                         :class="currentStep > index ? 'bg-green-500 text-white' : (currentStep === index ? 'bg-primary-600 text-white ring-4 ring-primary-100 dark:ring-primary-900' : 'bg-gray-200 dark:bg-gray-700 text-gray-500')">
                        <i x-show="currentStep > index" class="fas fa-check"></i>
                        <span x-show="currentStep <= index" x-text="index + 1"></span>
                    </div>
                    <span class="ml-3 text-sm font-medium hidden sm:block"
                          :class="currentStep >= index ? 'text-gray-900 dark:text-white' : 'text-gray-500'" x-text="step.title"></span>
                    <div x-show="index < steps.length - 1" class="flex-1 h-1 mx-4 rounded"
                         :class="currentStep > index ? 'bg-green-500' : 'bg-gray-200 dark:bg-gray-700'"></div>
                </div>
            </template>
        </div>
    </div>

    <form action="{{ route('destinations.update', $destination) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <!-- Step 1: Basic Info -->
        <div x-show="currentStep === 0" x-transition>
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">Informasi Dasar</h2>
                
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama Destinasi <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $destination->name) }}"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-primary-500"
                               required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kategori <span class="text-red-500">*</span></label>
                        <select name="category_id" class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-primary-500" required>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $destination->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
                        <div class="flex items-center space-x-4">
                            <label class="flex items-center">
                                <input type="radio" name="status" value="active" {{ $destination->status === 'active' ? 'checked' : '' }} class="text-primary-600 focus:ring-primary-500">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">Aktif</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="status" value="inactive" {{ $destination->status === 'inactive' ? 'checked' : '' }} class="text-primary-600 focus:ring-primary-500">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">Nonaktif</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Deskripsi</label>
                        <textarea name="description" rows="5"
                                  class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-primary-500">{{ old('description', $destination->description) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 2: Location -->
        <div x-show="currentStep === 1" x-transition>
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">Lokasi & Operasional</h2>
                
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Alamat Lengkap <span class="text-red-500">*</span></label>
                        <textarea name="address" rows="2" required
                                  class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-primary-500">{{ old('address', $destination->address) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Lokasi di Peta</label>
                        <div id="map" class="h-80 rounded-xl border border-gray-200 dark:border-gray-600 z-0"></div>
                        <div class="mt-3 grid grid-cols-2 gap-4">
                            <div>
                                <label class="text-xs text-gray-500 dark:text-gray-400">Latitude</label>
                                <input type="text" name="latitude" id="latitude" value="{{ old('latitude', $destination->latitude) }}"
                                       class="w-full px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-sm text-gray-900 dark:text-gray-100">
                            </div>
                            <div>
                                <label class="text-xs text-gray-500 dark:text-gray-400">Longitude</label>
                                <input type="text" name="longitude" id="longitude" value="{{ old('longitude', $destination->longitude) }}"
                                       class="w-full px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-sm text-gray-900 dark:text-gray-100">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Jam Buka</label>
                            <input type="time" name="operating_hours[open]" value="{{ $destination->operating_hours['open'] ?? '08:00' }}"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Jam Tutup</label>
                            <input type="time" name="operating_hours[close]" value="{{ $destination->operating_hours['close'] ?? '17:00' }}"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 3: Price & Facilities -->
        <div x-show="currentStep === 2" x-transition>
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">Harga & Fasilitas</h2>
                
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Harga Tiket Masuk</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 dark:text-gray-400">Rp</span>
                            <input type="number" name="price" value="{{ old('price', $destination->price) }}" min="0"
                                   class="w-full pl-12 pr-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-4">Fasilitas Tersedia</label>
                        @foreach($facilities as $category => $items)
                        <div class="mb-4">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">{{ $category ?? 'Lainnya' }}</p>
                            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                                @foreach($items as $facility)
                                <label x-data="{ checked: {{ $destination->facilities->contains($facility->id) ? 'true' : 'false' }} }"
                                       @click="checked = !checked"
                                       class="flex items-center p-3 rounded-xl border cursor-pointer transition-all hover:border-primary-500"
                                       :class="checked ? 'bg-primary-50 dark:bg-primary-900/20 border-primary-500' : 'bg-white dark:bg-gray-700 border-gray-200 dark:border-gray-600'">
                                    <input type="checkbox" name="facilities[]" value="{{ $facility->id }}" 
                                           :checked="checked" class="hidden">
                                    <i class="fas {{ $facility->icon }} mr-2" :class="checked ? 'text-primary-500' : 'text-gray-400'"></i>
                                    <span class="text-sm" :class="checked ? 'text-primary-700 dark:text-primary-300' : 'text-gray-700 dark:text-gray-300'">{{ $facility->name }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 4: Gallery -->
        <div x-show="currentStep === 3" x-transition>
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">Galeri Foto</h2>
                
                <!-- Existing Gallery -->
                @if($destination->galleries->count() > 0)
                <div class="mb-6">
                    <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Foto yang sudah ada:</p>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @foreach($destination->galleries as $gallery)
                        <div class="relative group aspect-square">
                            <img src="{{ $gallery->image_url }}" class="w-full h-full object-cover rounded-xl">
                            @if($gallery->is_primary)
                            <span class="absolute top-2 left-2 px-2 py-1 bg-primary-500 text-white text-xs rounded-full">Utama</span>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Upload Foto Baru</label>
                    <input type="file" name="gallery[]" multiple accept="image/*"
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700">
                    <p class="mt-1 text-sm text-gray-500">Format: JPG, PNG, WEBP. Maksimal 5MB per file.</p>
                </div>
            </div>
        </div>

        <!-- Navigation Buttons -->
        <div class="flex justify-between mt-6">
            <button type="button" @click="currentStep--" x-show="currentStep > 0"
                    class="px-6 py-3 rounded-xl border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i> Sebelumnya
            </button>
            <div class="ml-auto flex space-x-3">
                <a href="{{ route('destinations.index') }}" class="px-6 py-3 rounded-xl border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                    Batal
                </a>
                <button type="button" @click="currentStep++" x-show="currentStep < steps.length - 1"
                        class="px-6 py-3 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-medium transition-colors">
                    Selanjutnya <i class="fas fa-arrow-right ml-2"></i>
                </button>
                <button type="submit" x-show="currentStep === steps.length - 1"
                        class="px-6 py-3 rounded-xl bg-green-600 hover:bg-green-700 text-white font-medium transition-colors">
                    <i class="fas fa-save mr-2"></i> Simpan Perubahan
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function destinationForm() {
    return {
        currentStep: 0,
        steps: [
            { title: 'Informasi Dasar' },
            { title: 'Lokasi & Operasional' },
            { title: 'Harga & Fasilitas' },
            { title: 'Galeri Foto' }
        ],
        init() {
            this.$nextTick(() => this.initMap());
        },
        initMap() {
            const lat = {{ $destination->latitude ?? -2.5 }};
            const lng = {{ $destination->longitude ?? 118 }};
            
            const map = L.map('map').setView([lat, lng], lat === -2.5 ? 5 : 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap'
            }).addTo(map);

            const marker = L.marker([lat, lng], { draggable: true }).addTo(map);

            marker.on('dragend', (e) => {
                const latlng = e.target.getLatLng();
                document.getElementById('latitude').value = latlng.lat.toFixed(8);
                document.getElementById('longitude').value = latlng.lng.toFixed(8);
            });

            map.on('click', (e) => {
                marker.setLatLng(e.latlng);
                document.getElementById('latitude').value = e.latlng.lat.toFixed(8);
                document.getElementById('longitude').value = e.latlng.lng.toFixed(8);
            });
        }
    };
}
</script>
@endpush
