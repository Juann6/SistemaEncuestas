<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Sistema Encuestas') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

    <div class="flex">

        <!-- SIDEBAR -->
        <aside class="w-64 h-screen bg-white shadow-md fixed">
            <div class="p-6 font-bold text-xl border-b">
                Sistema Encuestas
            </div>

            <nav class="p-4 space-y-2">

                <a href="{{ route('dashboard') }}"
                   class="block px-4 py-2 rounded hover:bg-gray-200 {{ request()->routeIs('dashboard') ? 'bg-gray-300 font-semibold' : '' }}">
                    Dashboard
                </a>

                <a href="{{ route('empresas.index') }}"
                   class="block px-4 py-2 rounded hover:bg-gray-200 {{ request()->routeIs('empresas.*') ? 'bg-gray-300 font-semibold' : '' }}">
                    Empresas
                </a>

                <a href="{{ route('encuestas.index') }}"
                   class="block px-4 py-2 rounded hover:bg-gray-200 {{ request()->routeIs('encuestas.*') ? 'bg-gray-300 font-semibold' : '' }}">
                    Encuestas
                </a>

                <a href="#"
                   class="block px-4 py-2 rounded hover:bg-gray-200">
                    Reportes (futuro)
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full text-left px-4 py-2 rounded hover:bg-red-200 text-red-700 mt-4">
                        Cerrar sesión
                    </button>
                </form>

            </nav>
        </aside>

        <!-- CONTENIDO PRINCIPAL -->
        <main class="ml-64 p-6 w-full">

            <div class="bg-white shadow rounded p-6">
                {{ $slot }}
            </div>

        </main>

    </div>

</body>
</html>
