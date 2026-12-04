
@extends('layouts.app')

@section('title', $item->title . ' — CodeStudy')

@section('content')

<div class="max-w-5xl mx-auto px-6 py-14">

    <a href="{{ route('items.index') }}"
       class="text-indigo-400">
        ← Повернутися до каталогу
    </a>

    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden mt-6">

        @if($item->image_path)
            <img src="{{ asset('storage/'.$item->image_path) }}"
                 alt="{{ $item->title }}"
                 class="w-full h-64 object-cover">
        @else
            <div class="h-64 bg-gradient-to-br from-indigo-950 to-slate-800 flex items-center justify-center">
                <span class="text-8xl text-indigo-400 font-bold">
                    &lt;/&gt;
                </span>
            </div>
        @endif

        <div class="p-8">

            <p class="text-indigo-400 mb-3">
                {{ $item->category->name }}
            </p>

            <h1 class="text-4xl font-bold mb-6">
                {{ $item->title }}
            </h1>

            <p class="text-slate-300 text-lg leading-relaxed mb-8">
                {{ $item->description }}
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div class="bg-slate-800 p-5 rounded-xl">
                    <p class="text-slate-400">Дата початку</p>
                    <p class="text-xl font-semibold">
                        {{ $item->starts_at->format('d.m.Y H:i') }}
                    </p>
                </div>

                <div class="bg-slate-800 p-5 rounded-xl">
                    <p class="text-slate-400">Дата завершення</p>
                    <p class="text-xl font-semibold">
                        {{ $item->ends_at->format('d.m.Y H:i') }}
                    </p>
                </div>

                <div class="bg-slate-800 p-5 rounded-xl">
                    <p class="text-slate-400">Максимальна кількість місць</p>
                    <p class="text-2xl font-bold">
                        {{ $item->capacity }}
                    </p>
                </div>

                <div class="bg-slate-800 p-5 rounded-xl">
                    <p class="text-slate-400">Активні заявки</p>
                    <p class="text-2xl font-bold">
                        {{ $item->active_applications_count }}
                    </p>
                </div>

                <div class="bg-slate-800 p-5 rounded-xl">
                    <p class="text-slate-400">Вільні місця</p>
                    <p class="text-2xl font-bold text-emerald-400">
                        {{ $item->available_places }}
                    </p>
                </div>

            </div>

            @if($item->available_places == 0)
                <p class="bg-red-900/40 text-red-400 p-4 rounded-xl mt-6">
                    На цьому курсі всі місця зайняті.
                </p>
            @else
                <p class="bg-indigo-900/40 text-indigo-300 p-4 rounded-xl mt-6">
                    На курсі є вільні місця.
                </p>
            @endif

@if($errors->any())
    <div class="bg-red-900/40 text-red-300 p-4 rounded-xl mt-6">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<div class="mt-8">

    @guest

        <a href="{{ route('login') }}"
           class="inline-block bg-indigo-600 hover:bg-indigo-500 px-6 py-4 rounded-xl font-bold">
            Увійти для запису на курс
        </a>

    @endguest

    @auth

        @if($hasActiveApplication)

            <p class="text-emerald-400 font-bold mb-4">
                Ви вже записані на цей курс.
            </p>

            <form method="POST"
                  action="{{ route('applications.destroy', $item) }}"
                  onsubmit="return confirm('Скасувати заявку?')">

                @csrf
                @method('DELETE')

                <button type="submit"
                        class="bg-red-600 hover:bg-red-500 px-6 py-4 rounded-xl font-bold">
                    Скасувати заявку
                </button>

            </form>

        @elseif($item->starts_at->isPast())

            <p class="text-red-400 font-bold">
                Запис на курс завершено.
            </p>

        @elseif($item->available_places > 0)

            <form method="POST"
                  action="{{ route('applications.store', $item) }}">

                @csrf

                <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-500 px-6 py-4 rounded-xl font-bold">
                    Записатися на курс
                </button>

            </form>

        @else

            <button disabled
                    class="bg-slate-700 text-slate-400 px-6 py-4 rounded-xl cursor-not-allowed">
                Немає вільних місць
            </button>

        @endif

    @endauth

</div>


        </div>

    </div>

</div>

@endsection
