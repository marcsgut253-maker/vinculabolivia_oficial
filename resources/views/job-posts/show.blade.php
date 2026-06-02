@extends('layouts.app')

@section('title', $job->title)

@section('content')

<div class="space-y-8">

    {{-- HERO --}}
    <div class="relative overflow-hidden rounded-[40px] bg-gradient-to-br from-indigo-700 via-purple-700 to-fuchsia-600 p-10 text-white shadow-2xl">

        <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 blur-3xl rounded-full"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-10">

            <div class="max-w-3xl">

                <div class="inline-flex items-center gap-2 px-5 py-2 rounded-full bg-white/15 backdrop-blur-xl border border-white/20 text-sm font-semibold mb-6">
                    🚀 Oferta laboral inteligente
                </div>

                <div class="flex items-start gap-5">

                    <div class="w-24 h-24 rounded-3xl bg-white/15 backdrop-blur-xl border border-white/20 flex items-center justify-center text-4xl shadow-xl">
                        💼
                    </div>

                    <div>

                        <div class="flex items-center gap-3 flex-wrap">

                            <h1 class="text-5xl font-black leading-tight">
                                {{ $job->title }}
                            </h1>

                            @if($job->category === 'formal')

                                <span class="px-4 py-2 rounded-full bg-blue-200/20 border border-blue-200/20 text-sm font-bold">
                                    Formal
                                </span>

                            @else

                                <span class="px-4 py-2 rounded-full bg-yellow-300/20 border border-yellow-200/20 text-sm font-bold">
                                    Informal
                                </span>

                            @endif

                        </div>

                        <p class="text-xl text-white/80 mt-3">
                            {{ $job->company }}
                        </p>

                        <div class="flex flex-wrap gap-4 mt-6 text-sm">

                            <div class="px-4 py-2 rounded-2xl bg-white/10 backdrop-blur-xl">
                                📍 {{ $job->location }}
                            </div>

                            @if($job->salary)

                                <div class="px-4 py-2 rounded-2xl bg-white/10 backdrop-blur-xl">
                                    💰 {{ $job->salary }}
                                </div>

                            @endif

                            @if($job->type)

                                <div class="px-4 py-2 rounded-2xl bg-white/10 backdrop-blur-xl">
                                    🕒 {{ $job->type }}
                                </div>

                            @endif

                            @if($job->modality)

                                <div class="px-4 py-2 rounded-2xl bg-white/10 backdrop-blur-xl">
                                    🏢 {{ $job->modality }}
                                </div>

                            @endif

                        </div>

                    </div>

                </div>

            </div>


            {{-- BOTONES --}}
            <div class="flex flex-col gap-4">

                {{-- POSTULAR --}}
                @if(auth()->user()->role === 'trabajador')

                    <form action="{{ route('applications.store', $job) }}" method="POST">

                        @csrf

                        <button
                            type="submit"
                            class="px-8 py-4 rounded-2xl bg-white text-indigo-700 font-bold shadow-xl hover:scale-105 transition">

                            🚀 Postular ahora

                        </button>

                    </form>

                @endif


                {{-- VER POSTULANTES --}}
                @if(auth()->user()->role === 'empresa')

                    <a href="{{ route('applications.index', $job->id) }}"
                       class="px-8 py-4 rounded-2xl bg-black/20 backdrop-blur-xl border border-white/20 font-bold text-center hover:bg-black/30 transition">

                        👥 Ver postulantes

                    </a>

                @endif

            </div>

        </div>

    </div>


    {{-- ALERTAS --}}
    @if(session('success'))

        <div class="p-5 rounded-3xl bg-green-100 border border-green-200 text-green-700 font-semibold">
            {{ session('success') }}
        </div>

    @endif

    @if(session('error'))

        <div class="p-5 rounded-3xl bg-red-100 border border-red-200 text-red-700 font-semibold">
            {{ session('error') }}
        </div>

    @endif


    {{-- CONTENIDO --}}
    <div class="grid lg:grid-cols-3 gap-8">

        {{-- DESCRIPCIÓN --}}
        <div class="lg:col-span-2 bg-white rounded-[35px] p-10 shadow-xl border border-gray-100">

            <h2 class="text-3xl font-black mb-6">
                Descripción del empleo
            </h2>

            <div class="text-gray-600 text-lg leading-relaxed whitespace-pre-line">
                {{ $job->description }}
            </div>

        </div>


        {{-- SIDEBAR --}}
        <div class="space-y-6">

            {{-- HABILIDADES --}}
            <div class="bg-white rounded-[35px] p-8 shadow-xl border border-gray-100">

                <h3 class="text-2xl font-black mb-5">
                    Habilidades
                </h3>

                <div class="flex flex-wrap gap-3">

                    @if($job->skills)

                        @foreach(explode(',', $job->skills) as $skill)

                            <div class="px-4 py-2 rounded-2xl bg-indigo-100 text-indigo-700 font-semibold">
                                {{ trim($skill) }}
                            </div>

                        @endforeach

                    @endif

                </div>

            </div>


            {{-- INFO EXTRA --}}
            <div class="bg-white rounded-[35px] p-8 shadow-xl border border-gray-100 space-y-5">

                <h3 class="text-2xl font-black">
                    Información
                </h3>

                <div class="flex items-center justify-between">
                    <span class="text-gray-500">Ubicación</span>
                    <span class="font-bold">{{ $job->location }}</span>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-gray-500">Empresa</span>
                    <span class="font-bold">{{ $job->company }}</span>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-gray-500">Categoría</span>
                    <span class="font-bold capitalize">{{ $job->category }}</span>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-gray-500">Modalidad</span>
                    <span class="font-bold">{{ $job->modality }}</span>
                </div>

            </div>

        </div>

    </div>


    {{-- VOLVER --}}
    <div>

        <a href="{{ route('job-posts.index') }}"
           class="inline-flex items-center gap-3 px-6 py-4 rounded-2xl bg-white shadow-lg border border-gray-100 hover:scale-105 transition font-bold">

            ← Volver a empleos

        </a>

    </div>

</div>

@endsection