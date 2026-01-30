@extends('layouts.admin')

@section('title', 'Galeri')

@php
$breadcrumbs = ['Galeri' => null];
@endphp

@section('header')
<div class="flex flex-col md:flex-row md:items-center md:justify-between">
    <div>
        <h1 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-white">Galeri Foto</h1>
        <p class="mt-1 text-gray-500 dark:text-gray-400">Kelola foto-foto destinasi wisata</p>
    </div>
    <div class="mt-4 md:mt-0 flex items-center space-x-3">
        <select id="filterDestination" onchange="location = this.value ? '?destination_id=' + this.value : '{{ route('galleries.index') }}'" 
                class="px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">
            <option value="">Semua Destinasi</option>
            @foreach($destinations as $destination)
            <option value="{{ $destination->id }}" {{ request('destination_id') == $destination->id ? 'selected' : '' }}>{{ $destination->name }}</option>
            @endforeach
        </select>
    </div>
</div>
@endsection

@section('content')
<!-- Gallery Grid -->
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-4">
    @forelse($galleries as $gallery)
    <div class="group relative aspect-square rounded-xl overflow-hidden bg-gray-100 dark:bg-gray-700">
        <img src="{{ $gallery->image_url }}" alt="{{ $gallery->caption }}" 
             class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110 cursor-pointer"
             onclick="openLightbox('{{ $gallery->image_url }}', '{{ $gallery->caption }}')">
        
        <!-- Overlay -->
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
            <div class="absolute bottom-0 left-0 right-0 p-3">
                <p class="text-white text-sm truncate">{{ $gallery->destination->name }}</p>
                @if($gallery->is_primary)
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-primary-500 text-white mt-1">
                    <i class="fas fa-star mr-1"></i> Utama
                </span>
                @endif
            </div>
            
            <!-- Actions -->
            <div class="absolute top-2 right-2 flex space-x-1">
                <button onclick="setPrimary({{ $gallery->id }})" class="p-2 bg-white/20 backdrop-blur-sm rounded-lg text-white hover:bg-white/30 transition-colors" title="Set as primary">
                    <i class="fas fa-star"></i>
                </button>
                <button onclick="deleteGallery({{ $gallery->id }})" class="p-2 bg-red-500/80 backdrop-blur-sm rounded-lg text-white hover:bg-red-600 transition-colors" title="Delete">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full text-center py-16">
        <i class="fas fa-images text-6xl text-gray-300 dark:text-gray-600 mb-4"></i>
        <h3 class="text-xl font-semibold text-gray-600 dark:text-gray-400">Belum ada foto</h3>
        <p class="text-gray-500 dark:text-gray-500 mt-2">Upload foto melalui halaman edit destinasi</p>
    </div>
    @endforelse
</div>

<!-- Pagination -->
<div class="mt-6">
    {{ $galleries->links() }}
</div>

<!-- Lightbox -->
<div id="lightbox" class="fixed inset-0 z-50 bg-black/90 hidden items-center justify-center" onclick="closeLightbox()">
    <button class="absolute top-4 right-4 text-white text-2xl hover:text-gray-300" onclick="closeLightbox()">
        <i class="fas fa-times"></i>
    </button>
    <img id="lightbox-image" src="" alt="" class="max-w-full max-h-[90vh] object-contain">
    <p id="lightbox-caption" class="absolute bottom-4 left-0 right-0 text-center text-white"></p>
</div>
@endsection

@push('scripts')
<script>
function openLightbox(imageUrl, caption) {
    document.getElementById('lightbox-image').src = imageUrl;
    document.getElementById('lightbox-caption').textContent = caption || '';
    document.getElementById('lightbox').classList.remove('hidden');
    document.getElementById('lightbox').classList.add('flex');
}

function closeLightbox() {
    document.getElementById('lightbox').classList.add('hidden');
    document.getElementById('lightbox').classList.remove('flex');
}

function setPrimary(id) {
    fetch(`/galleries/${id}/set-primary`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json' }
    }).then(r => r.json()).then(data => {
        if (data.success) {
            showToast('Foto utama berhasil diubah!', 'success');
            location.reload();
        }
    });
}

function deleteGallery(id) {
    Swal.fire({
        title: 'Hapus foto?',
        text: 'Foto akan dihapus permanen!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#EF4444',
        confirmButtonText: 'Ya, Hapus!'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/galleries/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            }).then(r => r.json()).then(data => {
                if (data.success) {
                    showToast('Foto berhasil dihapus!', 'success');
                    location.reload();
                }
            });
        }
    });
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeLightbox();
});
</script>
@endpush
