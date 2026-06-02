@extends('layouts.app')

@section('content')

<!-- NAVBAR -->

<header
    class="fixed top-0 left-0 w-full z-50 bg-white/80 backdrop-blur-xl border-b border-graycustom-200">

    <div class="section-container">

        <div class="h-20 flex items-center justify-between">

            <!-- LOGO -->

            <a href="/"
                class="flex items-center gap-3">

                <div class="w-11 h-11 rounded-2xl bg-hero-gradient flex items-center justify-center shadow-glow">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-6 h-6 text-white"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M9 17v-2a4 4 0 014-4h6" />

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M13 7V5a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2h6a2 2 0 002-2v-2" />

                    </svg>

                </div>

                <div>

                    <h2 class="text-xl font-bold text-primary-500 leading-none">
                        VinculaBolivia
                    </h2>

                    <p class="text-xs text-graycustom-500">
                        Plataforma laboral
                    </p>

                </div>

            </a>

            <!-- MENU -->

            <nav class="hidden lg:flex items-center gap-8">

                <a href="#inicio"
                    class="text-graycustom-600 hover:text-primary-500 font-medium transition-all duration-300">
                    Inicio
                </a>

                <a href="#features"
                    class="text-graycustom-600 hover:text-primary-500 font-medium transition-all duration-300">
                    Cómo Funciona
                </a>

                <a href="#testimonios"
                    class="text-graycustom-600 hover:text-primary-500 font-medium transition-all duration-300">
                    Testimonios
                </a>

                <a href="#faq"
                    class="text-graycustom-600 hover:text-primary-500 font-medium transition-all duration-300">
                    FAQ
                </a>

            </nav>

            <!-- ACTIONS -->

            <div class="flex items-center gap-4">

                <a href="{{ route('login') }}"
                    class="hidden md:flex btn-secondary">
                    Iniciar Sesión
                </a>

                <a href="{{ route('register') }}"
                    class="btn-primary">
                    Registrarse
                </a>

            </div>

        </div>

    </div>

</header>

<!-- HERO -->
<section id="inicio"
    class="relative overflow-hidden bg-hero-gradient text-white pt-36">
    <div class="section-container py-24 grid lg:grid-cols-2 gap-16 items-center relative z-10">

        <!-- TEXTO -->
        <div>
            <span class="bg-white/20 px-4 py-1 rounded-full text-sm">
                🚀 Plataforma líder en Bolivia
            </span>

            <h1 class="text-5xl lg:text-7xl font-bold mt-6 leading-tight">
                Conectamos Talento <br> con Oportunidades
            </h1>

            <p class="mt-6 text-xl text-indigo-100 max-w-xl leading-relaxed">
                Encuentra empleo o talento de forma rápida, segura y eficiente.
            </p>

            <div class="mt-10 flex flex-wrap gap-4">
                <a href="{{ route('login') }}"
                   class="bg-white text-indigo-700 px-6 py-3 rounded-lg font-semibold">
                    Iniciar sesión
                </a>

                <a href="{{ route('register') }}"
                   class="border border-white px-6 py-3 rounded-lg font-semibold hover:bg-white hover:text-indigo-700 transition">
                    Registrarse
                </a>
            </div>
        </div>

        <!-- HERO VISUAL -->

<div class="relative flex items-center justify-center">

    <!-- CARD PRINCIPAL -->

    <div class="card-premium bg-white/10 backdrop-blur-xl border border-white/20 p-8 w-full max-w-xl animate-float">

        <div class="flex items-center justify-between mb-6">

            <div>

                <p class="text-sm text-white/70">
                    Perfil recomendado
                </p>

                <h3 class="text-2xl font-bold text-white mt-1">
                    María Quispe
                </h3>

            </div>

            <div class="w-14 h-14 rounded-2xl bg-success flex items-center justify-center text-white text-2xl shadow-lg">

                ✓

            </div>

        </div>

        <div class="space-y-4">

            <div>

                <div class="flex justify-between text-sm mb-1">

                    <span>Compatibilidad</span>
                    <span>95%</span>

                </div>

                <div class="w-full h-3 bg-white/20 rounded-full overflow-hidden">

                    <div class="h-full w-[95%] bg-success rounded-full"></div>

                </div>

            </div>

            <div>

                <div class="flex justify-between text-sm mb-1">

                    <span>Experiencia</span>
                    <span>4 años</span>

                </div>

                <div class="w-full h-3 bg-white/20 rounded-full overflow-hidden">

                    <div class="h-full w-[85%] bg-primary-300 rounded-full"></div>

                </div>

            </div>

            <div>

                <div class="flex justify-between text-sm mb-1">

                    <span>Reputación</span>
                    <span>Excelente</span>

                </div>

                <div class="w-full h-3 bg-white/20 rounded-full overflow-hidden">

                    <div class="h-full w-[92%] bg-yellow-400 rounded-full"></div>

                </div>

            </div>

        </div>

    </div>

    <!-- FLOATING CARD -->

    <div class="hidden lg:block absolute -bottom-10 -left-10 bg-white rounded-3xl shadow-2xl p-5 w-64 animate-pulseSoft">

        <div class="flex items-center gap-4">

            <div class="w-14 h-14 rounded-2xl bg-primary-100 flex items-center justify-center text-primary-600 text-2xl">

                💼

            </div>

            <div>

                <h4 class="font-bold text-graycustom-800">
                    Empleo encontrado
                </h4>

                <p class="text-sm text-graycustom-500">
                    Empresa Importadora C&C
                </p>

            </div>

        </div>

    </div>

    <!-- FLOATING BADGE -->

    <div class="hidden lg:flex absolute -top-8 right-0 bg-white/20 backdrop-blur-xl border border-white/20 rounded-full px-5 py-3 items-center gap-3 shadow-xl">

        <span class="text-2xl">⭐</span>

        <div>

            <p class="text-sm text-white/70">
                Matching Inteligente
            </p>

            <p class="font-bold text-white">
                IA + Compatibilidad
            </p>

        </div>

    </div>

