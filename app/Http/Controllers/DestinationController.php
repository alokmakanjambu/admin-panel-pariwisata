<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Facility;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class DestinationController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Destination::with(['category', 'primaryImage'])
                ->withCount('reviews');

            // Filters
            if ($request->filled('category_id')) {
                $query->where('category_id', $request->category_id);
            }
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
            if ($request->filled('rating')) {
                $query->where('rating_average', '>=', $request->rating);
            }

            return DataTables::of($query)
                ->addColumn('thumbnail', function ($destination) {
                    return '<img src="' . $destination->primary_image_url . '" class="w-12 h-12 rounded-lg object-cover" alt="' . $destination->name . '">';
                })
                ->addColumn('category_badge', function ($destination) {
                    $color = $destination->category->color ?? '#6366f1';
                    return '<span class="px-2.5 py-1 text-xs font-semibold rounded-full text-gray-800 dark:text-gray-100" style="background-color: ' . $color . '33">' . $destination->category->name . '</span>';
                })
                ->addColumn('rating_stars', function ($destination) {
                    $stars = '';
                    for ($i = 1; $i <= 5; $i++) {
                        $stars .= '<i class="fas fa-star ' . ($i <= $destination->rating_average ? 'text-yellow-400' : 'text-gray-300 dark:text-gray-600') . '"></i>';
                    }
                    return '<div class="flex items-center space-x-1">' . $stars . '<span class="ml-1 text-sm text-gray-500 dark:text-gray-400">(' . $destination->rating_average . ')</span></div>';
                })
                ->addColumn('status_toggle', function ($destination) {
                    $checked = $destination->status === 'active' ? 'checked' : '';
                    return '<label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" class="sr-only peer status-toggle" data-id="' . $destination->id . '" ' . $checked . '>
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-primary-300 dark:peer-focus:ring-primary-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[\'\'] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-primary-600"></div>
                    </label>';
                })
                ->addColumn('actions', function ($destination) {
                    return '<div class="flex items-center space-x-2">
                        <a href="' . route('destinations.show', $destination) . '" class="p-2 text-gray-500 dark:text-gray-400 hover:text-primary-600 dark:hover:text-primary-400 hover:bg-primary-50 dark:hover:bg-primary-900/20 rounded-lg transition-colors" title="View">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="' . route('destinations.edit', $destination) . '" class="p-2 text-gray-500 dark:text-gray-400 hover:text-yellow-600 dark:hover:text-yellow-400 hover:bg-yellow-50 dark:hover:bg-yellow-900/20 rounded-lg transition-colors" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button onclick="confirmDelete(\'delete-form-' . $destination->id . '\')" class="p-2 text-gray-500 dark:text-gray-400 hover:text-red-600 dark:hover:text-red-400 hover:bg-red-50 dark:hover:bg-red-900/20 rounded-lg transition-colors" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                        <form id="delete-form-' . $destination->id . '" action="' . route('destinations.destroy', $destination) . '" method="POST" class="hidden">
                            ' . csrf_field() . method_field('DELETE') . '
                        </form>
                    </div>';
                })
                ->rawColumns(['thumbnail', 'category_badge', 'rating_stars', 'status_toggle', 'actions'])
                ->make(true);
        }

        $categories = Category::all();
        return view('destinations.index', compact('categories'));
    }

    public function create()
    {
        $categories = Category::all();
        $facilities = Facility::active()->get()->groupBy('category');
        return view('destinations.create', compact('categories', 'facilities'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'required|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:active,inactive',
            'operating_hours' => 'nullable|array',
            'operating_days' => 'nullable|array',
            'facilities' => 'nullable|array',
            'facilities.*' => 'exists:facilities,id',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['created_by'] = auth()->id();

        $destination = Destination::create($validated);

        if ($request->filled('facilities')) {
            $destination->facilities()->attach($request->facilities);
        }

        // Handle gallery uploads
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $index => $file) {
                $path = $file->store('galleries', 'public');
                $destination->galleries()->create([
                    'image_path' => $path,
                    'is_primary' => $index === 0,
                    'order' => $index,
                ]);
            }
        }

        return redirect()->route('destinations.index')
            ->with('success', 'Destinasi berhasil ditambahkan!');
    }

    public function show(Destination $destination)
    {
        $destination->load(['category', 'facilities', 'galleries', 'reviews.user', 'creator']);
        return view('destinations.show', compact('destination'));
    }

    public function edit(Destination $destination)
    {
        $destination->load(['facilities', 'galleries']);
        $categories = Category::all();
        $facilities = Facility::active()->get()->groupBy('category');
        return view('destinations.edit', compact('destination', 'categories', 'facilities'));
    }

    public function update(Request $request, Destination $destination)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'required|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:active,inactive',
            'operating_hours' => 'nullable|array',
            'operating_days' => 'nullable|array',
            'facilities' => 'nullable|array',
            'facilities.*' => 'exists:facilities,id',
            'gallery' => 'nullable|array',
            'gallery.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        if ($destination->name !== $validated['name']) {
            $validated['slug'] = Str::slug($validated['name']);
        }

        $destination->update($validated);

        $destination->facilities()->sync($request->facilities ?? []);

        // Handle gallery uploads
        if ($request->hasFile('gallery')) {
            $existingCount = $destination->galleries()->count();
            foreach ($request->file('gallery') as $index => $file) {
                $path = $file->store('galleries', 'public');
                $destination->galleries()->create([
                    'image_path' => $path,
                    'is_primary' => $existingCount === 0 && $index === 0,
                    'order' => $existingCount + $index,
                ]);
            }
        }

        return redirect()->route('destinations.index')
            ->with('success', 'Destinasi berhasil diperbarui!');
    }

    public function destroy(Destination $destination)
    {
        $destination->delete();
        return redirect()->route('destinations.index')
            ->with('success', 'Destinasi berhasil dihapus!');
    }

    public function toggleStatus(Destination $destination)
    {
        $destination->update([
            'status' => $destination->status === 'active' ? 'inactive' : 'active'
        ]);

        return response()->json([
            'success' => true,
            'status' => $destination->status
        ]);
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:delete,activate,deactivate',
            'ids' => 'required|array',
            'ids.*' => 'exists:destinations,id',
        ]);

        $destinations = Destination::whereIn('id', $request->ids);

        switch ($request->action) {
            case 'delete':
                $destinations->delete();
                $message = count($request->ids) . ' destinasi berhasil dihapus!';
                break;
            case 'activate':
                $destinations->update(['status' => 'active']);
                $message = count($request->ids) . ' destinasi berhasil diaktifkan!';
                break;
            case 'deactivate':
                $destinations->update(['status' => 'inactive']);
                $message = count($request->ids) . ' destinasi berhasil dinonaktifkan!';
                break;
        }

        return response()->json(['success' => true, 'message' => $message]);
    }

    public function export(Request $request)
    {
        // Export logic - can use Laravel Excel package
        $destinations = Destination::with(['category', 'facilities'])->get();
        
        // For now, return JSON (can implement Excel export later)
        return response()->json($destinations);
    }
}
