@extends('layouts.app')

@section('content')

<div class="max-w-6xl mx-auto">

    <!-- HEADER -->
    <div class="mb-10">

        <h1 class="text-4xl font-bold text-gray-900">
            👥 Postulaciones
        </h1>

        <p class="text-gray-500 mt-2 text-lg">
            Personas que postularon a este empleo
        </p>

    </div>

    <!-- LISTA -->
    <div class="space-y-6">

        @forelse($applications as $application)

            <div class="bg-white rounded-3xl shadow-xl p-8 border border-gray-100">

                <div class="flex items-start justify-between">

                    <div>

                        <h2 class="text-2xl font-bold text-gray-900">
                            {{ $application->user->name }}
                        </h2>

                        <p class="text-gray-500 mt-2">
                            📧 {{ $application->user->email }}
                        </p>

                        <p class="text-gray-500 mt-2">
                            📱 {{ $application->user->telefono }}
                        </p>

                        ```blade
                    <p class="text-gray-500 mt-2">
                        🪪 CI: {{ $application->user->ci }}
                    </p>

                    @if($application->user->cv)

                        <div class="mt-4">

                            <a href="{{ asset('storage/' . $application->user->cv) }}"
                            target="_blank"
                            class="inline-flex items-center gap-2 bg-indigo-600 text-white px-5 py-3 rounded-xl hover:bg-indigo-700 transition">

                                📄 Ver CV

                            </a>

                        </div>

                    @endif
                    ```


                    </div>

                    <div class="bg-indigo-100 text-indigo-700 px-4 py-2 rounded-full font-semibold">

                        Trabajador

                    </div>

                </div>

            </div>

        @empty

            <div class="bg-white rounded-3xl shadow-xl p-16 text-center border border-gray-100">

                <div class="text-7xl mb-6">
                    📭
                </div>

                <h2 class="text-3xl font-bold text-gray-900">
                    No hay postulaciones
                </h2>

                <p class="text-gray-500 mt-3 text-lg">
                    Aún nadie postuló a este empleo.
                </p>

            </div>

        @endforelse

    </div>

</div>

@endsection