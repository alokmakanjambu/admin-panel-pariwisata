<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');
        
        $query = Review::with(['user', 'destination']);

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $reviews = $query->latest()->paginate(15);
        
        $counts = [
            'all' => Review::count(),
            'pending' => Review::pending()->count(),
            'approved' => Review::approved()->count(),
            'rejected' => Review::rejected()->count(),
        ];

        return view('reviews.index', compact('reviews', 'status', 'counts'));
    }

    public function show(Review $review)
    {
        $review->load(['user', 'destination']);
        return view('reviews.show', compact('review'));
    }

    public function approve(Review $review)
    {
        $review->approve();

        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Review berhasil disetujui!']);
        }

        return redirect()->back()->with('success', 'Review berhasil disetujui!');
    }

    public function reject(Review $review)
    {
        $review->reject();

        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Review berhasil ditolak!']);
        }

        return redirect()->back()->with('success', 'Review berhasil ditolak!');
    }

    public function destroy(Review $review)
    {
        $review->delete();
        return redirect()->back()->with('success', 'Review berhasil dihapus!');
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:approve,reject,delete',
            'ids' => 'required|array',
            'ids.*' => 'exists:reviews,id',
        ]);

        $reviews = Review::whereIn('id', $request->ids)->get();

        switch ($request->action) {
            case 'approve':
                foreach ($reviews as $review) {
                    $review->approve();
                }
                $message = count($request->ids) . ' review berhasil disetujui!';
                break;
            case 'reject':
                foreach ($reviews as $review) {
                    $review->reject();
                }
                $message = count($request->ids) . ' review berhasil ditolak!';
                break;
            case 'delete':
                Review::whereIn('id', $request->ids)->delete();
                $message = count($request->ids) . ' review berhasil dihapus!';
                break;
        }

        return response()->json(['success' => true, 'message' => $message]);
    }
}
