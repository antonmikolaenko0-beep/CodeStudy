<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdminItemController extends Controller
{
    public function create()
    {
        $item = new Item();
        $categories = Category::orderBy('name')->get();

        return view('admin.form', compact(
            'item', 'categories'
        ));
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);

        $data['created_by'] = $request->user()->id;

        Item::create($data);

        return redirect()->route('admin.index')
            ->with('success', 'Курс успішно створено!');
    }

    public function edit(Item $item)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.form', compact(
            'item', 'categories'
        ));
    }

    public function update(Request $request, Item $item)
    {
        $data = $this->validatedData($request);

        DB::transaction(function () use ($item, $data) {

            $item = Item::lockForUpdate()
                ->findOrFail($item->id);

            if ($data['capacity'] <
                $item->activeApplications()->count()) {

                throw ValidationException::withMessages([
                    'capacity' => 'Кількість місць не може бути меншою за кількість активних заявок.',
                ]);
            }

            $item->update($data);
        });

        return redirect()->route('admin.index')
            ->with('success', 'Курс успішно оновлено!');
    }

    public function destroy(Item $item)
    {
        DB::transaction(function () use ($item) {

            $item = Item::lockForUpdate()
                ->findOrFail($item->id);

            if ($item->applications()->exists()) {
                throw ValidationException::withMessages([
                    'course' => 'Курс має заявки. Замість видалення перемістіть його до архіву.',
                ]);
            }

            $item->delete();
        });

        return redirect()->route('admin.index')
            ->with('success', 'Курс успішно видалено!');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:150',
            'description' => 'required|string|max:5000',
            'category_id' => 'required|exists:categories,id',
            'starts_at' => 'required|date',
            'ends_at' => 'required|date|after:starts_at',
            'capacity' => 'required|integer|min:1|max:10000',
            'status' => 'required|in:draft,published,archived',
        ]);
    }
}