
@extends('layouts.app')

@section('title', 'Усі заявки — CodeStudy')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-14">

    <a href="{{ route('admin.index') }}"
       class="text-indigo-400">
        ← До адміністративної панелі
    </a>

    <h1 class="text-4xl font-bold mt-6 mb-3">
        Заявки студентів
    </h1>

    <p class="text-slate-400 mb-8">
        Перегляд записів на навчальні курси
    </p>

    <form method="GET"
          action="{{ route('admin.applications.index') }}"
          class="bg-slate-900 border border-slate-800 rounded-xl p-6 mb-8">

        <div class="grid md:grid-cols-2 gap-5">

            <div>

                <label class="block mb-2">
                    Пошук студента
                </label>

                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Ім'я або електронна пошта"
                       class="w-full bg-slate-800 rounded-lg p-3">

            </div>

            <div>

                <label class="block mb-2">
                    Статус заявки
                </label>

                <select name="status"
                        class="w-full bg-slate-800 rounded-lg p-3">

                    <option value="">Усі заявки</option>

                    <option value="active"
                        @selected(request('status') === 'active')>
                        Активні
                    </option>

                    <option value="cancelled"
                        @selected(request('status') === 'cancelled')>
                        Скасовані
                    </option>

                </select>

            </div>

        </div>

        <div class="flex gap-3 mt-5">

            <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-500 px-6 py-3 rounded-lg">
                Знайти
            </button>

            <a href="{{ route('admin.applications.index') }}"
               class="bg-slate-800 px-6 py-3 rounded-lg">
                Скинути
            </a>

        </div>

    </form>

    <p class="text-slate-400 mb-5">
        Знайдено заявок: {{ $applications->total() }}
    </p>

    <div class="overflow-x-auto bg-slate-900 border border-slate-800 rounded-xl">

        <table class="w-full text-left">

            <thead class="bg-slate-800">

                <tr>
                    <th class="p-4">ID</th>
                    <th class="p-4">Студент</th>
                    <th class="p-4">Курс</th>
                    <th class="p-4">Дата заявки</th>
                    <th class="p-4">Статус</th>
                </tr>

            </thead>

            <tbody>

                @forelse($applications as $application)

                    <tr class="border-t border-slate-800">

                        <td class="p-4">
                            {{ $application->id }}
                        </td>

                        <td class="p-4">

                            <p class="font-semibold">
                                {{ $application->user->name }}
                            </p>

                            <p class="text-sm text-slate-400">
                                {{ $application->user->email }}
                            </p>

                        </td>

                        <td class="p-4">
                            {{ $application->item->title }}
                        </td>

                        <td class="p-4">
                            {{ $application->created_at->format('d.m.Y H:i') }}
                        </td>

                        <td class="p-4">

                            @if($application->status === 'active')

                                <span class="bg-emerald-900/40 text-emerald-400 px-3 py-2 rounded-lg">
                                    Активна
                                </span>

                            @else

                                <span class="bg-red-900/40 text-red-400 px-3 py-2 rounded-lg">
                                    Скасована
                                </span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="5"
                            class="p-10 text-center text-slate-400">
                            Заявок не знайдено.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-8">
        {{ $applications->links() }}
    </div>

</div>

@endsection
