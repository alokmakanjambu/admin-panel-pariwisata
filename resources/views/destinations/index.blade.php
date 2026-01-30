@extends('layouts.admin')

@section('title', 'Destinasi Wisata')

@php
$breadcrumbs = ['Destinasi' => null];
@endphp

@section('header')
<div class="flex flex-col md:flex-row md:items-center md:justify-between">
    <div>
        <h1 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-white">Destinasi Wisata</h1>
        <p class="mt-1 text-gray-500 dark:text-gray-400">Kelola semua destinasi wisata</p>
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
<div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
    <!-- Filters -->
    <div class="p-4 border-b border-gray-100 dark:border-gray-700">
        <div class="flex flex-col md:flex-row md:items-center gap-4">
            <div class="flex-1">
                <div class="relative">
                    <input type="text" id="searchInput" placeholder="Cari destinasi..." 
                           class="w-full pl-10 pr-4 py-2 rounded-xl border border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-primary-500">
                    <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                </div>
            </div>
            <div class="flex flex-wrap gap-3">
                <select id="filterCategory" class="px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-primary-500">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                <select id="filterStatus" class="px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-primary-500">
                    <option value="">Semua Status</option>
                    <option value="active">Aktif</option>
                    <option value="inactive">Nonaktif</option>
                </select>
                <select id="filterRating" class="px-4 py-2 rounded-xl border border-gray-200 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-primary-500">
                    <option value="">Semua Rating</option>
                    <option value="4">⭐ 4+</option>
                    <option value="3">⭐ 3+</option>
                    <option value="2">⭐ 2+</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Bulk Actions -->
    <div id="bulkActions" class="hidden p-4 bg-primary-50 dark:bg-primary-900/20 border-b border-primary-100 dark:border-primary-800">
        <div class="flex items-center justify-between">
            <span class="text-sm text-primary-700 dark:text-primary-300">
                <span id="selectedCount">0</span> item terpilih
            </span>
            <div class="flex space-x-2">
                <button onclick="bulkAction('activate')" class="px-3 py-1.5 text-sm bg-green-500 hover:bg-green-600 text-white rounded-lg transition-colors">
                    <i class="fas fa-check mr-1"></i> Aktifkan
                </button>
                <button onclick="bulkAction('deactivate')" class="px-3 py-1.5 text-sm bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg transition-colors">
                    <i class="fas fa-pause mr-1"></i> Nonaktifkan
                </button>
                <button onclick="bulkAction('delete')" class="px-3 py-1.5 text-sm bg-red-500 hover:bg-red-600 text-white rounded-lg transition-colors">
                    <i class="fas fa-trash mr-1"></i> Hapus
                </button>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table id="destinationsTable" class="w-full">
            <thead>
                <tr class="bg-gray-50 dark:bg-gray-700">
                    <th class="px-4 py-3 text-left">
                        <input type="checkbox" id="selectAll" class="rounded border-gray-300 dark:border-gray-600 text-primary-600 focus:ring-primary-500">
                    </th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Gambar</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Nama Destinasi</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Kategori</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Harga</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Rating</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Views</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    let selectedIds = [];

    const table = $('#destinationsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("destinations.index") }}',
            data: function(d) {
                d.category_id = $('#filterCategory').val();
                d.status = $('#filterStatus').val();
                d.rating = $('#filterRating').val();
            }
        },
        columns: [
            {
                data: 'id',
                orderable: false,
                render: function(data) {
                    return `<input type="checkbox" class="row-checkbox rounded border-gray-300 dark:border-gray-600 text-primary-600 focus:ring-primary-500" value="${data}">`;
                }
            },
            { data: 'thumbnail', orderable: false },
            { 
                data: 'name',
                render: function(data) {
                    return `<span class="text-gray-900 dark:text-gray-100 font-medium">${data}</span>`;
                }
            },
            { data: 'category_badge', orderable: false },
            {
                data: 'price',
                render: function(data) {
                    return `<span class="text-gray-900 dark:text-gray-100">Rp ${parseInt(data).toLocaleString('id-ID')}</span>`;
                }
            },
            { data: 'rating_stars', orderable: false },
            {
                data: 'views_count',
                render: function(data) {
                    return `<span class="text-gray-600 dark:text-gray-400">${parseInt(data).toLocaleString('id-ID')}</span>`;
                }
            },
            { data: 'status_toggle', orderable: false },
            { data: 'actions', orderable: false }
        ],
        order: [[2, 'asc']],
        pageLength: 10,
        language: {
            search: "",
            searchPlaceholder: "Cari...",
            lengthMenu: "_MENU_ per halaman",
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            paginate: {
                first: "Pertama",
                last: "Terakhir",
                next: "<i class='fas fa-chevron-right'></i>",
                previous: "<i class='fas fa-chevron-left'></i>"
            }
        },
        dom: '<"hidden"f>rtip',
        drawCallback: function() {
            // Reinitialize status toggles
            $('.status-toggle').off('change').on('change', function() {
                const id = $(this).data('id');
                toggleStatus(id);
            });
        }
    });

    // Custom search
    $('#searchInput').on('keyup', function() {
        table.search(this.value).draw();
    });

    // Filters
    $('#filterCategory, #filterStatus, #filterRating').on('change', function() {
        table.ajax.reload();
    });

    // Select all
    $('#selectAll').on('change', function() {
        $('.row-checkbox').prop('checked', this.checked);
        updateSelectedIds();
    });

    // Individual checkbox
    $(document).on('change', '.row-checkbox', function() {
        updateSelectedIds();
    });

    function updateSelectedIds() {
        selectedIds = [];
        $('.row-checkbox:checked').each(function() {
            selectedIds.push($(this).val());
        });
        
        if (selectedIds.length > 0) {
            $('#bulkActions').removeClass('hidden');
            $('#selectedCount').text(selectedIds.length);
        } else {
            $('#bulkActions').addClass('hidden');
        }
    }

    window.toggleStatus = function(id) {
        fetch(`/destinations/${id}/toggle-status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('Status berhasil diubah!', 'success');
            }
        });
    };

    window.bulkAction = function(action) {
        if (selectedIds.length === 0) return;

        const actionText = {
            'activate': 'mengaktifkan',
            'deactivate': 'menonaktifkan',
            'delete': 'menghapus'
        };

        Swal.fire({
            title: 'Konfirmasi',
            text: `Apakah Anda yakin ingin ${actionText[action]} ${selectedIds.length} item?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: action === 'delete' ? '#EF4444' : '#3B82F6',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Ya, Lanjutkan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch('{{ route("destinations.bulk-action") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        action: action,
                        ids: selectedIds
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message, 'success');
                        table.ajax.reload();
                        selectedIds = [];
                        $('#bulkActions').addClass('hidden');
                        $('#selectAll').prop('checked', false);
                    }
                });
            }
        });
    };
});
</script>
@endpush
