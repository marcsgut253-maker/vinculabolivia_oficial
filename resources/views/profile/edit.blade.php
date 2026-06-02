@extends('layouts.app')

@section('content')

<div class="max-w-7xl mx-auto pb-24">

    <form
        method="POST"
        action="{{ route('profile.update') }}"
        enctype="multipart/form-data">

        @csrf
        @method('PATCH')

        {{-- HERO --}}
        <div class="relative h-[360px] rounded-[45px] overflow-hidden shadow-2xl group">

            {{-- banner --}}
            @if(auth()->user()->banner)

                <img
                    id="bannerPreview"
                    src="{{ asset('storage/' . auth()->user()->banner) }}"
                    class="w-full h-full object-cover">

            @else

                <div
                    id="bannerPreview"
                    class="w-full h-full bg-gradient-to-br from-indigo-900 via-purple-700 to-fuchsia-700">
                </div>

            @endif

            {{-- overlays --}}
            <div class="absolute inset-0 bg-black/30"></div>

            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/10 to-transparent"></div>

            {{-- glows --}}
            <div class="absolute -top-32 -right-32 w-[400px] h-[400px] bg-purple-500/30 rounded-full blur-3xl"></div>

            <div class="absolute -bottom-32 -left-32 w-[350px] h-[350px] bg-indigo-500/30 rounded-full blur-3xl"></div>

            {{-- upload banner --}}
            <div class="absolute top-6 right-6">

                <label class="bg-white/15 backdrop-blur-xl border border-white/20 text-white px-6 py-3 rounded-2xl cursor-pointer hover:bg-white/25 transition-all duration-300 shadow-xl">

                    📸 Cambiar banner

                    <input
                        type="file"
                        id="bannerInput"
                        name="banner"
                        class="hidden">

                </label>

            </div>

            {{-- status --}}
            <div class="absolute bottom-10 left-10">

                <div class="inline-flex items-center gap-3 bg-white/15 backdrop-blur-xl border border-white/20 px-5 py-3 rounded-2xl text-white shadow-xl">

                    <div class="w-3 h-3 bg-green-400 rounded-full animate-pulse"></div>

                    Perfil activo y visible para empresas

                </div>

            </div>

        </div>


        {{-- PROFILE CARD --}}
        <div class="relative -mt-28 px-8">

            <div class="bg-white/90 backdrop-blur-2xl rounded-[45px] shadow-[0_20px_80px_rgba(0,0,0,0.15)] border border-white overflow-hidden">

                <div class="p-10 lg:p-14">

                    <div class="flex flex-col xl:flex-row gap-12">

                        {{-- LEFT --}}
                        <div class="xl:w-[360px]">

                            {{-- avatar --}}
                            <div class="relative w-[220px] h-[220px] mx-auto xl:mx-0">

                                @if(auth()->user()->avatar)

                                    <img
                                        id="avatarPreview"
                                        src="{{ asset('storage/' . auth()->user()->avatar) }}"
                                        class="w-full h-full rounded-full object-cover border-[10px] border-white shadow-2xl">

                                @else

                                    <div
                                        id="avatarPreview"
                                        class="w-full h-full rounded-full bg-gradient-to-br from-indigo-600 via-purple-600 to-fuchsia-600 flex items-center justify-center text-white text-7xl font-bold border-[10px] border-white shadow-2xl">

                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                                    </div>

                                @endif

                                {{-- upload avatar --}}
                                <label class="absolute bottom-4 right-4 w-16 h-16 rounded-2xl bg-white shadow-2xl flex items-center justify-center cursor-pointer hover:scale-110 transition-all duration-300">

                                    📷

                                    <input
                                        type="file"
                                        id="avatarInput"
                                        name="avatar"
                                        class="hidden">

                                </label>

                            </div>

                            {{-- info --}}
                            <div class="mt-8 text-center xl:text-left">

                                <h1 class="text-4xl font-black text-gray-900 leading-tight">

                                    {{ auth()->user()->name }}

                                </h1>

                                <p class="text-xl text-indigo-600 font-bold mt-3">

                                    {{ auth()->user()->profession ?? 'Profesión no definida' }}

                                </p>

                                <div class="flex flex-wrap gap-3 mt-5 justify-center xl:justify-start">

                                    <span class="bg-indigo-100 text-indigo-700 px-4 py-2 rounded-full text-sm font-semibold">
                                        🚀 Disponible
                                    </span>

                                    <span class="bg-purple-100 text-purple-700 px-4 py-2 rounded-full text-sm font-semibold">
                                        ⭐ Talento destacado
                                    </span>

                                </div>

                                <p class="text-gray-500 mt-6 leading-relaxed text-lg">

                                    {{ auth()->user()->bio ?? 'Construye un perfil increíble para impresionar empresas y aumentar tus oportunidades laborales.' }}

                                </p>

                            </div>

                            {{-- stats --}}
                            <div class="grid grid-cols-2 gap-5 mt-10">

                                <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 rounded-[30px] p-6 text-center shadow-lg">

                                    <h2 class="text-4xl font-black text-indigo-700">
                                        12
                                    </h2>

                                    <p class="text-gray-500 mt-2">
                                        Postulaciones
                                    </p>

                                </div>

                                <div class="bg-gradient-to-br from-purple-50 to-pink-100 rounded-[30px] p-6 text-center shadow-lg">

                                    <h2 class="text-4xl font-black text-purple-700">
                                        89%
                                    </h2>

                                    <p class="text-gray-500 mt-2">
                                        Match IA
                                    </p>

                                </div>

                            </div>

                        </div>


                        {{-- RIGHT --}}
                        <div class="flex-1">

                            <div class="flex items-center justify-between flex-wrap gap-4 mb-10">

                                <div>

                                    <h2 class="text-5xl font-black text-gray-900">
                                        Perfil profesional
                                    </h2>

                                    <p class="text-gray-500 mt-3 text-lg">
                                        Optimiza tu perfil para atraer mejores oportunidades
                                    </p>

                                </div>

                                <div class="bg-green-100 text-green-700 px-5 py-3 rounded-2xl font-bold">

                                    ✔ Perfil verificado

                                </div>

                            </div>


                            {{-- inputs --}}
                            <div class="grid md:grid-cols-2 gap-7">

                                <div>
                                    <label class="text-sm font-bold text-gray-700">
                                        Nombre completo
                                    </label>

                                    <input
                                        type="text"
                                        name="name"
                                        value="{{ old('name', auth()->user()->name) }}"
                                        class="w-full mt-3 bg-gray-50 border border-gray-200 rounded-3xl px-6 py-5 focus:ring-4 focus:ring-indigo-200 outline-none text-lg">
                                </div>

                                <div>
                                    <label class="text-sm font-bold text-gray-700">
                                        Correo electrónico
                                    </label>

                                    <input
                                        type="email"
                                        name="email"
                                        value="{{ old('email', auth()->user()->email) }}"
                                        class="w-full mt-3 bg-gray-50 border border-gray-200 rounded-3xl px-6 py-5 focus:ring-4 focus:ring-indigo-200 outline-none text-lg">
                                </div>

                                <div>
                                    <label class="text-sm font-bold text-gray-700">
                                        Profesión
                                    </label>

                                    <input
                                        type="text"
                                        name="profession"
                                        value="{{ old('profession', auth()->user()->profession) }}"
                                        class="w-full mt-3 bg-gray-50 border border-gray-200 rounded-3xl px-6 py-5 focus:ring-4 focus:ring-indigo-200 outline-none text-lg">
                                </div>

                                <div>
                                    <label class="text-sm font-bold text-gray-700">
                                        Ubicación
                                    </label>

                                    <input
                                        type="text"
                                        name="location"
                                        value="{{ old('location', auth()->user()->location) }}"
                                        class="w-full mt-3 bg-gray-50 border border-gray-200 rounded-3xl px-6 py-5 focus:ring-4 focus:ring-indigo-200 outline-none text-lg">
                                </div>

                                <div>
                                    <label class="text-sm font-bold text-gray-700">
                                        LinkedIn
                                    </label>

                                    <input
                                        type="text"
                                        name="linkedin"
                                        value="{{ old('linkedin', auth()->user()->linkedin) }}"
                                        class="w-full mt-3 bg-gray-50 border border-gray-200 rounded-3xl px-6 py-5 focus:ring-4 focus:ring-indigo-200 outline-none text-lg">
                                </div>

                                <div>
                                    <label class="text-sm font-bold text-gray-700">
                                        Sitio web
                                    </label>

                                    <input
                                        type="text"
                                        name="website"
                                        value="{{ old('website', auth()->user()->website) }}"
                                        class="w-full mt-3 bg-gray-50 border border-gray-200 rounded-3xl px-6 py-5 focus:ring-4 focus:ring-indigo-200 outline-none text-lg">
                                </div>

                            </div>


                            {{-- skills --}}
                            <div class="mt-8">

                                <label class="text-sm font-bold text-gray-700">
                                    Habilidades
                                </label>

                                <input
                                    type="text"
                                    name="skills"
                                    value="{{ old('skills', auth()->user()->skills) }}"
                                    placeholder="Laravel, Flutter, IA..."
                                    class="w-full mt-3 bg-gray-50 border border-gray-200 rounded-3xl px-6 py-5 focus:ring-4 focus:ring-indigo-200 outline-none text-lg">

                            </div>


                            {{-- bio --}}
                            <div class="mt-8">

                                <label class="text-sm font-bold text-gray-700">
                                    Descripción profesional
                                </label>

                                <textarea
                                    name="bio"
                                    rows="6"
                                    class="w-full mt-3 bg-gray-50 border border-gray-200 rounded-3xl px-6 py-5 focus:ring-4 focus:ring-indigo-200 outline-none text-lg resize-none">{{ old('bio', auth()->user()->bio) }}</textarea>

                            </div>


                            {{-- uploads --}}
                            <div class="grid md:grid-cols-3 gap-7 mt-10">

                                {{-- avatar --}}
                                <label class="group border-2 border-dashed border-indigo-200 rounded-[35px] p-10 flex flex-col items-center justify-center cursor-pointer hover:border-indigo-500 hover:bg-indigo-50 transition-all duration-300">

                                    <div class="w-24 h-24 rounded-3xl bg-indigo-100 flex items-center justify-center text-5xl group-hover:scale-110 transition-all duration-300">
                                        🖼️
                                    </div>

                                    <h3 class="text-2xl font-black text-gray-900 mt-6">
                                        Avatar
                                    </h3>

                                    <p class="text-gray-500 text-center mt-3">
                                        Foto profesional
                                    </p>

                                    <input
                                        type="file"
                                        name="avatar"
                                        class="hidden">

                                </label>


                                {{-- banner --}}
                                <label class="group border-2 border-dashed border-purple-200 rounded-[35px] p-10 flex flex-col items-center justify-center cursor-pointer hover:border-purple-500 hover:bg-purple-50 transition-all duration-300">

                                    <div class="w-24 h-24 rounded-3xl bg-purple-100 flex items-center justify-center text-5xl group-hover:scale-110 transition-all duration-300">
                                        🌄
                                    </div>

                                    <h3 class="text-2xl font-black text-gray-900 mt-6">
                                        Banner
                                    </h3>

                                    <p class="text-gray-500 text-center mt-3">
                                        Portada profesional
                                    </p>

                                    <input
                                        type="file"
                                        name="banner"
                                        class="hidden">

                                </label>


                                {{-- cv --}}
                                <label class="group border-2 border-dashed border-emerald-200 rounded-[35px] p-10 flex flex-col items-center justify-center cursor-pointer hover:border-emerald-500 hover:bg-emerald-50 transition-all duration-300 relative overflow-hidden">

                                    {{-- glow --}}
                                    <div class="absolute inset-0 bg-gradient-to-br from-emerald-100/0 via-emerald-100/0 to-emerald-200/20 opacity-0 group-hover:opacity-100 transition-all duration-500"></div>

                                    {{-- icon --}}
                                    <div class="relative w-24 h-24 rounded-3xl bg-emerald-100 flex items-center justify-center text-5xl group-hover:scale-110 transition-all duration-300 shadow-lg">

                                        📄

                                    </div>

                                    {{-- title --}}
                                    <h3 class="relative text-2xl font-black text-gray-900 mt-6 text-center">

                                        Curriculum Vitae

                                    </h3>

                                    {{-- filename --}}
                                    <p
                                        id="cvName"
                                        class="relative text-gray-500 text-center mt-3 leading-relaxed">

                                        PDF profesional actualizado

                                    </p>

                                    {{-- status --}}
                                    <div
                                        id="cvStatus"
                                        class="hidden mt-5 bg-emerald-100 text-emerald-700 px-4 py-2 rounded-2xl font-bold text-sm">

                                        ✔ CV cargado correctamente

                                    </div>

                                    {{-- button --}}
                                    <div class="relative mt-6">

                                        <span class="bg-emerald-600 text-white px-5 py-3 rounded-2xl font-bold shadow-lg group-hover:scale-105 transition-all duration-300 inline-block">

                                            Subir CV

                                        </span>

                                    </div>

                                    {{-- input --}}
                                    <input
                                        type="file"
                                        id="cvInput"
                                        name="cv"
                                        accept=".pdf"
                                        class="hidden">

                                </label>

                            </div>


                            {{-- button --}}
                            <button
                                class="w-full mt-10 bg-gradient-to-r from-indigo-600 via-purple-600 to-fuchsia-600 text-white py-6 rounded-[30px] font-black text-xl shadow-2xl hover:scale-[1.01] transition-all duration-300">

                                🚀 Guardar perfil profesional

                            </button>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </form>

