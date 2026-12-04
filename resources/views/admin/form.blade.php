
@extends('layouts.app')

@section('title', 'Керування курсом — CodeStudy')

@section('content')

<div class="max-w-3xl mx-auto px-6 py-14">

    <a href="{{ route('admin.index') }}"
       class="text-indigo-400">
        ← До адміністративної панелі
    </a>

    <h1 class="text-4xl font-bold my-8">
        {{ $item->exists ? 'Редагування курсу' : 'Створення курсу' }}
    </h1>

    @if($errors->any())
        <div class="bg-red-900/40 text-red-300 rounded-xl p-5 mb-6">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" enctype="multipart/form-data"
          action="{{ $item->exists
              ? route('admin.items.update', $item)
              : route('admin.items.store') }}"
          class="bg-slate-900 border border-slate-800 rounded-2xl p-8">

        @csrf

        @if($item->exists)
            @method('PUT')
        @endif

        <label class="block mb-2">Назва курсу</label>

        <input type="text" name="title"
               value="{{ old('title', $item->title) }}"
               required maxlength="150"
               class="w-full bg-slate-800 rounded-lg p-3 mb-6">

        <label class="block mb-2">Опис курсу</label>

        <textarea name="description"
                  rows="5" required maxlength="5000"
                  class="w-full bg-slate-800 rounded-lg p-3 mb-6">{{ old('description', $item->description) }}</textarea>

        <label class="block mb-2">Категорія</label>

        <select name="category_id" required
                class="w-full bg-slate-800 rounded-lg p-3 mb-6">

            @foreach($categories as $category)

                <option value="{{ $category->id }}"
                    @selected(old('category_id', $item->category_id) == $category->id)>

                    {{ $category->name }}

                </option>

            @endforeach

        </select>

        <label class="block mb-2">Дата початку</label>

        <input type="datetime-local" name="starts_at"
               value="{{ old('starts_at', $item->starts_at?->format('Y-m-d\TH:i')) }}"
               required
               class="w-full bg-slate-800 rounded-lg p-3 mb-6">

        <label class="block mb-2">Дата завершення</label>

        <input type="datetime-local" name="ends_at"
               value="{{ old('ends_at', $item->ends_at?->format('Y-m-d\TH:i')) }}"
               required
               class="w-full bg-slate-800 rounded-lg p-3 mb-6">

        <label class="block mb-2">Кількість місць</label>

        <input type="number" name="capacity"
               value="{{ old('capacity', $item->capacity ?? 25) }}"
               min="1" max="10000" required
               class="w-full bg-slate-800 rounded-lg p-3 mb-6">

<label class="block mb-2">
    Зображення курсу
</label>

@if($item->image_path)

    <img src="{{ asset('storage/'.$item->image_path) }}"
         alt="{{ $item->title }}"
         class="w-full h-48 object-cover rounded-xl mb-4">

@endif

<input type="file"
       name="image"
       accept="image/jpeg,image/png,image/webp"
       class="w-full bg-slate-800 rounded-lg p-3 mb-2">

<p class="text-slate-400 text-sm mb-6">
    Формати: JPG, PNG, WEBP. Максимальний розмір — 2 МБ.
</p>

        <label class="block mb-2">Статус курсу</label>

        <select name="status"
                class="w-full bg-slate-800 rounded-lg p-3 mb-8">

            @foreach([
                'draft' => 'Чернетка',
                'published' => 'Опубліковано',
                'archived' => 'Архів'
            ] as $value => $label)

                <option value="{{ $value }}"
                    @selected(old('status', $item->status ?? 'draft') === $value)>

                    {{ $label }}

                </option>

            @endforeach

        </select>

        <div class="flex gap-4">

            <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-500 px-6 py-3 rounded-xl font-bold">
                Зберегти курс
            </button>

            <a href="{{ route('admin.index') }}"
               class="bg-slate-800 px-6 py-3 rounded-xl">
                Скасувати
            </a>

        </div>

    </form>

</div>

@endsection
