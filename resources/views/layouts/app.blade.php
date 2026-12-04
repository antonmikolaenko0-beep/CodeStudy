
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CodeStudy')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-950 text-white min-h-screen flex flex-col">

    <header class="bg-slate-900 border-b border-slate-800">

        <nav class="max-w-7xl mx-auto px-6 py-5 flex flex-wrap items-center justify-between gap-5">

            <a href="{{ route('home') }}"
               class="text-2xl font-bold text-indigo-400">
                &lt;/&gt; CodeStudy
            </a>

            <div class="flex flex-wrap items-center gap-5 text-sm text-slate-300">

                <a href="{{ route('home') }}">Головна</a>

                <a href="{{ route('items.index') }}">
                    Каталог курсів
                </a>

                <a href="/#languages">Мови програмування</a>

                <a href="/#resources">Корисні ресурси</a>

                @guest

                    <a href="{{ route('login') }}"
                       class="hover:text-indigo-400">
                        Увійти
                    </a>

                    <a href="{{ route('register') }}"
                       class="bg-indigo-600 hover:bg-indigo-500 px-4 py-2 rounded-lg">
                        Реєстрація
                    </a>

                @endguest

                @auth
                @if(Auth::user()->isAdmin())

    <a href="{{ route('admin.index') }}"
       class="text-yellow-400 font-semibold">
        Адмін-панель
    </a>

@endif
                <a href="{{ route('profile') }}"
   class="hover:text-indigo-400">
    Особистий кабінет
</a>

                    <span class="text-indigo-400 font-semibold">
                        {{ Auth::user()->name }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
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

    @if(session('success'))

        <div class="max-w-7xl mx-auto w-full px-6 mt-5">
            <div class="bg-emerald-900/40 text-emerald-300 p-4 rounded-xl">
                {{ session('success') }}
            </div>
        </div>

    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-slate-900 border-t border-slate-800 text-center py-8 text-slate-400">
        © 2026 CodeStudy — Курсова робота №11
    </footer>

</body>
</html>
