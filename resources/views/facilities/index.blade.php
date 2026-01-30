@extends('layouts.admin')

@section('title', 'Fasilitas')

@php
$breadcrumbs = ['Fasilitas' => null];
@endphp

@section('header')
<div class="flex flex-col md:flex-row md:items-center md:justify-between">
    <div>
        <h1 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-white">Fasilitas</h1>
        <p class="mt-1 text-gray-500 dark:text-gray-400">Kelola fasilitas yang tersedia di destinasi wisata</p>
    </div>
    <div class="mt-4 md:mt-0">
        <button onclick="window.dispatchEvent(new CustomEvent('open-facility-modal'))" class="inline-flex items-center px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-xl transition-colors duration-200 ripple">
            <i class="fas fa-plus mr-2"></i>
            Tambah Fasilitas
        </button>
    </div>
</div>
@endsection

@section('content')
<div x-data="facilityManager()" @open-facility-modal.window="showModal = true">
    @forelse($facilities as $category => $items)
    <div class="mb-8">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">{{ $category ?? 'Lainnya' }}</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            @foreach($items as $facility)
            <div class="bg-white dark:bg-gray-800 rounded-xl p-4 shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-md transition-all group">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-primary-100 dark:bg-primary-900/30 rounded-lg flex items-center justify-center">
                            <i class="fas {{ $facility->icon }} text-primary-600 dark:text-primary-400"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900 dark:text-white">{{ $facility->name }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $facility->destinations_count }} destinasi</p>
                        </div>
                    </div>
                    <div class="flex space-x-1 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button @click="editFacility({{ $facility->toJson() }})" class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors">
                            <i class="fas fa-edit text-gray-500 hover:text-yellow-500 text-sm"></i>
                        </button>
                        <button onclick="confirmDelete('delete-facility-{{ $facility->id }}')" class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors">
                            <i class="fas fa-trash text-gray-500 hover:text-red-500 text-sm"></i>
                        </button>
                        <form id="delete-facility-{{ $facility->id }}" action="{{ route('facilities.destroy', $facility) }}" method="POST" class="hidden">
                            @csrf @method('DELETE')
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @empty
    <div class="text-center py-16 bg-white dark:bg-gray-800 rounded-2xl">
        <i class="fas fa-concierge-bell text-6xl text-gray-300 dark:text-gray-600 mb-4"></i>
        <h3 class="text-xl font-semibold text-gray-600 dark:text-gray-400">Belum ada fasilitas</h3>
        <p class="text-gray-500 dark:text-gray-500 mt-2">Klik tombol "Tambah Fasilitas" untuk membuat fasilitas baru</p>
    </div>
    @endforelse

    <!-- Modal -->
    <div x-show="showModal" x-transition class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-black/50" @click="closeModal"></div>
            <div class="relative bg-white dark:bg-gray-800 rounded-2xl w-full max-w-md p-6 shadow-xl">
                <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-6" x-text="isEditing ? 'Edit Fasilitas' : 'Tambah Fasilitas'"></h3>
                
                <form :action="isEditing ? '/facilities/' + form.id : '{{ route('facilities.store') }}'" method="POST">
                    @csrf
                    <template x-if="isEditing"><input type="hidden" name="_method" value="PUT"></template>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama Fasilitas</label>
                            <input type="text" name="name" x-model="form.name" required
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-primary-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Icon</label>
                            <input type="text" name="icon" x-model="form.icon"
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-primary-500"
                                   placeholder="fa-parking">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kategori</label>
                            <select name="category" x-model="form.category"
                                    class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-primary-500">
                                <option value="">Pilih Kategori</option>
                                <option value="Transportasi">Transportasi</option>
                                <option value="F&B">F&B</option>
                                <option value="Akomodasi">Akomodasi</option>
                                <option value="Fasilitas Umum">Fasilitas Umum</option>
                                <option value="Layanan">Layanan</option>
                                <option value="Keamanan">Keamanan</option>
                                <option value="Belanja">Belanja</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" @click="closeModal" class="px-4 py-2 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-100">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-medium">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function facilityManager() {
    return {
        showModal: false,
        isEditing: false,
        form: { id: null, name: '', icon: 'fa-check', category: '' },
        editFacility(facility) {
            this.isEditing = true;
            this.form = { id: facility.id, name: facility.name, icon: facility.icon, category: facility.category };
            this.showModal = true;
        },
        closeModal() {
            this.showModal = false;
            this.isEditing = false;
            this.form = { id: null, name: '', icon: 'fa-check', category: '' };
        }
    };
}
</script>
@endpush
