<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'VinculaBolivia') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-gray-100 text-gray-900 antialiased">

    <div class="min-h-screen flex">

        @auth

            <x-sidebar />

        @endauth


        <div class="flex-1 flex flex-col">

            @auth

                <x-topbar />

            @endauth


            <main class="flex-1 p-6 lg:p-10">

                @if (isset($slot))

                    {{ $slot }}

                @else

                    @yield('content')

                @endif

            </main>

        </div>

    </div>

</body>

</html>