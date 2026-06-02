@extends('layouts.app')

@section('title', 'Empleos')

@section('content')

<div class="max-w-7xl mx-auto">

    {{-- HERO --}}
    <div class="relative overflow-hidden rounded-[40px] bg-gradient-to-br from-indigo-700 via-purple-700 to-fuchsia-700 p-10 lg:p-14 text-white shadow-[0_20px_80px_rgba(99,102,241,0.35)]">

        <div class="absolute -top-20 -right-20 w-72 h-72 bg-white/10 rounded-full blur-3xl"></div>

        <div class="relative flex flex-col lg:flex-row justify-between gap-10 items-center">

            <div>

                <div class="inline-flex items-center gap-3 bg-white/10 backdrop-blur-xl border border-white/10 px-5 py-3 rounded-2xl mb-6">

                    🚀 Plataforma inteligente

                </div>

                <h1 class="text-5xl lg:text-6xl font-black leading-tight">

                    Encuentra tu
                    <br>
                    próximo empleo

                </h1>

                <p class="text-xl text-white/80 mt-6 max-w-2xl">

                    Empleos formales e informales conectados mediante inteligencia artificial.

                </p>

            </div>


            {{-- BOTON --}}
            @if(auth()->user()->role === 'empresa')

                <a href="{{ route('job-posts.create') }}"
                   class="bg-white text-indigo-700 px-8 py-5 rounded-2xl font-black shadow-2xl hover:scale-105 transition-all duration-300">

                    ➕ Publicar empleo

                </a>

            @endif

        </div>

    </div>


    {{-- FILTERS --}}
    <div class="flex flex-wrap gap-4 mt-10">

        <button class="px-6 py-3 rounded-2xl bg-indigo-600 text-white font-bold shadow-lg">
            Todos
        </button>

        <button class="px-6 py-3 rounded-2xl bg-white border border-gray-200 font-bold">
            Trabajos formales
        </button>

        <button class="px-6 py-3 rounded-2xl bg-white border border-gray-200 font-bold">
            Trabajos informales
        </button>

    </div>


    {{-- JOBS --}}
    <div class="grid xl:grid-cols-2 gap-8 mt-12">

        @forelse($jobs as $job)

            <div class="bg-white rounded-[35px] border border-gray-100 shadow-xl overflow-hidden hover:scale-[1.02] transition-all duration-300">

                {{-- TOP --}}
                <div class="p-8">

                    <div class="flex items-start justify-between gap-5">

                        <div class="flex gap-5">

                            {{-- LOGO --}}
                            <div class="w-20 h-20 rounded-3xl bg-gradient-to-br from-indigo-600 to-purple-600 flex items-center justify-center text-white text-3xl shadow-xl">

                                💼

                            </div>

                            <div>

                                {{-- TITLE --}}
                                <h2 class="text-3xl font-black text-gray-900">

                                    {{ $job->title }}

                                </h2>

                                {{-- COMPANY --}}
                                <p class="text-lg text-gray-500 mt-2">

                                    {{ $job->company }}

                                </p>

                                {{-- LOCATION --}}
                                <div class="flex items-center gap-3 mt-4 text-gray-500">

                                    📍 {{ $job->location }}

                                </div>

                            </div>

                        </div>


                        {{-- CATEGORY --}}
                        @if($job->category === 'formal')

                            <div class="px-5 py-2 rounded-2xl bg-indigo-100 text-indigo-700 font-black">

                                Formal

                            </div>

                        @else

                            <div class="px-5 py-2 rounded-2xl bg-orange-100 text-orange-700 font-black">

                                Informal

                            </div>

                        @endif

                    </div>


                    {{-- DESCRIPTION --}}
                    <p class="text-gray-600 text-lg leading-relaxed mt-8">

                        {{ Str::limit($job->description, 140) }}

                    </p>


                    {{-- TAGS --}}
                    <div class="flex flex-wrap gap-3 mt-8">

                        <div class="px-4 py-2 rounded-xl bg-gray-100 font-semibold text-gray-700">

                            💰 {{ $job->salary }}

                        </div>

                        <div class="px-4 py-2 rounded-xl bg-gray-100 font-semibold text-gray-700">

                            🧑‍💻 {{ $job->modality }}

                        </div>

                        <div class="px-4 py-2 rounded-xl bg-gray-100 font-semibold text-gray-700">

                            ⏰ {{ $job->type }}

                        </div>

                    </div>


                    {{-- SKILLS --}}
                    <div class="flex flex-wrap gap-3 mt-8">

                        @foreach(explode(',', $job->skills) as $skill)

                            <div class="px-4 py-2 rounded-xl bg-indigo-50 text-indigo-700 font-bold">

                                {{ trim($skill) }}

                            </div>

                        @endforeach

                    </div>


                    {{-- BOTTOM --}}
                    <div class="flex items-center justify-between mt-10 flex-wrap gap-5">

                        {{-- MATCH --}}
                        <div class="flex items-center gap-3 bg-green-50 px-5 py-3 rounded-2xl">

                            <div class="w-3 h-3 rounded-full bg-green-500 animate-pulse"></div>

                            <span class="font-black text-green-700">

                                95% Match IA

                            </span>

                        </div>


                        {{-- ACTIONS --}}
                        <div class="flex gap-4">

                            <a href="{{ route('job-posts.show', $job) }}"
                               class="px-6 py-3 rounded-2xl bg-gray-100 hover:bg-gray-200 font-bold transition-all duration-300">

                                Ver detalle

                            </a>


                            @if(auth()->user()->role === 'trabajador')

                                <form method="POST"
                                      action="{{ route('applications.store', $job) }}">

                                    @csrf

                                    <button
                                        class="px-6 py-3 rounded-2xl bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-black shadow-xl hover:scale-105 transition-all duration-300">

                                        🚀 Postular

                                    </button>

                                </form>

                            @endif

                        </div>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-span-2">

                <div class="bg-white rounded-[40px] p-16 text-center shadow-xl border border-gray-100">

                    <div class="text-7xl mb-6">

                        😴

                    </div>

                    <h2 class="text-4xl font-black text-gray-900">

                        No hay empleos aún

                    </h2>

                    <p class="text-gray-500 text-xl mt-4">

                        Publica el primer empleo en la plataforma.

                    </p>

                </div>

            </div>

        @endforelse

    </div>

</div>

@endsection