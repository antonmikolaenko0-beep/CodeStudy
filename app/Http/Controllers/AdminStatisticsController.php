<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Item;
use App\Models\Category;
use App\Models\Application;

class AdminStatisticsController extends Controller
{
    public function index()
    {
        $items = Item::with('category')
            ->withCount('activeApplications')
            ->get();

        $active = Application::where('status', 'active')->count();

        $cancelled = Application::where('status', 'cancelled')->count();

        $total = $active + $cancelled;

        $capacity = $items->sum('capacity');

        $stats = [
            'users' => User::count(),
            'courses' => $items->count(),
            'active' => $active,
            'cancelled' => $cancelled,
            'total' => $total,
            'capacity' => $capacity,

            'occupancy' => $capacity > 0
                ? round($active / $capacity * 100, 1)
                : 0,

            'active_percent' => $total > 0
                ? round($active / $total * 100, 1)
                : 0,

            'cancelled_percent' => $total > 0
                ? round($cancelled / $total * 100, 1)
                : 0,
        ];

        $categories = Category::orderBy('name')->get()
            ->map(function ($category) use ($items) {
                $category->courses_count = $items
                    ->where('category_id', $category->id)
                    ->count();

                return $category;
            });

        $popular = $items
            ->sortByDesc('active_applications_count')
            ->take(5);

        return view('admin.statistics', compact(
            'stats',
            'categories',
            'popular'
        ));
    }
}