@extends('layouts.admin')

@section('title', 'Dashboard')

@section('header')
<div class="flex flex-col md:flex-row md:items-center md:justify-between">
    <div>
        <h1 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-white">Dashboard</h1>
        <p class="mt-1 text-gray-500 dark:text-gray-400">Selamat datang kembali, {{ auth()->user()->name }}!</p>
    </div>
    <div class="mt-4 md:mt-0 flex space-x-3">
        <a href="{{ route('destinations.create') }}" class="inline-flex items-center px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white font-medium rounded-xl transition-colors duration-200 ripple">
            <i class="fas fa-plus mr-2"></i>
            Tambah Destinasi
        </a>
    </div>
</div>
@endsection

@section('content')
<!-- Statistics Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-8">
    <!-- Total Destinasi -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Destinasi</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1" data-counter="{{ $stats['totalDestinations'] }}">0</p>
            </div>
            <div class="w-12 h-12 bg-primary-100 dark:bg-primary-900/30 rounded-xl flex items-center justify-center">
                <i class="fas fa-map-marker-alt text-primary-600 dark:text-primary-400 text-xl"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-sm">
            <span class="text-green-500 flex items-center"><i class="fas fa-arrow-up mr-1"></i>12%</span>
            <span class="text-gray-500 dark:text-gray-400 ml-2">dari bulan lalu</span>
        </div>
    </div>

    <!-- Total Kategori -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Kategori</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1" data-counter="{{ $stats['totalCategories'] }}">0</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900/30 rounded-xl flex items-center justify-center">
                <i class="fas fa-folder text-purple-600 dark:text-purple-400 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Pengunjung -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Pengunjung (Bulan Ini)</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1" data-counter="{{ $stats['totalVisitors'] }}">0</p>
            </div>
            <div class="w-12 h-12 bg-green-100 dark:bg-green-900/30 rounded-xl flex items-center justify-center">
                <i class="fas fa-users text-green-600 dark:text-green-400 text-xl"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-sm">
            <span class="text-green-500 flex items-center"><i class="fas fa-arrow-up mr-1"></i>8%</span>
            <span class="text-gray-500 dark:text-gray-400 ml-2">dari bulan lalu</span>
        </div>
    </div>

    <!-- Rating Rata-rata -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Rating Rata-rata</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ $stats['averageRating'] }}</p>
            </div>
            <div class="w-12 h-12 bg-yellow-100 dark:bg-yellow-900/30 rounded-xl flex items-center justify-center">
                <i class="fas fa-star text-yellow-600 dark:text-yellow-400 text-xl"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center">
            @for($i = 1; $i <= 5; $i++)
                <i class="fas fa-star {{ $i <= $stats['averageRating'] ? 'text-yellow-400' : 'text-gray-300 dark:text-gray-600' }} text-sm"></i>
            @endfor
        </div>
    </div>

    <!-- Destinasi Terpopuler -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Terpopuler</p>
                <p class="text-lg font-bold text-gray-900 dark:text-white mt-1 truncate">{{ $stats['popularDestination']->name ?? '-' }}</p>
            </div>
            <div class="w-12 h-12 bg-red-100 dark:bg-red-900/30 rounded-xl flex items-center justify-center">
                <i class="fas fa-fire text-red-600 dark:text-red-400 text-xl"></i>
            </div>
        </div>
        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
            {{ number_format($stats['popularDestination']->views_count ?? 0) }} views
        </p>
    </div>

    <!-- Review Pending -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Review Pending</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1" data-counter="{{ $stats['pendingReviews'] }}">0</p>
            </div>
            <div class="w-12 h-12 bg-orange-100 dark:bg-orange-900/30 rounded-xl flex items-center justify-center">
                <i class="fas fa-clock text-orange-600 dark:text-orange-400 text-xl"></i>
            </div>
        </div>
        @if($stats['pendingReviews'] > 0)
        <a href="{{ route('reviews.index', ['status' => 'pending']) }}" class="mt-4 inline-flex items-center text-sm text-primary-600 dark:text-primary-400 hover:underline">
            Lihat semua <i class="fas fa-arrow-right ml-1"></i>
        </a>
        @endif
    </div>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Line Chart: Visitor Trend -->
    <div class="lg:col-span-2 bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Trend Pengunjung</h3>
            <span class="text-sm text-gray-500 dark:text-gray-400">6 Bulan Terakhir</span>
        </div>
        <canvas id="visitorChart" height="100"></canvas>
    </div>

    <!-- Pie Chart: Categories -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Distribusi Kategori</h3>
        </div>
        <canvas id="categoryChart" height="200"></canvas>
    </div>