</div>

    </div>
</section>

<!-- STATS -->

<section class="relative -mt-16 z-20">

    <div class="section-container">

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">

            <!-- ITEM -->

            <div class="card-premium p-8 text-center hover:scale-105">

                <div class="w-16 h-16 rounded-3xl bg-primary-50 flex items-center justify-center mx-auto mb-5 text-3xl">

                    👷

                </div>

                <h3 class="text-4xl font-bold text-graycustom-900">
                    1000+
                </h3>

                <p class="text-graycustom-500 mt-2">
                    Trabajadores
                </p>

            </div>

            <!-- ITEM -->

            <div class="card-premium p-8 text-center hover:scale-105">

                <div class="w-16 h-16 rounded-3xl bg-successBg flex items-center justify-center mx-auto mb-5 text-3xl">

                    🏢

                </div>

                <h3 class="text-4xl font-bold text-graycustom-900">
                    500+
                </h3>

                <p class="text-graycustom-500 mt-2">
                    Empresas
                </p>

            </div>

            <!-- ITEM -->

            <div class="card-premium p-8 text-center hover:scale-105">

                <div class="w-16 h-16 rounded-3xl bg-warningBg flex items-center justify-center mx-auto mb-5 text-3xl">

                    💼

                </div>

                <h3 class="text-4xl font-bold text-graycustom-900">
                    2500+
                </h3>

                <p class="text-graycustom-500 mt-2">
                    Empleos
                </p>

            </div>

            <!-- ITEM -->

            <div class="card-premium p-8 text-center hover:scale-105">

                <div class="w-16 h-16 rounded-3xl bg-primary-50 flex items-center justify-center mx-auto mb-5 text-3xl">

                    ⭐

                </div>

                <h3 class="text-4xl font-bold text-graycustom-900">
                    95%
                </h3>

                <p class="text-graycustom-500 mt-2">
                    Éxito
                </p>

            </div>

        </div>

    </div>

</section>

<!-- FEATURES -->

<section id="features"
    class="py-28 bg-graycustom-50">

    <div class="section-container">

        <!-- HEADER -->

        <div class="text-center max-w-3xl mx-auto">

            <span class="badge-primary">
                Plataforma Inteligente
            </span>

            <h2 class="mt-6">
                Tecnología que conecta personas con oportunidades reales
            </h2>

            <p class="mt-5 text-lg text-graycustom-500 leading-relaxed">

                VinculaBolivia utiliza herramientas modernas para facilitar
                el proceso de contratación de trabajadores y empresas.

            </p>

        </div>

        <!-- GRID -->

        <div class="grid lg:grid-cols-3 gap-8 mt-16">

            <!-- CARD -->

            <div class="card-premium p-8 hover:-translate-y-3">

                <div class="w-16 h-16 rounded-3xl bg-primary-50 flex items-center justify-center text-3xl mb-6">

                    ⚡

                </div>

                <h3 class="text-graycustom-900">
                    Matching Inteligente
                </h3>

                <p class="mt-4 text-graycustom-500 leading-relaxed">

                    El sistema analiza perfiles y empleos para generar
                    recomendaciones más precisas y rápidas.

                </p>

            </div>

            <!-- CARD -->

            <div class="card-premium p-8 hover:-translate-y-3">

                <div class="w-16 h-16 rounded-3xl bg-successBg flex items-center justify-center text-3xl mb-6">

                    🛡️

                </div>

                <h3 class="text-graycustom-900">
                    Declaración Jurada Digital
                </h3>

                <p class="mt-4 text-graycustom-500 leading-relaxed">

                    Empresas y trabajadores cuentan con validaciones
                    digitales que aumentan la confianza y transparencia.

                </p>

            </div>

            <!-- CARD -->

            <div class="card-premium p-8 hover:-translate-y-3">

                <div class="w-16 h-16 rounded-3xl bg-warningBg flex items-center justify-center text-3xl mb-6">

                    ⭐

                </div>

                <h3 class="text-graycustom-900">
                    Sistema de Reputación
                </h3>

                <p class="mt-4 text-graycustom-500 leading-relaxed">

                    Calificaciones y valoraciones ayudan a identificar
                    perfiles confiables y empresas responsables.

                </p>

            </div>

        </div>

    </div>

</section>

@endsection