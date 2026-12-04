
@extends('layouts.app')

@section('title', 'Каталог курсів — CodeStudy')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-14">

    <p class="text-indigo-400 mb-3">
        CODESTUDY / НАВЧАННЯ
    </p>

    <h1 class="text-4xl font-bold mb-4">
        Каталог навчальних курсів
    </h1>

    <p class="text-slate-400 mb-8">
        Обирай напрям програмування та розпочинай навчання.
    </p>

    @if($errors->any())
        <div class="bg-red-900/40 text-red-300 p-4 rounded-xl mb-6">
            Перевір правильність параметрів пошуку.
        </div>
    @endif

    <form method="GET"
          action="{{ route('items.index') }}"
          class="bg-slate-900 border border-slate-800 rounded-2xl p-6 mb-10">

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

            <div>
                <label class="block mb-2 text-slate-400">Пошук</label>
                <input type="text" name="search"
                       value="{{ request('search') }}"
                       placeholder="Назва курсу"
                       class="w-full bg-slate-800 rounded-lg p-3">
            </div>

            <div>
                <label class="block mb-2 text-slate-400">Категорія</label>

                <select name="category"
                        class="w-full bg-slate-800 rounded-lg p-3">

                    <option value="">Усі категорії</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected(request('category') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div>
                <label class="block mb-2 text-slate-400">Дата від</label>
                <input type="date" name="date_from"
                       value="{{ request('date_from') }}"
                       class="w-full bg-slate-800 rounded-lg p-3">
            </div>

            <div>
                <label class="block mb-2 text-slate-400">Дата до</label>
                <input type="date" name="date_to"
                       value="{{ request('date_to') }}"
                       class="w-full bg-slate-800 rounded-lg p-3">
            </div>

        </div>

        <div class="flex gap-4 mt-5">

            <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-500 px-6 py-3 rounded-lg">
                Знайти
            </button>

            <a href="{{ route('items.index') }}"
               class="bg-slate-800 px-6 py-3 rounded-lg">
                Скинути
            </a>

        </div>

    </form>

    <p class="text-slate-400 mb-6">
        Знайдено курсів: {{ $items->total() }}
    </p>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        @forelse($items as $item)

            <article class="course-card "bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden flex flex-col" transition-all duration-300 hover:-translate-y-1 hover:border-indigo-500 hover:shadow-xl hover:shadow-indigo-500/20>

                @if($item->image_path)
                    <img src="{{ asset('storage/'.$item->image_path) }}"
                         alt="{{ $item->title }}"
                         class="w-full h-44 object-cover">
                @else
                    <div class="h-44 bg-gradient-to-br from-indigo-950 to-slate-800 flex items-center justify-center">
                        <span class="text-6xl font-bold text-indigo-400">
                            &lt;/&gt;
                        </span>
                    </div>
                @endif

                <div class="p-6 flex-1 flex flex-col">

                    <p class="text-indigo-400 text-sm mb-3">
                        {{ $item->category->name }}
                    </p>

                    <h2 class="text-2xl font-bold mb-3">
                        {{ $item->title }}
                    </h2>

                    <p class="text-slate-400 mb-5">
                        {{ Str::limit($item->description, 110) }}
                    </p>

                    <p class="text-slate-300 mb-2">
                        Початок:
                        {{ $item->starts_at->format('d.m.Y') }}
                    </p>

                    @if($item->available_places > 0)
                        <p class="text-emerald-400 mb-5">
                            Вільних місць: {{ $item->available_places }}
                        </p>
                    @else
                        <p class="text-red-400 mb-5">
                            Усі місця зайняті
                        </p>
                    @endif

                    <a href="{{ route('items.show', $item) }}"
                       class="mt-auto block text-center bg-indigo-600 hover:bg-indigo-500 rounded-lg py-3">
                        Детальніше
                    </a>

                </div>

            </article>

        @empty

            <p class="text-slate-400 col-span-full text-center py-10">
                За вашим запитом нічого не знайдено.
            </p>

        @endforelse

    </div>

    <div class="mt-10">
        {{ $items->links() }}
    </div>

</div>

@endsection
