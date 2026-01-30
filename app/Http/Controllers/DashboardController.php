<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Review;
use App\Models\Visitor;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'totalDestinations' => Destination::count(),
            'totalCategories' => Category::count(),
            'totalVisitors' => Visitor::whereMonth('visit_date', now()->month)->sum('count'),
            'averageRating' => round(Destination::avg('rating_average') ?? 0, 1),
            'pendingReviews' => Review::pending()->count(),
            'popularDestination' => Destination::orderByDesc('views_count')->first(),
        ];

        // Chart data: Visitors last 6 months
        $visitorChart = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $visitorChart['labels'][] = $month->format('M Y');
            $visitorChart['data'][] = Visitor::whereYear('visit_date', $month->year)
                ->whereMonth('visit_date', $month->month)
                ->sum('count');
        }

        // Chart data: Destinations per category
        $categoryChart = [
            'labels' => [],
            'data' => [],
            'colors' => [],
        ];
        foreach (Category::withCount('destinations')->get() as $category) {
            $categoryChart['labels'][] = $category->name;
            $categoryChart['data'][] = $category->destinations_count;
            $categoryChart['colors'][] = $category->color;
        }

        // Top 10 destinations
        $topDestinations = Destination::with('category')
            ->orderByDesc('views_count')
            ->limit(10)
            ->get();

        // Recent activities
        $recentReviews = Review::with(['user', 'destination'])
            ->latest()
            ->limit(5)
            ->get();

        $recentDestinations = Destination::with('category')
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'stats',
            'visitorChart',
            'categoryChart',
            'topDestinations',
            'recentReviews',
            'recentDestinations'
        ));
    }

    public function stats()
    {
        return response()->json([
            'totalDestinations' => Destination::count(),
            'totalVisitors' => Visitor::whereMonth('visit_date', now()->month)->sum('count'),
            'pendingReviews' => Review::pending()->count(),
        ]);
    }
}
