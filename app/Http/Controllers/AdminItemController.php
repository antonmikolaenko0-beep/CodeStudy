<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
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

        unset($data['image']);

        $data['created_by'] = $request->user()->id;

        $path = $this->uploadImage($request);

        $data['image_path'] = $path;

        try {
            Item::create($data);
        } catch (\Throwable $e) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }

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

        unset($data['image']);

        $newImage = $this->uploadImage($request);

        try {
            $oldImage = DB::transaction(
                function () use ($item, $data, $newImage) {

                    $item = Item::lockForUpdate()
                        ->findOrFail($item->id);

                    if ($data['capacity'] <
                        $item->activeApplications()->count()) {

                        throw ValidationException::withMessages([
                            'capacity' => 'Недостатня кількість місць.',
                        ]);
                    }

                    $oldImage = null;

                    if ($newImage) {
                        $oldImage = $item->image_path;
                        $data['image_path'] = $newImage;
                    }

                    $item->update($data);

                    return $oldImage;
                }
            );
        } catch (\Throwable $e) {
            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }

            throw $e;
        }

        if ($oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('admin.index')
            ->with('success', 'Курс успішно оновлено!');
    }

    public function destroy(Item $item)
    {
        $image = DB::transaction(function () use ($item) {

            $item = Item::lockForUpdate()
                ->findOrFail($item->id);

            if ($item->applications()->exists()) {

                throw ValidationException::withMessages([
                    'course' => 'Курс має заявки. Перемістіть його до архіву.',
                ]);
            }

            $image = $item->image_path;

            $item->delete();

            return $image;
        });

        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return redirect()->route('admin.index')
            ->with('success', 'Курс успішно видалено!');
    }

    private function uploadImage(Request $request): ?string
    {
        if (!$request->hasFile('image')) {
            return null;
        }

        $path = $request->file('image')
            ->store('courses', 'public');

        if (!$path) {
            throw ValidationException::withMessages([
                'image' => 'Не вдалося зберегти зображення.',
            ]);
        }

        return $path;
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
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
    }
}
