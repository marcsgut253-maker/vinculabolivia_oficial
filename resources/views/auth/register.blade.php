
@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-gradient-to-br from-indigo-700 via-purple-600 to-indigo-800 flex items-center justify-center p-6">

    <div class="w-full max-w-6xl bg-white/10 backdrop-blur-xl rounded-[40px] overflow-hidden shadow-2xl border border-white/20 grid lg:grid-cols-2">

        {{-- IZQUIERDA --}}
        <div class="hidden lg:flex flex-col justify-between p-14 text-white">

            <div>

                <span class="bg-white/20 px-5 py-2 rounded-full text-sm font-semibold">
                    🚀 Plataforma laboral inteligente
                </span>

                <h1 class="text-6xl font-bold leading-tight mt-8">
                    Encuentra <br>
                    oportunidades <br>
                    reales
                </h1>

                <p class="mt-8 text-xl text-white/80 leading-relaxed">
                    Conecta trabajadores y empresas de toda Bolivia
                    en una sola plataforma moderna.
                </p>

            </div>

            <div class="grid grid-cols-2 gap-6">

                <div class="bg-white/10 rounded-3xl p-6">

                    <h2 class="text-5xl font-bold">
                        2500+
                    </h2>

                    <p class="text-white/70 mt-2">
                        Empleos publicados
                    </p>

                </div>

                <div class="bg-white/10 rounded-3xl p-6">

                    <h2 class="text-5xl font-bold">
                        95%
                    </h2>

                    <p class="text-white/70 mt-2">
                        Compatibilidad IA
                    </p>

                </div>

            </div>

        </div>

        {{-- DERECHA --}}
        <div class="bg-white rounded-l-[40px] p-10 lg:p-16 flex items-center">

            <div class="w-full">

                {{-- ICONO --}}
                <div class="flex justify-center mb-6">

                    <div class="w-24 h-24 rounded-3xl bg-gradient-to-br from-indigo-600 to-purple-600 flex items-center justify-center shadow-xl">

                        <span class="text-4xl text-white">
                            👤
                        </span>

                    </div>

                </div>

                {{-- TITULO --}}
                <h2 class="text-5xl font-bold text-center text-gray-900">
                    Crear Cuenta
                </h2>

                <p class="text-center text-gray-500 mt-3 text-lg">
                    Únete a VinculaBolivia
                </p>

                {{-- ERRORES --}}
                @if ($errors->any())

                    <div class="bg-red-100 border border-red-300 text-red-700 p-4 rounded-2xl mt-6">

                        <ul class="list-disc pl-5 space-y-1">

                            @foreach ($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                @endif

                {{-- FORM --}}
                <form method="POST"
                      action="{{ route('register') }}"
                      enctype="multipart/form-data"
                      class="mt-10 space-y-5">

                    @csrf

                    {{-- ROLE --}}
                    <div class="grid grid-cols-2 bg-gray-100 rounded-2xl p-1">

                        <label class="cursor-pointer">

                            <input
                                type="radio"
                                name="role"
                                value="trabajador"
                                class="hidden peer"
                                checked>

                            <div class="text-center py-3 rounded-xl peer-checked:bg-indigo-600 peer-checked:text-white font-semibold transition">

                                Trabajador

                            </div>

                        </label>

                        <label class="cursor-pointer">

                            <input
                                type="radio"
                                name="role"
                                value="empresa"
                                class="hidden peer">

                            <div class="text-center py-3 rounded-xl peer-checked:bg-indigo-600 peer-checked:text-white font-semibold transition">

                                Empresa

                            </div>

                        </label>

                    </div>

                    {{-- TRABAJADOR --}}
                    <div id="trabajadorFields">

                        <div class="mb-5">

                            <label class="text-sm font-semibold text-gray-700">
                                Nombre completo
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="w-full mt-2 border border-gray-300 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-indigo-500 outline-none"
                                placeholder="Ingresa tu nombre">

                        </div>

                        <div class="mb-5">

                            <label class="text-sm font-semibold text-gray-700">
                                Carnet de identidad
                            </label>

                            <input
                                type="text"
                                id="ci"
                                name="ci"
                                class="w-full mt-2 border border-gray-300 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-indigo-500 outline-none"
                                placeholder="12345678">

                        </div>

                        <div class="mb-5">

                            <label class="text-sm font-semibold text-gray-700">
                                Teléfono
                            </label>

                            <input
                                type="text"
                                id="telefono"
                                name="telefono"
                                class="w-full mt-2 border border-gray-300 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-indigo-500 outline-none"
                                placeholder="70000000">

                        </div>

                        {{-- CV --}}
                        <div>

                            <label class="text-sm font-semibold text-gray-700">
                                Curriculum Vitae (PDF)
                            </label>

                            <input
                                type="file"
                                id="cv"
                                name="cv"
                                accept=".pdf"
                                class="w-full mt-2 border border-dashed border-gray-300 rounded-2xl px-5 py-4 bg-gray-50">

                        </div>

                    </div>

                    {{-- EMPRESA --}}
                    <div id="empresaFields" class="hidden">

                        <div class="mb-5">

                            <label class="text-sm font-semibold text-gray-700">
                                Nombre de empresa
                            </label>

                            <input
                                type="text"
                                id="company_name"
                                name="company_name"
                                class="w-full mt-2 border border-gray-300 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-indigo-500 outline-none"
                                placeholder="Empresa SRL">

                        </div>

                        <div class="mb-5">

                            <label class="text-sm font-semibold text-gray-700">
                                NIT
                            </label>

                            <input
                                type="text"
                                id="nit"
                                name="nit"
                                class="w-full mt-2 border border-gray-300 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-indigo-500 outline-none"
                                placeholder="123456789">

                        </div>

                        <div>

                            <label class="text-sm font-semibold text-gray-700">
                                Sector
                            </label>

                            <input
                                type="text"
                                id="sector"
                                name="sector"
                                class="w-full mt-2 border border-gray-300 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-indigo-500 outline-none"
                                placeholder="Tecnología">

                        </div>

                    </div>

                    {{-- EMAIL --}}
                    <div>

                        <label class="text-sm font-semibold text-gray-700">
                            Correo electrónico
                        </label>

                        <input
                            type="email"
                            name="email"
                            required
                            class="w-full mt-2 border border-gray-300 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-indigo-500 outline-none"
                            placeholder="ejemplo@correo.com">

                    </div>

                    {{-- PASSWORD --}}
                    <div>

                        <label class="text-sm font-semibold text-gray-700">
                            Contraseña
                        </label>

                        <div class="relative">

                            <input
                                type="password"
                                id="password"
                                name="password"
                                required
                                class="w-full mt-2 border border-gray-300 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-indigo-500 outline-none"
                                placeholder="••••••••">

                            <button
                                type="button"
                                onclick="togglePassword()"
                                class="absolute right-4 top-[58%] -translate-y-1/2">

                                👁️

                            </button>

                        </div>

                    </div>

                    {{-- CONFIRMAR --}}
                    <div>

                        <label class="text-sm font-semibold text-gray-700">
                            Confirmar contraseña
                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            required
                            class="w-full mt-2 border border-gray-300 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-indigo-500 outline-none"
                            placeholder="••••••••">

                    </div>

                    {{-- BOTON --}}
                    <button
                        type="submit"
                        class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-4 rounded-2xl font-bold text-lg hover:scale-[1.02] transition duration-300 shadow-lg">

                        Crear Cuenta

                    </button>

                </form>

                {{-- LOGIN --}}
                <p class="text-center text-gray-500 mt-8">

                    ¿Ya tienes cuenta?

                    <a
                        href="{{ route('login') }}"
                        class="text-indigo-600 font-semibold">

                        Inicia sesión

                    </a>

                </p>

            </div>

        </div>

    </div>

</div>

<script>

    const trabajadorRadio = document.querySelector('input[value="trabajador"]');
    const empresaRadio = document.querySelector('input[value="empresa"]');

    const trabajadorFields = document.getElementById('trabajadorFields');
    const empresaFields = document.getElementById('empresaFields');

    function activarTrabajador() {

        trabajadorFields.classList.remove('hidden');
        empresaFields.classList.add('hidden');

    }

    function activarEmpresa() {

        empresaFields.classList.remove('hidden');
        trabajadorFields.classList.add('hidden');

    }

    trabajadorRadio.addEventListener('change', activarTrabajador);
    empresaRadio.addEventListener('change', activarEmpresa);

    function togglePassword() {

        const password = document.getElementById('password');

        password.type =
            password.type === 'password'
                ? 'text'
                : 'password';

    }

</script>

@endsection

