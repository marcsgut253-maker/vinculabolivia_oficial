<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>VinculaBolivia</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

    <!-- NAVBAR -->
    <nav class="bg-white shadow px-6 py-4 flex justify-between items-center">

        <h1 class="text-xl font-bold text-indigo-600">
            VinculaBolivia 🚀
        </h1>

        <div class="flex items-center gap-4">

            @guest
                <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">
                    Iniciar sesión
                </a>

                <a href="{{ route('register') }}"
                   class="bg-indigo-600 text-white px-4 py-2 rounded-lg">
                    Registrarse
                </a>
            @endguest

            @auth
                <span class="text-gray-600 text-sm">
                    Hola, {{ auth()->user()->name }}
                </span>

                <a href="{{ route('dashboard') }}" class="text-indigo-600">
                    Dashboard
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-red-500">
                        Cerrar sesión
                    </button>
                </form>
            @endauth

        </div>
    </nav>

    <!-- CONTENIDO -->
    <main class="p-6">
        @yield('content')
    </main>

</body>
</html>