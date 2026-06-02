@extends('layouts.app')

@section('content')

<div class="text-center">
    <h2 class="text-3xl font-bold text-gray-800 mb-6">
        Bienvenido a VinculaBolivia 🚀
    </h2>

    <div class="flex gap-4 justify-center">
        <a href="{{ route('login') }}"
           class="bg-indigo-600 text-white px-6 py-2 rounded-lg">
            Iniciar sesión
        </a>

        <a href="{{ route('register') }}"
           class="bg-gray-300 px-6 py-2 rounded-lg">
            Registrarse
        </a>
    </div>
</div>

@endsection