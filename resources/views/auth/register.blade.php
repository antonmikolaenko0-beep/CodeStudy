
@extends('layouts.app')

@section('title', 'Реєстрація — CodeStudy')

@section('content')

<div class="max-w-md mx-auto px-6 py-16">

    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-8">

        <h1 class="text-3xl font-bold text-center mb-3">
            Реєстрація
        </h1>

        <p class="text-slate-400 text-center mb-8">
            Створи власний обліковий запис CodeStudy
        </p>

        @if($errors->any())
            <div class="bg-red-900/40 text-red-300 rounded-lg p-4 mb-5">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">

            @csrf

            <label for="name" class="block mb-2">Ім'я</label>

            <input id="name" type="text" name="name"
                   value="{{ old('name') }}"
                   required maxlength="100"
                   placeholder="Ваше ім'я"
                   class="w-full bg-slate-800 rounded-lg p-3 mb-5">

            <label for="email" class="block mb-2">Електронна пошта</label>

            <input id="email" type="email" name="email"
                   value="{{ old('email') }}"
                   required autocomplete="email"
                   placeholder="example@gmail.com"
                   class="w-full bg-slate-800 rounded-lg p-3 mb-5">

            <label for="password" class="block mb-2">Пароль</label>

            <input id="password" type="password" name="password"
                   required minlength="8" maxlength="72"
                   autocomplete="new-password"
                   placeholder="Мінімум 8 символів"
                   class="w-full bg-slate-800 rounded-lg p-3 mb-5">

            <label for="password_confirmation" class="block mb-2">
                Підтвердження пароля
            </label>

            <input id="password_confirmation" type="password"
                   name="password_confirmation"
                   required autocomplete="new-password"
                   placeholder="Повторіть пароль"
                   class="w-full bg-slate-800 rounded-lg p-3 mb-6">

            <button type="submit"
                    class="w-full bg-indigo-600 hover:bg-indigo-500 rounded-lg py-3 font-bold">
                Зареєструватися
            </button>

        </form>

        <p class="text-slate-400 text-center mt-6">
            Вже маєш обліковий запис?

            <a href="{{ route('login') }}" class="text-indigo-400">
                Увійти
            </a>
        </p>

    </div>

</div>

@endsection
