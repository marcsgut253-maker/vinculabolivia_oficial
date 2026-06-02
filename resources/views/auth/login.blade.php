@extends('layouts.app')

@section('content')

<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-600 via-purple-600 to-indigo-800 px-6 py-12">

    <div class="w-full max-w-5xl grid lg:grid-cols-2 bg-white/10 backdrop-blur-xl rounded-3xl overflow-hidden shadow-2xl border border-white/20">

        <!-- PANEL IZQUIERDO -->
        <div class="hidden lg:flex flex-col justify-center p-12 text-white relative overflow-hidden">

            <div class="relative z-10">

                <span class="inline-flex items-center px-4 py-2 rounded-full bg-white/20 text-sm font-semibold mb-6">
                    🚀 Bienvenido a VinculaBolivia
                </span>

                <h1 class="text-5xl font-bold leading-tight mb-6">
                    Encuentra oportunidades reales
                </h1>

                <p class="text-lg text-indigo-100 leading-relaxed">
                    Conectamos trabajadores y empresas mediante tecnología inteligente.
                </p>

                <div class="mt-10 grid grid-cols-2 gap-6">

                    <div class="bg-white/10 rounded-2xl p-5">
                        <h3 class="text-3xl font-bold">2500+</h3>
                        <p class="text-indigo-100 mt-1">
                            Empleos publicados
                        </p>
                    </div>

                    <div class="bg-white/10 rounded-2xl p-5">
                        <h3 class="text-3xl font-bold">95%</h3>
                        <p class="text-indigo-100 mt-1">
                            Compatibilidad IA
                        </p>
                    </div>

                </div>

            </div>

        </div>

        <!-- LOGIN -->
        <div class="bg-white p-10 lg:p-14 flex flex-col justify-center">

            <div class="mb-8 text-center">

                <div class="w-20 h-20 mx-auto rounded-3xl bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center text-white text-3xl shadow-xl">
                    🔐
                </div>

                <h2 class="text-4xl font-bold text-gray-900 mt-6">
                    Iniciar Sesión
                </h2>

                <p class="text-gray-500 mt-2">
                    Accede a tu cuenta
                </p>

            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-6">

                @csrf

                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Correo electrónico
                    </label>

                    <input type="email"
                        name="email"
                        class="input-premium"
                        placeholder="ejemplo@correo.com"
                        required>

                </div>

                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Contraseña
                    </label>

                    <input type="password"
                        name="password"
                        class="input-premium"
                        placeholder="••••••••"
                        required>

                </div>

                <button type="submit"
                    class="w-full btn-primary text-lg py-4">

                    Ingresar

                </button>

            </form>

            <div class="mt-8 text-center">

                <p class="text-gray-600">

                    ¿No tienes cuenta?

                    <a href="{{ route('register') }}"
                        class="text-indigo-600 font-semibold">

                        Regístrate

                    </a>

                </p>

            </div>

        </div>

    </div>

</div>

@endsection