@extends('layouts.app')

@section('title', 'Crear empleo')

@section('content')

<div class="max-w-5xl mx-auto">

    {{-- HEADER --}}
    <div class="mb-10">

        <div class="inline-flex items-center gap-3 bg-indigo-100 text-indigo-700 px-5 py-3 rounded-2xl font-bold">

            🚀 Nuevo empleo

        </div>

        <h1 class="text-5xl font-black text-gray-900 mt-6">

            Publicar oportunidad laboral

        </h1>

        <p class="text-gray-500 text-lg mt-3">

            Publica trabajos formales o informales y encuentra talento ideal.

        </p>

    </div>


    {{-- FORM --}}
    <form method="POST"
          action="{{ route('job-posts.store') }}"
          class="space-y-8">

        @csrf


        {{-- CARD --}}
        <div class="bg-white rounded-[35px] shadow-xl border border-gray-100 p-10">

            <div class="grid md:grid-cols-2 gap-8">

                {{-- TITULO --}}
                <div class="md:col-span-2">

                    <label class="block text-sm font-bold text-gray-700 mb-3">

                        Título del empleo

                    </label>

                    <input type="text"
                           name="title"
                           required
                           class="w-full rounded-2xl border border-gray-200 px-5 py-4 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition"
                           placeholder="Ej: Diseñador gráfico">

                </div>


                {{-- EMPRESA --}}
                <div>

                    <label class="block text-sm font-bold text-gray-700 mb-3">

                        Empresa / Persona

                    </label>

                    <input type="text"
                           name="company"
                           required
                           class="w-full rounded-2xl border border-gray-200 px-5 py-4 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition"
                           placeholder="Ej: Tech Bolivia">

                </div>


                {{-- UBICACION --}}
                <div>

                    <label class="block text-sm font-bold text-gray-700 mb-3">

                        Ubicación

                    </label>

                    <input type="text"
                           name="location"
                           required
                           class="w-full rounded-2xl border border-gray-200 px-5 py-4 focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500 transition"
                           placeholder="Ej: La Paz">

                </div>


                {{-- CATEGORIA --}}
                <div>

                    <label class="block text-sm font-bold text-gray-700 mb-3">

                        Categoría

                    </label>

                    <select name="category"
                            required
                            class="w-full rounded-2xl border border-gray-200 px-5 py-4 focus:ring-4 focus:ring-indigo-100">

                        <option value="formal">
                            Trabajo Formal
                        </option>

                        <option value="informal">
                            Trabajo Informal
                        </option>

                    </select>

                </div>


                {{-- MODALIDAD --}}
                <div>

                    <label class="block text-sm font-bold text-gray-700 mb-3">

                        Modalidad

                    </label>

                    <select name="modality"
                            required
                            class="w-full rounded-2xl border border-gray-200 px-5 py-4 focus:ring-4 focus:ring-indigo-100">

                        <option value="Presencial">
                            Presencial
                        </option>

                        <option value="Remoto">
                            Remoto
                        </option>

                        <option value="Híbrido">
                            Híbrido
                        </option>

                    </select>

                </div>


                {{-- SALARIO --}}
                <div>

                    <label class="block text-sm font-bold text-gray-700 mb-3">

                        Salario

                    </label>

                    <input type="text"
                           name="salary"
                           required
                           class="w-full rounded-2xl border border-gray-200 px-5 py-4 focus:ring-4 focus:ring-indigo-100"
                           placeholder="Ej: 3500 Bs">

                </div>


                {{-- TIPO --}}
                <div>

                    <label class="block text-sm font-bold text-gray-700 mb-3">

                        Tipo de empleo

                    </label>

                    <input type="text"
                           name="type"
                           required
                           class="w-full rounded-2xl border border-gray-200 px-5 py-4 focus:ring-4 focus:ring-indigo-100"
                           placeholder="Tiempo completo">

                </div>


                {{-- SKILLS --}}
                <div class="md:col-span-2">

                    <label class="block text-sm font-bold text-gray-700 mb-3">

                        Habilidades

                    </label>

                    <input type="text"
                           name="skills"
                           required
                           class="w-full rounded-2xl border border-gray-200 px-5 py-4 focus:ring-4 focus:ring-indigo-100"
                           placeholder="Laravel, Flutter, Diseño, Pintura, Cocina">

                    <p class="text-sm text-gray-400 mt-2">

                        Separa habilidades usando comas.

                    </p>

                </div>


                {{-- DESCRIPCION --}}
                <div class="md:col-span-2">

                    <label class="block text-sm font-bold text-gray-700 mb-3">

                        Descripción

                    </label>

                    <textarea name="description"
                              rows="7"
                              required
                              class="w-full rounded-2xl border border-gray-200 px-5 py-4 focus:ring-4 focus:ring-indigo-100"
                              placeholder="Describe el empleo..."></textarea>

                </div>

            </div>

        </div>


        {{-- BUTTON --}}
        <div class="flex justify-end">

            <button type="submit"
                    class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-10 py-5 rounded-2xl font-black shadow-2xl hover:scale-105 transition-all duration-300">

                🚀 Publicar empleo

            </button>

        </div>

    </form>

</div>

@endsection