</div>

<!-- Bottom Row -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Top Destinations -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Top 10 Destinasi</h3>
            <a href="{{ route('destinations.index') }}" class="text-sm text-primary-600 dark:text-primary-400 hover:underline">
                Lihat Semua
            </a>
        </div>
        <canvas id="topDestinationsChart" height="200"></canvas>
    </div>

    <!-- Recent Activities -->
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Aktivitas Terbaru</h3>
        </div>
        
        <div class="space-y-4">
            @forelse($recentReviews as $review)
            @if($review->user && $review->destination)
            <div class="flex items-start space-x-3 p-3 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                <img src="{{ $review->user->avatar_url }}" alt="{{ $review->user->name }}" class="w-10 h-10 rounded-full object-cover">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-900 dark:text-white">
                        {{ $review->user->name }} memberikan review
                    </p>
                    <p class="text-sm text-gray-500 dark:text-gray-400 truncate">
                        {{ $review->destination->name }} -
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }} text-xs"></i>
                        @endfor
                    </p>
                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ $review->created_at->diffForHumans() }}</p>
                </div>
                <span class="px-2 py-1 text-xs font-medium rounded-full 
                    {{ $review->status === 'approved' ? 'bg-green-100 text-green-600' : ($review->status === 'pending' ? 'bg-yellow-100 text-yellow-600' : 'bg-red-100 text-red-600') }}">
                    {{ ucfirst($review->status) }}
                </span>
            </div>
            @endif
            @empty
            <p class="text-center text-gray-500 dark:text-gray-400 py-8">Belum ada aktivitas</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Quick Actions FAB (Mobile) -->
<div class="fixed bottom-6 right-6 lg:hidden">
    <button class="w-14 h-14 bg-primary-600 hover:bg-primary-700 text-white rounded-full shadow-lg flex items-center justify-center transition-colors ripple" 
            onclick="window.location.href='{{ route('destinations.create') }}'">
        <i class="fas fa-plus text-xl"></i>
    </button>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Visitor Trend Chart
    const visitorCtx = document.getElementById('visitorChart').getContext('2d');
    new Chart(visitorCtx, {
        type: 'line',
        data: {
            labels: @json($visitorChart['labels']),
            datasets: [{
                label: 'Pengunjung',
                data: @json($visitorChart['data']),
                borderColor: '#3B82F6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#3B82F6',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 5,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.05)' }
                },
                x: { grid: { display: false } }
            }
        }
    });

    // Category Distribution Chart
    const categoryCtx = document.getElementById('categoryChart').getContext('2d');
    new Chart(categoryCtx, {
        type: 'doughnut',
        data: {
            labels: @json($categoryChart['labels']),
            datasets: [{
                data: @json($categoryChart['data']),
                backgroundColor: @json($categoryChart['colors']),
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { usePointStyle: true, padding: 15 }
                }
            },
            cutout: '60%',
        }
    });

    // Top Destinations Bar Chart
    const topCtx = document.getElementById('topDestinationsChart').getContext('2d');
    new Chart(topCtx, {
        type: 'bar',
        data: {
            labels: @json($topDestinations->pluck('name')),
            datasets: [{
                label: 'Views',
                data: @json($topDestinations->pluck('views_count')),
                backgroundColor: 'rgba(59, 130, 246, 0.8)',
                borderRadius: 8,
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: true,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false } },
                y: { grid: { display: false } }
            }
        }
    });
});
</script>
@endpush
