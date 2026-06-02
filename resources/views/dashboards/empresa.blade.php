@extends('layouts.app')

@section('title', 'Panel Empresa')

@section('content')

<div class="max-w-7xl mx-auto">

    <div class="rounded-[40px] bg-gradient-to-br from-slate-900 via-indigo-900 to-purple-900 p-14 text-white shadow-2xl">

        <h1 class="text-6xl font-black leading-tight">

            Panel empresarial

        </h1>

        <p class="text-white/70 text-xl mt-6 max-w-2xl">

            Gestiona empleos, revisa postulaciones y encuentra el mejor talento para tu empresa.

        </p>

        <div class="flex gap-5 mt-10">

            <a href="{{ route('job-posts.index') }}"
               class="bg-white text-indigo-700 px-8 py-4 rounded-2xl font-black hover:scale-105 transition-all duration-300">

                💼 Ver empleos

            </a>

            <a href="{{ route('job-posts.create') }}"
               class="bg-indigo-500 px-8 py-4 rounded-2xl font-black hover:scale-105 transition-all duration-300">

                🚀 Publicar empleo

            </a>

        </div>

    </div>

</div>

@endsection