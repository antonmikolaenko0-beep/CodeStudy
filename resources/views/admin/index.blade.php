
@extends('layouts.app')

@section('title', 'Адміністративна панель — CodeStudy')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-14">

    <p class="text-indigo-400 mb-3">
        CODESTUDY / ADMIN
    </p>

    <h1 class="text-4xl font-bold mb-3">
        Адміністративна панель
    </h1>

    <p class="text-slate-400 mb-10">
        Керування навчальною платформою CodeStudy
    </p>

    <div class="grid grid-cols-2 md:grid-cols-3 gap-5 mb-12">

        @foreach([
            ['Користувачі', $stats['users']],
            ['Категорії', $stats['categories']],
            ['Усі курси', $stats['items']],
            ['Опубліковані курси', $stats['published']],
            ['Активні заявки', $stats['active']],
            ['Скасовані заявки', $stats['cancelled']]
        ] as $stat)

            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">

                <p class="text-slate-400 mb-3">
                    {{ $stat[0] }}
                </p>

                <p class="text-4xl font-bold text-indigo-400">
                    {{ $stat[1] }}
                </p>

            </div>

        @endforeach

    </div>

    <h2 class="text-3xl font-bold mb-6">
        Навчальні курси
    </h2>
    <a href="{{ route('admin.items.create') }}"
   class="inline-block bg-indigo-600 hover:bg-indigo-500 px-6 py-3 rounded-xl mb-6 font-bold">
    + Створити курс
</a>
<a href="{{ route('admin.applications.index') }}"
   class="inline-block bg-slate-800 hover:bg-slate-700 px-6 py-3 rounded-xl mb-6 font-bold">
    Переглянути заявки
</a>
<a href="{{ route('admin.statistics') }}"
   class="inline-block bg-emerald-600 hover:bg-emerald-500 px-6 py-3 rounded-xl mb-6 font-bold">
    Статистика
</a>

@error('course')
    <div class="bg-red-900/40 text-red-300 p-4 rounded-xl mb-6">
        {{ $message }}
    </div>
@enderror

    <div class="overflow-x-auto bg-slate-900 border border-slate-800 rounded-2xl">

        <table class="w-full text-left">

            <thead class="bg-slate-800">

                <tr>
                    <th class="p-4">ID</th>
                    <th class="p-4">Назва</th>
                    <th class="p-4">Категорія</th>
                    <th class="p-4">Статус</th>
                    <th class="p-4">Заявки</th>
                    <th class="p-4">Місця</th>
                    <th class="p-4">Дії</th>
                </tr>

            </thead>

            <tbody>

                @foreach($items as $item)

                    <tr class="border-t border-slate-800">

                        <td class="p-4">
                            {{ $item->id }}
                        </td>

                        <td class="p-4 font-semibold">
                            {{ $item->title }}
                        </td>

                        <td class="p-4 text-slate-400">
                            {{ $item->category->name }}
                        </td>

                        <td class="p-4">

                            @if($item->status === 'published')

                                <span class="text-emerald-400">
                                    Опубліковано
                                </span>

                            @elseif($item->status === 'draft')

                                <span class="text-yellow-400">
                                    Чернетка
                                </span>

                            @else

                                <span class="text-slate-400">
                                    Архів
                                </span>

                            @endif

                        </td>

                        <td class="p-4">
                            {{ $item->active_applications_count }}
                        </td>

                        <td class="p-4">
                            {{ $item->capacity }}
                        </td>

<td class="p-4">

    <div class="flex flex-wrap gap-2">

        <a href="{{ route('admin.items.edit', $item) }}"
           class="bg-indigo-600 hover:bg-indigo-500 px-3 py-2 rounded-lg text-sm">
            Редагувати
        </a>

        <form method="POST"
              action="{{ route('admin.items.destroy', $item) }}"
              onsubmit="return confirm('Видалити цей курс?')">

            @csrf
            @method('DELETE')

            <button type="submit"
                    class="bg-red-600 hover:bg-red-500 px-3 py-2 rounded-lg text-sm">
                Видалити
            </button>

        </form>

    </div>

</td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

    <div class="mt-8">
        {{ $items->links() }}
    </div>

</div>

@endsection
