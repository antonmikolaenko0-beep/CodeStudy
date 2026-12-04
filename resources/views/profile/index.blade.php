
@extends('layouts.app')

@section('title', 'Особистий кабінет — CodeStudy')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-14">

    <p class="text-indigo-400 mb-3">
        CODESTUDY / ПРОФІЛЬ
    </p>

    <h1 class="text-4xl font-bold mb-8">
        Особистий кабінет
    </h1>

    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-8 mb-10">

        <h2 class="text-2xl font-bold mb-5">
            Особисті дані
        </h2>

        <p class="text-slate-400">Ім'я</p>
        <p class="text-xl mb-5">{{ $user->name }}</p>

        <p class="text-slate-400">Електронна пошта</p>
        <p class="text-xl mb-5">{{ $user->email }}</p>

        <p class="text-slate-400">Роль</p>

        <p class="text-indigo-400 font-semibold">
            {{ $user->isAdmin() ? 'Адміністратор' : 'Студент' }}
        </p>

    </div>

    <h2 class="text-3xl font-bold mb-6">
        Мої заявки
    </h2>

    <div class="overflow-x-auto bg-slate-900 rounded-2xl border border-slate-800">

        <table class="w-full text-left">

            <thead class="bg-slate-800 text-slate-300">
                <tr>
                    <th class="p-5">Курс</th>
                    <th class="p-5">Дата заявки</th>
                    <th class="p-5">Статус</th>
                    <th class="p-5">Дії</th>
                </tr>
            </thead>

            <tbody>

                @forelse($applications as $application)

                    <tr class="border-t border-slate-800">

                        <td class="p-5">
                            @if($application->item->status === 'published')
                                <a href="{{ route('items.show', $application->item) }}"
                                   class="text-indigo-400">
                                    {{ $application->item->title }}
                                </a>
                            @else
                                {{ $application->item->title }}
                            @endif
                        </td>

                        <td class="p-5">
                            {{ $application->created_at->format('d.m.Y H:i') }}
                        </td>

                        <td class="p-5">

                            @if($application->status === 'active')

                                <span class="text-emerald-400">
                                    Активна
                                </span>

                            @else

                                <span class="text-red-400">
                                    Скасована
                                </span>

                            @endif

                        </td>

                        <td class="p-5">

                            @if($application->status === 'active')

                                <form method="POST"
                                      action="{{ route('applications.destroy', $application->item) }}"
                                      onsubmit="return confirm('Скасувати заявку?')">

                                    @csrf
                                    @method('DELETE')

                                    <button class="bg-red-600 hover:bg-red-500 px-4 py-2 rounded-lg">
                                        Скасувати
                                    </button>

                                </form>

                            @else

                                <span class="text-slate-500">—</span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="p-8 text-center text-slate-400">
                            Ви ще не подавали заявок.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <a href="{{ route('items.index') }}"
       class="inline-block mt-8 bg-indigo-600 hover:bg-indigo-500 px-6 py-3 rounded-xl">

        Перейти до каталогу

    </a>

</div>

@endsection
