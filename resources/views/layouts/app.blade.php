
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
        <nav class="max-w-7xl mx-auto px-6 py-5 flex flex-wrap justify-between items-center gap-5">

            <a href="{{ route('home') }}"
               class="text-2xl font-bold text-indigo-400">
                &lt;/&gt; CodeStudy
            </a>

            <div class="flex flex-wrap gap-6 text-slate-300">
                <a href="{{ route('home') }}">Головна</a>

                <a href="{{ route('items.index') }}"
                   class="hover:text-indigo-400">
                    Каталог курсів
                </a>

                <a href="/#languages">Мови програмування</a>
                <a href="/#resources">Корисні ресурси</a>
            </div>

        </nav>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-slate-900 border-t border-slate-800 text-center py-8 text-slate-400">
        © 2026 CodeStudy — Курсова робота №11
    </footer>

</body>
</html>
