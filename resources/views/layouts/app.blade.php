<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SIM-Surat')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 text-gray-800">

    <nav class="bg-white border-b border-gray-200 px-6 py-4">
        <div class="flex flex-wrap items-center gap-4">
            <a href="{{ route('dashboard') }}"
               class="font-semibold text-blue-600 hover:text-blue-800">
                Dashboard
            </a>

            <a href="{{ route('surat-masuk.index') }}"
               class="text-gray-700 hover:text-blue-600">
                Surat Masuk
            </a>

            <a href="{{ route('surat-keluar.index') }}"
               class="text-gray-700 hover:text-blue-600">
                Surat Keluar
            </a>

            @auth
                <span class="text-sm text-gray-600">
                    Masuk sebagai: {{ auth()->user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="rounded bg-red-600 px-3 py-2 text-sm text-white hover:bg-red-700">
                        Keluar
                    </button>
                </form>
            @endauth
        </div>
    </nav>

    <main class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        @yield('content')
    </main>

</body>
</html>
