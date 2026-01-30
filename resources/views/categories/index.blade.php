@extends('layouts.admin')

@section('title', 'Kategori')

@php
$breadcrumbs = ['Kategori' => null];
@endphp

@section('header')
<div class="flex flex-col md:flex-row md:items-center md:justify-between">
    <div>
        <h1 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-white">Kategori Wisata</h1>
        <p class="mt-1 text-gray-500 dark:text-gray-400">Kelola kategori destinasi wisata</p>
    </div>
    <div class="mt-4 md:mt-0">
        <button onclick="window.dispatchEvent(new CustomEvent('open-category-modal'))" class="inline-flex items-center px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-xl transition-colors duration-200 ripple">
            <i class="fas fa-plus mr-2"></i>
            Tambah Kategori
        </button>
    </div>
</div>
@endsection

@section('content')
<div x-data="categoryManager()" @open-category-modal.window="showModal = true">
    <!-- Category Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach($categories as $category)
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-lg transition-all duration-300 group">
            <div class="flex items-start justify-between mb-4">
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center" style="background-color: {{ $category->color }}20;">
                    <i class="fas {{ $category->icon }} text-2xl" style="color: {{ $category->color }};"></i>
                </div>
                <div class="flex space-x-1 opacity-0 group-hover:opacity-100 transition-opacity">
                    <button @click="editCategory({{ $category->toJson() }})" class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors">
                        <i class="fas fa-edit text-gray-500 hover:text-yellow-500"></i>
                    </button>
                    <button onclick="confirmDelete('delete-category-{{ $category->id }}')" class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors">
                        <i class="fas fa-trash text-gray-500 hover:text-red-500"></i>
                    </button>
                    <form id="delete-category-{{ $category->id }}" action="{{ route('categories.destroy', $category) }}" method="POST" class="hidden">
                        @csrf @method('DELETE')
                    </form>
                </div>
            </div>
            
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-1">{{ $category->name }}</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-4 line-clamp-2">{{ $category->description ?? 'Tidak ada deskripsi' }}</p>
            
            <div class="flex items-center justify-between pt-4 border-t border-gray-100 dark:border-gray-700">
                <span class="text-sm text-gray-500 dark:text-gray-400">
                    <i class="fas fa-map-marker-alt mr-1"></i>
                    {{ $category->destinations_count }} destinasi
                </span>
                <span class="w-4 h-4 rounded-full" style="background-color: {{ $category->color }};"></span>
            </div>
        </div>
        @endforeach
    </div>

    @if($categories->isEmpty())
    <div class="text-center py-16">
        <i class="fas fa-folder-open text-6xl text-gray-300 dark:text-gray-600 mb-4"></i>
        <h3 class="text-xl font-semibold text-gray-600 dark:text-gray-400">Belum ada kategori</h3>
        <p class="text-gray-500 dark:text-gray-500 mt-2">Klik tombol "Tambah Kategori" untuk membuat kategori baru</p>
    </div>
    @endif

    <!-- Modal Create/Edit -->
    <div x-show="showModal" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto" 
         x-cloak>
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-black/50" @click="closeModal"></div>
            
            <div x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 transform scale-95"
                 x-transition:enter-end="opacity-100 transform scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 transform scale-100"
                 x-transition:leave-end="opacity-0 transform scale-95"
                 class="relative bg-white dark:bg-gray-800 rounded-2xl w-full max-w-md p-6 shadow-xl">
                
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white" x-text="isEditing ? 'Edit Kategori' : 'Tambah Kategori'"></h3>
                    <button @click="closeModal" class="p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors">
                        <i class="fas fa-times text-gray-500"></i>
                    </button>
                </div>

                <form :action="isEditing ? '/categories/' + form.id : '{{ route('categories.store') }}'" method="POST">
                    @csrf
                    <template x-if="isEditing"><input type="hidden" name="_method" value="PUT"></template>
                    
                    <div class="space-y-5">
                        <!-- Name -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama Kategori <span class="text-red-500">*</span></label>
                            <input type="text" name="name" x-model="form.name" required
                                   class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-primary-500"
                                   placeholder="Contoh: Pantai">
                        </div>

                        <!-- Icon -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Icon (Font Awesome)</label>
                            <div class="flex items-center space-x-3">
                                <div class="w-12 h-12 rounded-xl bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
                                    <i class="fas" :class="form.icon || 'fa-folder'" :style="'color:' + form.color"></i>
                                </div>
                                <input type="text" name="icon" x-model="form.icon"
                                       class="flex-1 px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-primary-500"
                                       placeholder="fa-umbrella-beach">
                            </div>
                            <p class="mt-1 text-xs text-gray-500">Lihat daftar icon di <a href="https://fontawesome.com/icons" target="_blank" class="text-primary-600 hover:underline">fontawesome.com</a></p>
                        </div>

                        <!-- Color -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Warna</label>
                            <div class="flex items-center space-x-3">
                                <input type="color" name="color" x-model="form.color"
                                       class="w-12 h-12 rounded-xl border-0 cursor-pointer">
                                <input type="text" x-model="form.color" readonly
                                       class="flex-1 px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100 font-mono">
                            </div>
                        </div>

                        <!-- Description -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Deskripsi</label>
                            <textarea name="description" x-model="form.description" rows="3"
                                      class="w-full px-4 py-3 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-primary-500"
                                      placeholder="Deskripsi singkat kategori..."></textarea>
                        </div>
                    </div>

                    <!-- Preview -->
                    <div class="mt-6 p-4 bg-gray-50 dark:bg-gray-700 rounded-xl">
                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-2">Preview:</p>
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-lg flex items-center justify-center" :style="'background-color:' + form.color + '20'">
                                <i class="fas" :class="form.icon || 'fa-folder'" :style="'color:' + form.color"></i>
                            </div>
                            <span class="font-medium text-gray-900 dark:text-white" x-text="form.name || 'Nama Kategori'"></span>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 mt-6">
                        <button type="button" @click="closeModal" class="px-4 py-2 rounded-xl border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-700 text-white font-medium transition-colors">
                            <i class="fas fa-save mr-2"></i>
                            <span x-text="isEditing ? 'Perbarui' : 'Simpan'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function categoryManager() {
    return {
        showModal: false,
        isEditing: false,
        form: {
            id: null,
            name: '',
            icon: 'fa-map-marker-alt',
            color: '#3B82F6',
            description: ''
        },

        editCategory(category) {
            this.isEditing = true;
            this.form = {
                id: category.id,
                name: category.name,
                icon: category.icon || 'fa-map-marker-alt',
                color: category.color || '#3B82F6',
                description: category.description || ''
            };
            this.showModal = true;
        },

        closeModal() {
            this.showModal = false;
            this.isEditing = false;
            this.form = {
                id: null,
                name: '',
                icon: 'fa-map-marker-alt',
                color: '#3B82F6',
                description: ''
            };
        }
    };
}
</script>
@endpush
