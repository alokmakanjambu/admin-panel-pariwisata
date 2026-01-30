@extends('layouts.admin')

@section('title', $destination->name)

@php
$breadcrumbs = ['Destinasi' => route('destinations.index'), $destination->name => null];
@endphp

@section('header')
<div class="flex flex-col md:flex-row md:items-center md:justify-between">
    <div>
        <h1 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-white">{{ $destination->name }}</h1>
        <p class="mt-1 text-gray-500 dark:text-gray-400">{{ $destination->category->name ?? 'Tanpa Kategori' }}</p>
    </div>
    <div class="mt-4 md:mt-0 flex space-x-3">
        <a href="{{ route('destinations.edit', $destination) }}" class="inline-flex items-center px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white font-medium rounded-xl transition-colors">
            <i class="fas fa-edit mr-2"></i> Edit
        </a>
        <button onclick="confirmDelete('delete-destination')" class="inline-flex items-center px-4 py-2 bg-red-500 hover:bg-red-600 text-white font-medium rounded-xl transition-colors">
            <i class="fas fa-trash mr-2"></i> Hapus
        </button>
        <form id="delete-destination" action="{{ route('destinations.destroy', $destination) }}" method="POST" class="hidden">
            @csrf @method('DELETE')
        </form>
    </div>
</div>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Content -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Gallery -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Galeri Foto</h3>
            @if($destination->galleries->count() > 0)
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                @foreach($destination->galleries as $gallery)
                <div class="aspect-square rounded-xl overflow-hidden">
                    <img src="{{ $gallery->image_url }}" alt="{{ $gallery->caption }}" class="w-full h-full object-cover hover:scale-110 transition-transform duration-300">
                </div>
                @endforeach
            </div>
            @else
            <p class="text-gray-500 dark:text-gray-400 text-center py-8">Belum ada foto</p>
            @endif
        </div>

        <!-- Description -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Deskripsi</h3>
            <p class="text-gray-700 dark:text-gray-300 leading-relaxed">{{ $destination->description ?? 'Tidak ada deskripsi' }}</p>
        </div>

        <!-- Location Map -->
        @if($destination->latitude && $destination->longitude)
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Lokasi</h3>
            <div id="map" class="h-64 rounded-xl"></div>
            <p class="mt-3 text-sm text-gray-500 dark:text-gray-400">
                <i class="fas fa-map-marker-alt mr-1"></i> {{ $destination->address }}
            </p>
        </div>
        @endif

        <!-- Reviews -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Review ({{ $destination->reviews->count() }})</h3>
            <div class="space-y-4">
                @forelse($destination->reviews->take(5) as $review)
                @if($review->user)
                <div class="flex items-start space-x-3 p-3 rounded-xl bg-gray-50 dark:bg-gray-700">
                    <img src="{{ $review->user->avatar_url }}" class="w-10 h-10 rounded-full">
                    <div class="flex-1">
                        <div class="flex items-center justify-between">
                            <p class="font-medium text-gray-900 dark:text-white">{{ $review->user->name }}</p>
                            <div class="flex items-center">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star text-xs {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                @endfor
                            </div>
                        </div>
                        <p class="text-sm text-gray-600 dark:text-gray-300 mt-1">{{ $review->comment }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ $review->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                @endif
                @empty
                <p class="text-gray-500 dark:text-gray-400 text-center py-4">Belum ada review</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Quick Info -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Informasi</h3>
            <dl class="space-y-4">
                <div class="flex justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Status</dt>
                    <dd>
                        <span class="px-2 py-1 text-xs font-medium rounded-full {{ $destination->status === 'active' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                            {{ ucfirst($destination->status) }}
                        </span>
                    </dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Harga</dt>
                    <dd class="font-semibold text-gray-900 dark:text-white">{{ $destination->formatted_price }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Rating</dt>
                    <dd class="flex items-center">
                        <i class="fas fa-star text-yellow-400 mr-1"></i>
                        <span class="font-semibold text-gray-900 dark:text-white">{{ $destination->rating_average }}</span>
                    </dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Views</dt>
                    <dd class="font-semibold text-gray-900 dark:text-white">{{ number_format($destination->views_count) }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-500 dark:text-gray-400">Dibuat</dt>
                    <dd class="text-gray-900 dark:text-white">{{ $destination->created_at->format('d M Y') }}</dd>
                </div>
            </dl>
        </div>

        <!-- Facilities -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Fasilitas</h3>
            @if($destination->facilities->count() > 0)
            <div class="flex flex-wrap gap-2">
                @foreach($destination->facilities as $facility)
                <span class="inline-flex items-center px-3 py-1.5 rounded-lg bg-gray-100 dark:bg-gray-700 text-sm text-gray-700 dark:text-gray-300">
                    <i class="fas {{ $facility->icon }} mr-2 text-primary-500"></i>
                    {{ $facility->name }}
                </span>
                @endforeach
            </div>
            @else
            <p class="text-gray-500 dark:text-gray-400">Tidak ada fasilitas</p>
            @endif
        </div>

        <!-- Operating Hours -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Jam Operasional</h3>
            @if($destination->operating_hours)
            <p class="text-gray-700 dark:text-gray-300">
                <i class="fas fa-clock mr-2 text-primary-500"></i>
                {{ $destination->operating_hours['open'] ?? '08:00' }} - {{ $destination->operating_hours['close'] ?? '17:00' }}
            </p>
            @else
            <p class="text-gray-500 dark:text-gray-400">Tidak ada informasi</p>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if($destination->latitude && $destination->longitude)
<script>
document.addEventListener('DOMContentLoaded', function() {
    const map = L.map('map').setView([{{ $destination->latitude }}, {{ $destination->longitude }}], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
    L.marker([{{ $destination->latitude }}, {{ $destination->longitude }}]).addTo(map)
        .bindPopup('{{ $destination->name }}').openPopup();
});
</script>
@endif
@endpush
