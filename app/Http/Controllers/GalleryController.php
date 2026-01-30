<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $query = Gallery::with('destination');

        if ($request->filled('destination_id')) {
            $query->where('destination_id', $request->destination_id);
        }

        $galleries = $query->orderBy('order')->paginate(24);
        $destinations = Destination::all();

        return view('galleries.index', compact('galleries', 'destinations'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'destination_id' => 'required|exists:destinations,id',
        ]);

        $file = $request->file('file');
        
        // Store original
        $path = $file->store('galleries', 'public');
        
        // Create thumbnail
        $thumbnailPath = 'galleries/thumbnails/' . basename($path);
        $image = Image::read($file);
        $image->cover(300, 300);
        Storage::disk('public')->put($thumbnailPath, $image->toJpeg(80));

        $gallery = Gallery::create([
            'destination_id' => $request->destination_id,
            'image_path' => $path,
            'order' => Gallery::where('destination_id', $request->destination_id)->count(),
        ]);

        return response()->json([
            'success' => true,
            'gallery' => $gallery,
            'url' => asset('storage/' . $path),
        ]);
    }

    public function reorder(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
            'order.*' => 'exists:galleries,id',
        ]);

        foreach ($request->order as $index => $id) {
            Gallery::where('id', $id)->update(['order' => $index]);
        }

        return response()->json(['success' => true]);
    }

    public function setPrimary(Gallery $gallery)
    {
        // Remove primary from other images of same destination
        Gallery::where('destination_id', $gallery->destination_id)
            ->update(['is_primary' => false]);

        $gallery->update(['is_primary' => true]);

        return response()->json(['success' => true]);
    }

    public function destroy(Gallery $gallery)
    {
        // Delete files
        Storage::disk('public')->delete($gallery->image_path);
        $thumbnailPath = str_replace('galleries/', 'galleries/thumbnails/', $gallery->image_path);
        Storage::disk('public')->delete($thumbnailPath);

        $gallery->delete();

        return response()->json(['success' => true]);
    }
}
