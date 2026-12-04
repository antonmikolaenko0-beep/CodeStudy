<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ApplicationController extends Controller
{
    public function store(Request $request, Item $item)
    {
        DB::transaction(function () use ($request, $item) {

            $item = Item::lockForUpdate()
                ->findOrFail($item->id);

            if ($item->status !== 'published' ||
                $item->starts_at->isPast()) {

                throw ValidationException::withMessages([
                    'application' => 'Запис на цей курс закрито.',
                ]);
            }

            $application = Application::where(
                'user_id', $request->user()->id
            )->where('item_id', $item->id)->first();

            if ($application && $application->status === 'active') {
                throw ValidationException::withMessages([
                    'application' => 'Ви вже записані на цей курс.',
                ]);
            }

            if ($item->activeApplications()->count() >= $item->capacity) {
                throw ValidationException::withMessages([
                    'application' => 'Усі місця зайняті.',
                ]);
            }

            Application::updateOrCreate(
                [
                    'user_id' => $request->user()->id,
                    'item_id' => $item->id,
                ],
                ['status' => 'active']
            );
        });

        return back()->with(
            'success',
            'Ви успішно записалися на курс!'
        );
    }

    public function destroy(Request $request, Item $item)
    {
        DB::transaction(function () use ($request, $item) {

            Item::lockForUpdate()->findOrFail($item->id);

            $application = Application::where(
                'user_id', $request->user()->id
            )->where('item_id', $item->id)
             ->firstOrFail();

            $application->update([
                'status' => 'cancelled',
            ]);
        });

        return back()->with(
            'success',
            'Заявку успішно скасовано.'
        );
    }
}
