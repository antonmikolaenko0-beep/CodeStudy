<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Item;
use App\Models\Category;
use App\Models\Application;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::count(),
            'categories' => Category::count(),
            'items' => Item::count(),

            'published' => Item::where(
                'status', 'published'
            )->count(),

            'active' => Application::where(
                'status', 'active'
            )->count(),

            'cancelled' => Application::where(
                'status', 'cancelled'
            )->count(),
        ];

        $items = Item::with('category')
            ->withCount('activeApplications')
            ->latest()
            ->paginate(10);

        return view('admin.index', compact(
            'stats',
            'items'
        ));
    }
}