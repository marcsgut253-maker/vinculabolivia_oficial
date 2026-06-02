@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="max-w-7xl mx-auto">

    {{-- HERO --}}
    <div class="relative overflow-hidden rounded-[40px] bg-gradient-to-br from-indigo-700 via-purple-700 to-fuchsia-700 p-10 lg:p-14 text-white shadow-[0_20px_80px_rgba(99,102,241,0.35)]">

        {{-- glow --}}
        <div class="absolute -top-24 -right-24 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>

        <div class="absolute -bottom-24 -left-24 w-80 h-80 bg-indigo-300/10 rounded-full blur-3xl"></div>

        <div class="relative flex flex-col xl:flex-row items-start xl:items-center justify-between gap-10">

            {{-- LEFT --}}
            <div>

                <div class="inline-flex items-center gap-3 bg-white/10 backdrop-blur-xl border border-white/10 px-5 py-3 rounded-2xl mb-6">

                    <div class="w-3 h-3 rounded-full bg-green-400 animate-pulse"></div>

                    Plataforma activa

                </div>

                <h1 class="text-5xl lg:text-7xl font-black leading-tight">

                    Bienvenido
                    <br>
                    {{ auth()->user()->name }}

                </h1>

                <p class="text-xl text-white/80 mt-6 max-w-2xl leading-relaxed">

                    Descubre nuevas oportunidades laborales impulsadas por inteligencia artificial y matching profesional.

                </p>

                <div class="flex flex-wrap gap-4 mt-10">

                    @if(auth()->user()->role === 'empresa')

                        <a href="{{ route('job-posts.index') }}"
                           class="bg-white text-indigo-700 px-8 py-4 rounded-2xl font-black shadow-2xl hover:scale-105 transition-all duration-300">

                            💼 Gestionar empleos

                        </a>

                    @endif


                    @if(auth()->user()->role === 'trabajador')

                        <a href="{{ route('job-posts.index') }}"
                           class="bg-white text-indigo-700 px-8 py-4 rounded-2xl font-black shadow-2xl hover:scale-105 transition-all duration-300">

                            🚀 Explorar empleos

                        </a>

                    @endif

                </div>

            </div>


            {{-- RIGHT --}}
            <div class="grid grid-cols-2 gap-5 w-full xl:w-auto">

                <div class="bg-white/10 backdrop-blur-2xl border border-white/10 rounded-[30px] p-8 min-w-[180px]">

                    <h2 class="text-5xl font-black">

                        120+

                    </h2>

                    <p class="text-white/70 mt-3">

                        Empleos activos

                    </p>

                </div>

                <div class="bg-white/10 backdrop-blur-2xl border border-white/10 rounded-[30px] p-8 min-w-[180px]">

                    <h2 class="text-5xl font-black">

                        89%

                    </h2>

                    <p class="text-white/70 mt-3">

                        Match IA

                    </p>

                </div>

            </div>

        </div>

    </div>

        {{-- STATS --}}
    <div class="grid md:grid-cols-2 xl:grid-cols-4 gap-8 mt-16">

        <x-stat-card
            icon="💼"
            number="128"
            title="Empleos activos"
            growth="+12% este mes"
        />

        <x-stat-card
            icon="📄"
            number="54"
            title="Postulaciones"
            growth="+8 nuevas"
        />

        <x-stat-card
            icon="⭐"
            number="89%"
            title="Match IA"
            growth="Perfil optimizado"
        />

        <x-stat-card
            icon="🚀"
            number="24"
            title="Entrevistas"
            growth="+4 esta semana"
        />

    </div>


    {{-- SECTION --}}
    <div class="mt-16">

        <div class="flex items-center justify-between flex-wrap gap-5 mb-10">

            <div>

                <h2 class="text-5xl font-black text-gray-900">

                    Empleos recomendados

                </h2>

                <p class="text-gray-500 text-lg mt-3">

                    Oportunidades seleccionadas para tu perfil

                </p>

            </div>

        </div>


        {{-- JOBS GRID --}}
        <div class="grid xl:grid-cols-2 gap-8">

            <x-job-card
                title="Frontend Developer"
                company="Tech Bolivia"
                location="La Paz, Bolivia"
                type="Remoto"
                salary="$1,500 USD"
                match="96%"
                description="Buscamos un desarrollador frontend con experiencia en Laravel, Vue y Tailwind CSS para una startup tecnológica."
                :skills="['Laravel', 'Vue', 'Tailwind', 'API REST']"
            />

            <x-job-card
                title="Flutter Developer"
                company="Andes Software"
                location="Santa Cruz"
                type="Híbrido"
                salary="$2,000 USD"
                match="92%"
                description="Únete a nuestro equipo mobile desarrollando aplicaciones modernas usando Flutter y Firebase."
                :skills="['Flutter', 'Firebase', 'Dart', 'UX/UI']"
            />

        </div>

    </div>

</div>


{{-- ACTIVITY --}}
<div class="mt-20">

    <div class="flex items-center justify-between mb-10">

        <div>

            <h2 class="text-4xl font-black text-gray-900">

                Actividad reciente

            </h2>

            <p class="text-gray-500 text-lg mt-2">

                Últimos movimientos en tu cuenta

            </p>

        </div>

    </div>


    <div class="space-y-6">

        {{-- item --}}
        <div class="bg-white rounded-[30px] p-6 shadow-lg border border-gray-100 flex items-center justify-between flex-wrap gap-5">

            <div class="flex items-center gap-5">

                <div class="w-16 h-16 rounded-2xl bg-indigo-100 flex items-center justify-center text-3xl">

                    💼

                </div>

                <div>

                    <h3 class="font-black text-xl text-gray-900">

                        Postulación enviada

                    </h3>

                    <p class="text-gray-500 mt-1">

                        Frontend Developer - Tech Bolivia

                    </p>

                </div>

            </div>

            <span class="text-gray-400 font-semibold">

                Hace 2 horas

            </span>

        </div>


        {{-- item --}}
        <div class="bg-white rounded-[30px] p-6 shadow-lg border border-gray-100 flex items-center justify-between flex-wrap gap-5">

            <div class="flex items-center gap-5">

                <div class="w-16 h-16 rounded-2xl bg-purple-100 flex items-center justify-center text-3xl">

                    ⭐

                </div>

                <div>

                    <h3 class="font-black text-xl text-gray-900">

                        Perfil optimizado

                    </h3>

                    <p class="text-gray-500 mt-1">

                        Tu perfil aumentó compatibilidad IA

                    </p>

                </div>

            </div>

            <span class="text-gray-400 font-semibold">

                Hace 1 día

            </span>

        </div>

    </div>

</div>

@endsection