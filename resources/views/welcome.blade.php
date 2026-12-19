
<!DOCTYPE html>
<html lang="uk">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ config('app.name', 'CodeStudy') }} — Мови програмування</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-950 text-white font-sans">

    <!-- Навігаційне меню -->
    <header class="sticky top-0 z-50 bg-slate-900 border-b border-slate-800">

        <nav class="max-w-7xl mx-auto px-6 py-5 flex flex-wrap items-center justify-between gap-5">

            <a href="{{ route('home') }}"
               class="text-2xl font-bold text-indigo-400">
                &lt;/&gt; CodeStudy
            </a>

            <div class="flex flex-wrap items-center gap-6 text-sm text-slate-300">

                <a href="{{ route('items.index') }}"
                   class="hover:text-indigo-400">
                    Каталог курсів
                </a>

                <a href="{{ route('home') }}#about"
                   class="hover:text-indigo-400">
                    Характеристика
                </a>

                <a href="{{ route('home') }}#languages"
                   class="hover:text-indigo-400">
                    Мови програмування
                </a>

                <a href="{{ route('home') }}#areas"
                   class="hover:text-indigo-400">
                    Сфери використання
                </a>

                <a href="{{ route('home') }}#resources"
                   class="hover:text-indigo-400">
                    Корисні ресурси
                </a>

                @guest

                    <a href="{{ route('login') }}"
                       class="hover:text-indigo-400">
                        Увійти
                    </a>

                    <a href="{{ route('register') }}"
                       class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-lg">
                        Реєстрація
                    </a>

                @endguest

                @auth

                    @if(auth()->user()->isAdmin())

                        <a href="{{ route('admin.index') }}"
                           class="text-yellow-400 font-semibold">
                            Адмін-панель
                        </a>

                    @endif

                    <a href="{{ route('profile') }}"
                       class="hover:text-indigo-400">
                        Особистий кабінет
                    </a>

                    <span class="text-indigo-400 font-bold">
                        {{ auth()->user()->name }}
                    </span>

                    <form method="POST"
                          action="{{ route('logout') }}">

                        @csrf

                        <button type="submit"
                                class="bg-slate-800 hover:bg-red-600 px-4 py-2 rounded-lg">
                            Вийти
                        </button>

                    </form>

                @endauth

            </div>

        </nav>

    </header>

    <main>

        <!-- Головний екран -->
        <section class="bg-linear-to-br from-slate-950 via-indigo-950 to-slate-900 py-28 px-6 text-center">

            <p class="text-indigo-400 font-semibold tracking-widest mb-5">
                НАВЧАЛЬНА ПЛАТФОРМА
            </p>

            <h1 class="text-5xl md:text-7xl font-bold mb-6">
                Відкрий світ<br>
                <span class="text-indigo-400">
                    програмування
                </span>
            </h1>

            <p class="text-slate-400 text-lg max-w-2xl mx-auto mb-10">
                Дізнавайся про популярні мови програмування,
                вивчай сучасні технології та розвивай
                власні професійні навички.
            </p>

            <a href="{{ route('home') }}#languages"
               class="inline-block bg-indigo-600 hover:bg-indigo-500 px-8 py-4 rounded-xl font-semibold transition">
                Почати навчання
            </a>

        </section>

        <!-- Загальна характеристика -->
        <section id="about"
                 class="max-w-7xl mx-auto px-6 py-20 scroll-mt-24">

            <p class="text-indigo-400 mb-3">
                01 / ПРО ПРОГРАМУВАННЯ
            </p>

            <h2 class="text-4xl font-bold mb-6">
                Загальна характеристика
            </h2>

            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-8">

                <p class="text-slate-300 text-lg leading-relaxed">
                    Мова програмування — це формальна мова,
                    призначена для створення комп'ютерних програм.
                    Вона дозволяє описувати алгоритми, обробляти
                    інформацію та керувати виконанням команд.
                </p>

                <p class="text-slate-400 mt-5 leading-relaxed">
                    Сучасні мови програмування використовуються
                    для розроблення вебсайтів, мобільних застосунків,
                    комп'ютерних ігор, систем штучного інтелекту
                    та автоматизації різноманітних процесів.
                </p>

            </div>

        </section>

        <!-- Популярні мови програмування -->
        <section id="languages"
                 class="max-w-7xl mx-auto px-6 py-16 scroll-mt-24">

            <p class="text-indigo-400 mb-3">
                02 / ТЕХНОЛОГІЇ
            </p>

            <h2 class="text-4xl font-bold mb-10">
                Популярні мови програмування
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                @foreach([
                    ['Python', 'PY', 'Штучний інтелект, аналіз даних та автоматизація.'],
                    ['JavaScript', 'JS', 'Інтерактивні вебсайти та сучасні WEB-застосунки.'],
                    ['C++', 'C++', 'Комп’ютерні ігри та високопродуктивні системи.'],
                    ['Java', 'JV', 'Корпоративні системи та мобільні застосунки.'],
                    ['PHP', 'PHP', 'Серверна частина сайтів та фреймворк Laravel.'],
                    ['C#', 'C#', 'Програми для Windows та розроблення ігор.']
                ] as $language)

                    <article class="bg-slate-900 border border-slate-800 rounded-2xl p-7 hover:border-indigo-500 transition">

                        <div class="w-16 h-16 rounded-xl bg-indigo-500/20 text-indigo-400 flex items-center justify-center text-2xl font-bold mb-5">

                            {{ $language[1] }}

                        </div>

                        <h3 class="text-2xl font-bold mb-3">
                            {{ $language[0] }}
                        </h3>

                        <p class="text-slate-400 leading-relaxed">
                            {{ $language[2] }}
                        </p>

                    </article>

                @endforeach

            </div>

        </section>

        <!-- Сфери використання -->
        <section id="areas"
                 class="max-w-7xl mx-auto px-6 py-20 scroll-mt-24">

            <p class="text-indigo-400 mb-3">
                03 / МОЖЛИВОСТІ
            </p>

            <h2 class="text-4xl font-bold mb-10">
                Сфери використання
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                @foreach([
                    ['WEB-розроблення', 'Створення сайтів, інтернет-магазинів та вебсервісів.'],
                    ['Штучний інтелект', 'Машинне навчання, нейронні мережі та аналіз даних.'],
                    ['Мобільні застосунки', 'Розроблення програм для смартфонів і планшетів.'],
                    ['Розроблення ігор', 'Створення комп’ютерних ігор та графічних систем.']
                ] as $area)

                    <article class="bg-slate-900 border border-slate-800 p-8 rounded-2xl">

                        <h3 class="text-xl font-bold text-indigo-400 mb-3">
                            {{ $area[0] }}
                        </h3>

                        <p class="text-slate-400">
                            {{ $area[1] }}
                        </p>

                    </article>

                @endforeach

            </div>

        </section>

        <!-- Корисні ресурси -->
        <section id="resources"
                 class="max-w-7xl mx-auto px-6 py-20 scroll-mt-24">

            <p class="text-indigo-400 mb-3">
                04 / НАВЧАННЯ
            </p>

            <h2 class="text-4xl font-bold mb-10">
                Корисні ресурси
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                @foreach([
                    ['W3Schools', 'https://www.w3schools.com/'],
                    ['MDN Web Docs', 'https://developer.mozilla.org/'],
                    ['Python Documentation', 'https://docs.python.org/3/'],
                    ['Laravel Documentation', 'https://laravel.com/docs/12.x']
                ] as $resource)

                    <a href="{{ $resource[1] }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="bg-slate-900 border border-slate-800 rounded-xl p-6 flex justify-between hover:border-indigo-500 transition">

                        <span class="font-semibold">
                            {{ $resource[0] }}
                        </span>

                        <span class="text-indigo-400">
                            ↗
                        </span>

                    </a>

                @endforeach

            </div>

        </section>

    </main>

    <!-- Нижня частина сайту -->
    <footer class="bg-slate-900 border-t border-slate-800 py-10 text-center px-6">

        <a href="{{ route('home') }}"
           class="inline-block text-2xl font-bold text-indigo-400 mb-3">
            &lt;/&gt; CodeStudy
        </a>

        <p class="text-slate-400">
            Курсова робота — Варіант №11
        </p>

        <p class="text-slate-500 mt-2">
            © {{ now()->year }} CodeStudy. Мови програмування.
        </p>

    </footer>

</body>
</html>
