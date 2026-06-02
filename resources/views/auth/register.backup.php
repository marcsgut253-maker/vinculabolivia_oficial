@extends('layouts.app')

@section('content')

<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-600 via-purple-600 to-indigo-800 px-6 py-12">

    <div class="w-full max-w-6xl grid lg:grid-cols-2 bg-white/10 backdrop-blur-xl rounded-3xl overflow-hidden shadow-2xl border border-white/20">

        <!-- PANEL IZQUIERDO -->
        <div class="hidden lg:flex flex-col justify-center p-12 text-white">

            <span class="inline-flex items-center px-4 py-2 rounded-full bg-white/20 text-sm font-semibold mb-6 w-fit">
                🚀 Únete a VinculaBolivia
            </span>

            <h1 class="text-5xl font-bold leading-tight mb-6">
                Crea tu cuenta profesional
            </h1>

            <p class="text-lg text-indigo-100 leading-relaxed">
                Encuentra empleos, publica vacantes y conecta con oportunidades reales.
            </p>

            <div class="mt-10 space-y-5">

                <div class="bg-white/10 rounded-2xl p-5">
                    ✅ Matching inteligente con IA
                </div>

                <div class="bg-white/10 rounded-2xl p-5">
                    🔒 Empresas verificadas
                </div>

                <div class="bg-white/10 rounded-2xl p-5">
                    ⭐ Sistema de reputación digital
                </div>

            </div>

        </div>

        <!-- FORM REGISTER -->
        <div class="bg-white p-10 lg:p-14">

            <div class="text-center mb-8">

                <div class="w-20 h-20 mx-auto rounded-3xl bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center text-white text-3xl shadow-xl">
                    👤
                </div>

                <h2 class="text-4xl font-bold text-gray-900 mt-6">
                    Crear Cuenta
                </h2>

                <p class="text-gray-500 mt-2">
                    Regístrate en VinculaBolivia
                </p>

            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-5">

                @csrf

                <!-- NAME -->
                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Nombre completo
                    </label>

                    <input type="text"
                        name="name"
                        class="input-premium"
                        placeholder="Juan Pérez"
                        required>

                </div>

                <!-- EMAIL -->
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

                <!-- ROLE -->
                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Tipo de cuenta
                    </label>

                    <select name="role"
                        class="input-premium"
                        required>

                        <option value="">
                            Selecciona una opción
                        </option>

                        <option value="trabajador">
                            Trabajador
                        </option>

                        <option value="empresa">
                            Empresa
                        </option>

                    </select>

                </div>

                <!-- PASSWORD -->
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

                <!-- CONFIRM -->
                <div>

                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Confirmar contraseña
                    </label>

                    <input type="password"
                        name="password_confirmation"
                        class="input-premium"
                        placeholder="••••••••"
                        required>

                </div>

                <!-- BUTTON -->
                <button type="submit"
                    class="w-full btn-primary text-lg py-4">

                    Crear cuenta

                </button>

            </form>

            <div class="mt-8 text-center">

                <p class="text-gray-600">

                    ¿Ya tienes cuenta?

                    <a href="{{ route('login') }}"
                        class="text-indigo-600 font-semibold">

                        Inicia sesión

                    </a>

                </p>

            </div>

        </div>

    </div>

</div>

@endsection