</div>


<script>

    /*
    |--------------------------------------------------------------------------
    | AVATAR PREVIEW
    |--------------------------------------------------------------------------
    */

    const avatarInput = document.getElementById('avatarInput');

    const avatarPreview = document.getElementById('avatarPreview');

    avatarInput?.addEventListener('change', function(e) {

        const file = e.target.files[0];

        if(file && avatarPreview.tagName === 'IMG') {

            avatarPreview.src = URL.createObjectURL(file);

        }

    });


    /*
    |--------------------------------------------------------------------------
    | BANNER PREVIEW
    |--------------------------------------------------------------------------
    */

    const bannerInput = document.getElementById('bannerInput');

    const bannerPreview = document.getElementById('bannerPreview');

    bannerInput?.addEventListener('change', function(e) {

        const file = e.target.files[0];

        if(file && bannerPreview.tagName === 'IMG') {

            bannerPreview.src = URL.createObjectURL(file);

        }

    });


    /*
    |--------------------------------------------------------------------------
    | CV PREVIEW
    |--------------------------------------------------------------------------
    */

    const cvInput = document.getElementById('cvInput');

    const cvName = document.getElementById('cvName');

    const cvStatus = document.getElementById('cvStatus');

    cvInput?.addEventListener('change', function(e) {

        const file = e.target.files[0];

        if(file) {

            cvName.innerText = file.name;

            cvStatus.classList.remove('hidden');

        }

    });

</script>

@endsection