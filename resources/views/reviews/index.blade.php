@extends('layouts.admin')

@section('title', 'Review')

@php
$breadcrumbs = ['Review' => null];
@endphp

@section('header')
<div class="flex flex-col md:flex-row md:items-center md:justify-between">
    <div>
        <h1 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-white">Moderasi Review</h1>
        <p class="mt-1 text-gray-500 dark:text-gray-400">Kelola dan moderasi review pengunjung</p>
    </div>
</div>
@endsection

@section('content')
<div x-data="{ selectedIds: [] }">
    <!-- Status Tabs -->
    <div class="mb-6 flex flex-wrap gap-2">
        <a href="{{ route('reviews.index') }}" 
           class="px-4 py-2 rounded-xl font-medium transition-all {{ $status === 'all' ? 'bg-primary-600 text-white' : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
            Semua <span class="ml-1 px-2 py-0.5 rounded-full text-xs {{ $status === 'all' ? 'bg-primary-500' : 'bg-gray-200 dark:bg-gray-700' }}">{{ $counts['all'] }}</span>
        </a>
        <a href="{{ route('reviews.index', ['status' => 'pending']) }}" 
           class="px-4 py-2 rounded-xl font-medium transition-all {{ $status === 'pending' ? 'bg-yellow-500 text-white' : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
            Pending <span class="ml-1 px-2 py-0.5 rounded-full text-xs {{ $status === 'pending' ? 'bg-yellow-400' : 'bg-yellow-200 dark:bg-yellow-900 text-yellow-600' }}">{{ $counts['pending'] }}</span>
        </a>
        <a href="{{ route('reviews.index', ['status' => 'approved']) }}" 
           class="px-4 py-2 rounded-xl font-medium transition-all {{ $status === 'approved' ? 'bg-green-500 text-white' : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
            Approved <span class="ml-1 px-2 py-0.5 rounded-full text-xs {{ $status === 'approved' ? 'bg-green-400' : 'bg-green-200 dark:bg-green-900 text-green-600' }}">{{ $counts['approved'] }}</span>
        </a>
        <a href="{{ route('reviews.index', ['status' => 'rejected']) }}" 
           class="px-4 py-2 rounded-xl font-medium transition-all {{ $status === 'rejected' ? 'bg-red-500 text-white' : 'bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
            Rejected <span class="ml-1 px-2 py-0.5 rounded-full text-xs {{ $status === 'rejected' ? 'bg-red-400' : 'bg-red-200 dark:bg-red-900 text-red-600' }}">{{ $counts['rejected'] }}</span>
        </a>
    </div>

    <!-- Bulk Actions -->
    <div x-show="selectedIds.length > 0" 
         x-transition
         class="mb-4 p-4 bg-primary-50 dark:bg-primary-900/20 rounded-xl flex items-center justify-between">
        <span class="text-sm text-primary-700 dark:text-primary-300">
            <span x-text="selectedIds.length"></span> review terpilih
        </span>
        <div class="flex space-x-2">
            <button @click="bulkAction('approve')" class="px-3 py-1.5 text-sm bg-green-500 hover:bg-green-600 text-white rounded-lg transition-colors">
                <i class="fas fa-check mr-1"></i> Approve
            </button>
            <button @click="bulkAction('reject')" class="px-3 py-1.5 text-sm bg-red-500 hover:bg-red-600 text-white rounded-lg transition-colors">
                <i class="fas fa-times mr-1"></i> Reject
            </button>
        </div>
    </div>

    <!-- Reviews List -->
    <div class="space-y-4">
        @forelse($reviews as $review)
        @if($review->user && $review->destination)
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-md transition-all">
            <div class="flex items-start space-x-4">
                <!-- Checkbox -->
                <input type="checkbox" value="{{ $review->id }}" x-model="selectedIds"
                       class="mt-1 rounded border-gray-300 dark:border-gray-600 text-primary-600 focus:ring-primary-500">
                
                <!-- User Avatar -->
                <img src="{{ $review->user->avatar_url }}" alt="{{ $review->user->name }}" class="w-12 h-12 rounded-full object-cover">
                
                <!-- Content -->
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="font-semibold text-gray-900 dark:text-white">{{ $review->user->name }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ $review->user->email }}</p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <!-- Status Badge -->
                            <span class="px-3 py-1 rounded-full text-xs font-medium
                                {{ $review->status === 'approved' ? 'bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400' : '' }}
                                {{ $review->status === 'pending' ? 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-600 dark:text-yellow-400' : '' }}
                                {{ $review->status === 'rejected' ? 'bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-400' : '' }}">
                                {{ ucfirst($review->status) }}
                            </span>
                        </div>
                    </div>

                    <!-- Destination -->
                    <a href="{{ route('destinations.show', $review->destination->id) }}" class="inline-flex items-center mt-2 text-sm text-primary-600 dark:text-primary-400 hover:underline">
                        <i class="fas fa-map-marker-alt mr-1"></i>
                        {{ $review->destination->name }}
                    </a>

                    <!-- Rating -->
                    <div class="flex items-center mt-2">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300 dark:text-gray-600' }}"></i>
                        @endfor
                        <span class="ml-2 text-sm text-gray-500 dark:text-gray-400">({{ $review->rating }}/5)</span>
                    </div>

                    <!-- Comment -->
                    <p class="mt-3 text-gray-700 dark:text-gray-300">{{ $review->comment }}</p>

                    <!-- Timestamp -->
                    <p class="mt-3 text-xs text-gray-500 dark:text-gray-500">
                        <i class="fas fa-clock mr-1"></i>
                        {{ $review->created_at->format('d M Y, H:i') }} ({{ $review->created_at->diffForHumans() }})
                    </p>
                </div>
            </div>

            <!-- Actions -->
            @if($review->status === 'pending')
            <div class="flex items-center justify-end space-x-2 mt-4 pt-4 border-t border-gray-100 dark:border-gray-700">
                <form action="{{ route('reviews.approve', $review) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white text-sm font-medium rounded-xl transition-colors">
                        <i class="fas fa-check mr-1"></i> Approve
                    </button>
                </form>
                <form action="{{ route('reviews.reject', $review) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white text-sm font-medium rounded-xl transition-colors">
                        <i class="fas fa-times mr-1"></i> Reject
                    </button>
                </form>
                <form action="{{ route('reviews.destroy', $review) }}" method="POST" class="inline" onsubmit="return confirm('Hapus review ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-xl transition-colors">
                        <i class="fas fa-trash mr-1"></i> Hapus
                    </button>
                </form>
            </div>
            @endif
        </div>
        @endif
        @empty
        <div class="text-center py-16 bg-white dark:bg-gray-800 rounded-2xl">
            <i class="fas fa-star-half-alt text-6xl text-gray-300 dark:text-gray-600 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-600 dark:text-gray-400">Tidak ada review</h3>
            <p class="text-gray-500 dark:text-gray-500 mt-2">Belum ada review dengan status ini</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $reviews->appends(['status' => $status])->links() }}
    </div>
</div>
@endsection

@push('scripts')
<script>
function bulkAction(action) {
    const selectedIds = Alpine.store('selectedIds') || [];
    if (selectedIds.length === 0) return;

    fetch('{{ route("reviews.bulk-action") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ action, ids: selectedIds })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            location.reload();
        }
    });
}
</script>
@endpush
