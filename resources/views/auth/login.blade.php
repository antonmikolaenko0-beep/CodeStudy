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

        <x-auth-session-status
            class="mb-4"
            :status="session('status')" />

        <form method="POST"
              action="{{ route('login.store') }}">

            @csrf

            <!-- Електронна пошта -->

            <div class="mb-5">

                <x-input-label
                    for="email"
                    value="Електронна пошта"
                    class="text-white! text-base! mb-2" />

                <x-text-input
                    id="email"
                    type="email"
                    name="email"
                    :value="old('email')"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="example@gmail.com"
                    class="block w-full bg-slate-800! text-white! border-transparent! rounded-lg! p-3" />

                <x-input-error
                    :messages="$errors->get('email')"
                    class="mt-2" />

            </div>

            <!-- Пароль -->

            <div class="mb-5">

                <x-input-label
                    for="password"
                    value="Пароль"
                    class="text-white! text-base! mb-2" />

                <x-text-input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Введіть пароль"
                    class="block w-full bg-slate-800! text-white! border-transparent! rounded-lg! p-3" />

                <x-input-error
                    :messages="$errors->get('password')"
                    class="mt-2" />

            </div>

            <!-- Запам'ятати мене -->

            <div class="mb-6">

                <label for="remember_me"
                       class="flex items-center gap-2">

                    <input id="remember_me"
                           type="checkbox"
                           name="remember"
                           class="rounded bg-slate-800 accent-indigo-600">

                    <span class="text-sm text-slate-400">
                        Запам'ятати мене
                    </span>

                </label>

            </div>

            <!-- Кнопка -->

            <x-primary-button
                class="w-full justify-center bg-indigo-600! hover:bg-indigo-500! focus:bg-indigo-600! active:bg-indigo-700! text-white! rounded-lg! py-3! text-base! font-bold! normal-case! tracking-normal!">

                Увійти

            </x-primary-button>

        </form>

        <p class="text-slate-400 text-center mt-6">

            Немає облікового запису?

            <a href="{{ route('register') }}"
               class="text-indigo-400">

                Зареєструватися

            </a>

        </p>

    </div>

</div>

@endsection
