@extends('layouts.admin')

@section('title', 'Tambah Destinasi')

@php
$breadcrumbs = ['Destinasi' => route('destinations.index'), 'Tambah' => null];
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

    <form action="{{ route('destinations.store') }}" method="POST" enctype="multipart/form-data" @submit="handleSubmit">
        @csrf
        
        <!-- Step 1: Basic Info -->
        <div x-show="currentStep === 0" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-x-4" x-transition:enter-end="opacity-100 transform translate-x-0">
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">Informasi Dasar</h2>
                
                <div class="space-y-6">
                    <!-- Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama Destinasi <span class="text-red-500">*</span></label>
                        <input type="text" name="name" x-model="form.name" @input="generateSlug"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all"
                               placeholder="Contoh: Pantai Kuta" required>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Slug: <span x-text="form.slug || '-'" class="font-mono"></span></p>
                    </div>

                    <!-- Category -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kategori <span class="text-red-500">*</span></label>
                        <select name="category_id" x-model="form.category_id" class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-primary-500" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
                        <div class="flex items-center space-x-4">
                            <label class="flex items-center">
                                <input type="radio" name="status" value="active" x-model="form.status" class="text-primary-600 focus:ring-primary-500" checked>
                                <span class="ml-2 text-gray-700 dark:text-gray-300">Aktif</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="status" value="inactive" x-model="form.status" class="text-primary-600 focus:ring-primary-500">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">Nonaktif</span>
                            </label>
                        </div>
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Deskripsi</label>
                        <textarea name="description" x-model="form.description" rows="5"
                                  class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-primary-500"
                                  placeholder="Deskripsikan destinasi wisata ini..."></textarea>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400"><span x-text="(form.description || '').length"></span> / 2000 karakter</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 2: Location & Operating Hours -->
        <div x-show="currentStep === 1" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-x-4" x-transition:enter-end="opacity-100 transform translate-x-0">
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">Lokasi & Operasional</h2>
                
                <div class="space-y-6">
                    <!-- Address -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Alamat Lengkap <span class="text-red-500">*</span></label>
                        <textarea name="address" x-model="form.address" rows="2"
                                  class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-primary-500"
                                  placeholder="Jl. Contoh No. 123, Kota, Provinsi" required></textarea>
                    </div>

                    <!-- Map -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Lokasi di Peta</label>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">Klik pada peta atau geser marker untuk menentukan lokasi</p>
                        <div id="map" class="h-80 rounded-xl border border-gray-200 dark:border-gray-600 z-0"></div>
                        <div class="mt-3 grid grid-cols-2 gap-4">
                            <div>
                                <label class="text-xs text-gray-500 dark:text-gray-400">Latitude</label>
                                <input type="text" name="latitude" x-model="form.latitude" readonly
                                       class="w-full px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-sm text-gray-900 dark:text-gray-100">
                            </div>
                            <div>
                                <label class="text-xs text-gray-500 dark:text-gray-400">Longitude</label>
                                <input type="text" name="longitude" x-model="form.longitude" readonly
                                       class="w-full px-3 py-2 rounded-lg border border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-sm text-gray-900 dark:text-gray-100">
                            </div>
                        </div>
                    </div>

                    <!-- Operating Hours -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Jam Buka</label>
                            <input type="time" name="operating_hours[open]" x-model="form.operating_hours.open"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-primary-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Jam Tutup</label>
                            <input type="time" name="operating_hours[close]" x-model="form.operating_hours.close"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-primary-500">
                        </div>
                    </div>

                    <!-- Operating Days -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Hari Operasional</label>
                        <div class="flex flex-wrap gap-3">
                            <template x-for="day in ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu']">
                                <label class="flex items-center px-4 py-2 rounded-xl border cursor-pointer transition-all"
                                       :class="form.operating_days.includes(day) ? 'bg-primary-50 dark:bg-primary-900/20 border-primary-500 text-primary-600' : 'bg-white dark:bg-gray-700 border-gray-200 dark:border-gray-600'">
                                    <input type="checkbox" :value="day" x-model="form.operating_days" class="hidden">
                                    <span x-text="day" class="text-sm"></span>
                                </label>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 3: Price & Facilities -->
        <div x-show="currentStep === 2" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-x-4" x-transition:enter-end="opacity-100 transform translate-x-0">
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">Harga & Fasilitas</h2>
                
                <div class="space-y-6">
                    <!-- Price -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Harga Tiket Masuk <span class="text-red-500">*</span></label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500">Rp</span>
                            <input type="number" name="price" x-model="form.price" min="0" step="1000"
                                   class="w-full pl-12 pr-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-primary-500"
                                   placeholder="0" required>
                        </div>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Isi 0 jika gratis</p>
                    </div>

                    <!-- Facilities -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-4">Fasilitas Tersedia</label>
                        @foreach($facilities as $category => $items)
                        <div class="mb-4">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">{{ $category ?? 'Lainnya' }}</p>
                            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3">
                                @foreach($items as $facility)
                                <label class="flex items-center p-3 rounded-xl border cursor-pointer transition-all hover:border-primary-500"
                                       :class="form.facilities.includes('{{ $facility->id }}') ? 'bg-primary-50 dark:bg-primary-900/20 border-primary-500' : 'bg-white dark:bg-gray-700 border-gray-200 dark:border-gray-600'">
                                    <input type="checkbox" name="facilities[]" value="{{ $facility->id }}" x-model="form.facilities" class="hidden">
                                    <i class="fas {{ $facility->icon }} text-primary-500 mr-2"></i>
                                    <span class="text-sm text-gray-700 dark:text-gray-300">{{ $facility->name }}</span>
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
        <div x-show="currentStep === 3" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-x-4" x-transition:enter-end="opacity-100 transform translate-x-0">
            <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-6">Galeri Foto</h2>
                
                <div class="space-y-6">
                    <!-- Dropzone -->
                    <div id="dropzone" class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl p-8 text-center hover:border-primary-500 transition-colors cursor-pointer">
                        <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-4"></i>
                        <p class="text-gray-600 dark:text-gray-400">Drag & drop foto di sini atau klik untuk upload</p>
                        <p class="text-sm text-gray-500 mt-2">Format: JPG, PNG, WEBP. Maksimal 5MB per file</p>
                        <input type="file" name="gallery[]" multiple accept="image/*" class="hidden" @change="handleFileSelect">
                    </div>

                    <!-- Preview -->
                    <div x-show="previewImages.length > 0" class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <template x-for="(image, index) in previewImages" :key="index">
                            <div class="relative group">
                                <img :src="image.url" class="w-full h-32 object-cover rounded-xl">
                                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity rounded-xl flex items-center justify-center">
                                    <button type="button" @click="removeImage(index)" class="p-2 bg-red-500 text-white rounded-full hover:bg-red-600">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                                <span x-show="index === 0" class="absolute top-2 left-2 px-2 py-1 bg-primary-500 text-white text-xs rounded-full">Utama</span>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation Buttons -->
        <div class="flex justify-between mt-6">
            <button type="button" @click="prevStep" x-show="currentStep > 0"
                    class="px-6 py-3 rounded-xl border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                <i class="fas fa-arrow-left mr-2"></i> Sebelumnya
            </button>
            <div class="ml-auto flex space-x-3">
                <a href="{{ route('destinations.index') }}" class="px-6 py-3 rounded-xl border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                    Batal
                </a>
                <button type="button" @click="nextStep" x-show="currentStep < steps.length - 1"
                        class="px-6 py-3 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-medium transition-colors ripple">
                    Selanjutnya <i class="fas fa-arrow-right ml-2"></i>
                </button>
                <button type="submit" x-show="currentStep === steps.length - 1"
                        class="px-6 py-3 rounded-xl bg-green-600 hover:bg-green-700 text-white font-medium transition-colors ripple">
                    <i class="fas fa-save mr-2"></i> Simpan Destinasi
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
        form: {
            name: '',
            slug: '',
            category_id: '',
            status: 'active',
            description: '',
            address: '',
            latitude: '',
            longitude: '',
            operating_hours: { open: '08:00', close: '17:00' },
            operating_days: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
            price: 0,
            facilities: []
        },
        previewImages: [],
        map: null,
        marker: null,

        init() {
            this.$nextTick(() => {
                this.initMap();
                this.initDropzone();
            });
        },

        generateSlug() {
            this.form.slug = this.form.name
                .toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
        },

        initMap() {
            // Default center: Indonesia
            this.map = L.map('map').setView([-2.5, 118], 5);
            
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap'
            }).addTo(this.map);

            this.marker = L.marker([-2.5, 118], { draggable: true }).addTo(this.map);

            this.marker.on('dragend', (e) => {
                const latlng = e.target.getLatLng();
                this.form.latitude = latlng.lat.toFixed(8);
                this.form.longitude = latlng.lng.toFixed(8);
            });

            this.map.on('click', (e) => {
                this.marker.setLatLng(e.latlng);
                this.form.latitude = e.latlng.lat.toFixed(8);
                this.form.longitude = e.latlng.lng.toFixed(8);
            });

            // Fix map rendering issue when shown
            setTimeout(() => this.map.invalidateSize(), 100);
        },

        initDropzone() {
            const dropzone = document.getElementById('dropzone');
            const input = dropzone.querySelector('input[type="file"]');

            dropzone.addEventListener('click', () => input.click());
            dropzone.addEventListener('dragover', (e) => {
                e.preventDefault();
                dropzone.classList.add('border-primary-500', 'bg-primary-50');
            });
            dropzone.addEventListener('dragleave', () => {
                dropzone.classList.remove('border-primary-500', 'bg-primary-50');
            });
            dropzone.addEventListener('drop', (e) => {
                e.preventDefault();
                dropzone.classList.remove('border-primary-500', 'bg-primary-50');
                this.handleFiles(e.dataTransfer.files);
            });
        },

        handleFileSelect(e) {
            this.handleFiles(e.target.files);
        },

        handleFiles(files) {
            Array.from(files).forEach(file => {
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.previewImages.push({
                            file: file,
                            url: e.target.result
                        });
                    };
                    reader.readAsDataURL(file);
                }
            });
        },

        removeImage(index) {
            this.previewImages.splice(index, 1);
        },

        nextStep() {
            if (this.validateCurrentStep()) {
                this.currentStep++;
                if (this.currentStep === 1) {
                    setTimeout(() => this.map.invalidateSize(), 100);
                }
            }
        },

        prevStep() {
            this.currentStep--;
        },

        validateCurrentStep() {
            // Basic validation
            if (this.currentStep === 0) {
                if (!this.form.name || !this.form.category_id) {
                    Swal.fire('Perhatian', 'Nama dan Kategori wajib diisi!', 'warning');
                    return false;
                }
            }
            if (this.currentStep === 1) {
                if (!this.form.address) {
                    Swal.fire('Perhatian', 'Alamat wajib diisi!', 'warning');
                    return false;
                }
            }
            return true;
        },

        handleSubmit(e) {
            if (!this.validateCurrentStep()) {
                e.preventDefault();
            }
        }
    };
}
</script>
@endpush
