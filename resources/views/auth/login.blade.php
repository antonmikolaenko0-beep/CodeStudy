
@extends('layouts.app')

@section('title', 'Вхід — CodeStudy')

@section('content')

<div class="max-w-md mx-auto px-6 py-20">

    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-8">

        <h1 class="text-3xl font-bold mb-3 text-center">
            Вхід до системи
        </h1>

        <p class="text-slate-400 text-center mb-8">
            Вітаємо у CodeStudy!
        </p>

        @if($errors->any())
            <div class="bg-red-900/40 text-red-300 rounded-lg p-4 mb-5">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">

            @csrf

            <label for="email" class="block mb-2">Електронна пошта</label>

            <input id="email" type="email" name="email"
                   value="{{ old('email') }}"
                   required autocomplete="email"
                   placeholder="example@gmail.com"
                   class="w-full bg-slate-800 rounded-lg p-3 mb-5">

            <label for="password" class="block mb-2">Пароль</label>

            <input id="password" type="password" name="password"
                   required autocomplete="current-password"
                   placeholder="Введіть пароль"
                   class="w-full bg-slate-800 rounded-lg p-3 mb-6">

            <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-500 rounded-lg py-3 font-bold">
                Увійти
            </button>

        </form>

        <p class="text-slate-400 text-center mt-6">
            Немає облікового запису?

            <a href="{{ route('register') }}" class="text-indigo-400">
                Зареєструватися
            </a>
        </p>

    </div>

</div>

@endsection
