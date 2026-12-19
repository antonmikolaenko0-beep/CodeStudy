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

        <x-auth-session-status
            class="mb-4"
            :status="session('status')" />

        <form method="POST"
              action="{{ route('register.store') }}">

            @csrf

            <!-- Ім'я -->

            <div class="mb-5">

                <x-input-label
                    for="name"
                    value="Ім'я"
                    class="text-white! text-base! mb-2" />

                <x-text-input
                    id="name"
                    type="text"
                    name="name"
                    :value="old('name')"
                    required
                    autofocus
                    maxlength="100"
                    autocomplete="name"
                    placeholder="Ваше ім'я"
                    class="block w-full bg-slate-800! text-white! border-transparent! rounded-lg! p-3" />

                <x-input-error
                    :messages="$errors->get('name')"
                    class="mt-2" />

            </div>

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
                    maxlength="255"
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
                    minlength="8"
                    maxlength="72"
                    autocomplete="new-password"
                    placeholder="Мінімум 8 символів"
                    class="block w-full bg-slate-800! text-white! border-transparent! rounded-lg! p-3" />

                <x-input-error
                    :messages="$errors->get('password')"
                    class="mt-2" />

            </div>

            <!-- Підтвердження пароля -->

            <div class="mb-6">

                <x-input-label
                    for="password_confirmation"
                    value="Підтвердження пароля"
                    class="text-white! text-base! mb-2" />

                <x-text-input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    required
                    minlength="8"
                    maxlength="72"
                    autocomplete="new-password"
                    placeholder="Повторіть пароль"
                    class="block w-full bg-slate-800! text-white! border-transparent! rounded-lg! p-3" />

                <x-input-error
                    :messages="$errors->get('password_confirmation')"
                    class="mt-2" />

            </div>

            <!-- Кнопка -->

            <x-primary-button
                class="w-full justify-center bg-indigo-600! hover:bg-indigo-500! focus:bg-indigo-600! active:bg-indigo-700! text-white! rounded-lg! py-3! text-base! font-bold! normal-case! tracking-normal!">

                Зареєструватися

            </x-primary-button>

        </form>

        <p class="text-slate-400 text-center mt-6">

            Вже маєш обліковий запис?

            <a href="{{ route('login') }}"
               class="text-indigo-400 hover:text-indigo-300">

                Увійти

            </a>

        </p>

    </div>

</div>

@endsection
