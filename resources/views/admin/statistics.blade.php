
@extends('layouts.app')

@section('title', 'Статистика — CodeStudy')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-14">

    <a href="{{ route('admin.index') }}"
       class="text-indigo-400">
        ← До адміністративної панелі
    </a>

    <h1 class="text-4xl font-bold mt-6 mb-3">
        Статистика платформи
    </h1>

    <p class="text-slate-400 mb-10">
        Аналітика навчальної платформи CodeStudy
    </p>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-5 mb-10">

        @foreach([
            ['Користувачі', $stats['users']],
            ['Навчальні курси', $stats['courses']],
            ['Усі заявки', $stats['total']],
            ['Активні заявки', $stats['active']]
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

    <div class="grid md:grid-cols-2 gap-6 mb-10">

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-8">

            <h2 class="text-2xl font-bold mb-8">
                Статуси заявок
            </h2>

            <div class="flex justify-between mb-3">
                <span class="text-emerald-400">Активні</span>
                <span>{{ $stats['active'] }}</span>
            </div>

            <div class="bg-slate-800 rounded-full h-5 overflow-hidden mb-6">

                <div class="bg-emerald-500 h-full rounded-full"
                     style="width: {{ $stats['active_percent'] }}%">
                </div>

            </div>

            <div class="flex justify-between mb-3">
                <span class="text-red-400">Скасовані</span>
                <span>{{ $stats['cancelled'] }}</span>
            </div>

            <div class="bg-slate-800 rounded-full h-5 overflow-hidden">

                <div class="bg-red-500 h-full rounded-full"
                     style="width: {{ $stats['cancelled_percent'] }}%">
                </div>

            </div>

        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-8">

            <h2 class="text-2xl font-bold mb-6">
                Заповненість курсів
            </h2>

            <p class="text-6xl font-bold text-indigo-400 mb-6">
                {{ $stats['occupancy'] }}%
            </p>

            <div class="bg-slate-800 h-5 rounded-full overflow-hidden mb-6">

                <div class="bg-indigo-500 h-full rounded-full"
                     style="width: {{ min(100, $stats['occupancy']) }}%">
                </div>

            </div>

            <p class="text-slate-400">
                Зайнято місць: {{ $stats['active'] }}
            </p>

            <p class="text-slate-400 mt-2">
                Загальна кількість місць: {{ $stats['capacity'] }}
            </p>

        </div>

    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-8 mb-10">

        <h2 class="text-2xl font-bold mb-8">
            Курси за категоріями
        </h2>

        @forelse($categories as $category)

            <div class="mb-6">

                <div class="flex justify-between mb-3">

                    <span>{{ $category->name }}</span>

                    <span class="text-indigo-400 font-bold">
                        {{ $category->courses_count }}
                    </span>

                </div>

                <div class="bg-slate-800 rounded-full h-5 overflow-hidden">

                    <div class="bg-indigo-500 h-full rounded-full"
                         style="width: {{ $stats['courses'] > 0 ? $category->courses_count / $stats['courses'] * 100 : 0 }}%">
                    </div>

                </div>

            </div>

        @empty

            <p class="text-slate-400">
                Категорій поки немає.
            </p>

        @endforelse

    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-8">

        <h2 class="text-2xl font-bold mb-8">
            ТОП-5 популярних курсів
        </h2>

        @forelse($popular as $item)

            <div class="mb-6">

                <div class="flex justify-between mb-3">

                    <span>{{ $item->title }}</span>

                    <span class="text-emerald-400">
                        {{ $item->active_applications_count }} заявок
                    </span>

                </div>

                <div class="bg-slate-800 h-5 rounded-full overflow-hidden">

                    <div class="bg-emerald-500 h-full rounded-full"
                         style="width: {{ $item->capacity > 0 ? min(100, $item->active_applications_count / $item->capacity * 100) : 0 }}%">
                    </div>

                </div>

            </div>

        @empty

            <p class="text-slate-400">
                Курсів поки немає.
            </p>

        @endforelse

    </div>

</div>

@endsection
