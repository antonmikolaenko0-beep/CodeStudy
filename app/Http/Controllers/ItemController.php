<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => 'nullable|string|max:150',
            'category' => 'nullable|integer|exists:categories,id',
            'date_from' => 'nullable|date_format:Y-m-d',
            'date_to' => 'nullable|date_format:Y-m-d',
        ]);

        $query = Item::with('category')
            ->withCount('activeApplications')
            ->where('status', 'published');

        if (!empty($filters['search'])) {
            $query->where('title', 'like',
                '%' . $filters['search'] . '%');
        }

        if (!empty($filters['category'])) {
            $query->where('category_id',
                $filters['category']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('starts_at', '>=',
                $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('starts_at', '<=',
                $filters['date_to']);
        }

        $items = $query->orderBy('starts_at')
            ->paginate(9)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('items.index',
            compact('items', 'categories'));
    }

        public function show(Item $item)
    {
        abort_unless($item->status === 'published', 404);

        $item->load('category')
            ->loadCount('activeApplications');

        $userId = \Illuminate\Support\Facades\Auth::id();

        $hasActiveApplication = $userId !== null
            && $item->activeApplications()
                ->where('user_id', $userId)
                ->exists();

        return view('items.show', compact(
            'item',
            'hasActiveApplication'
        ));
    }
}