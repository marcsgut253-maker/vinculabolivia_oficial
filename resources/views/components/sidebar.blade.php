<!-- SIDEBAR PREMIUM -->
<aside class="hidden lg:flex w-[320px] min-h-screen p-6">

    <div class="w-full rounded-[40px] bg-white/80 backdrop-blur-2xl border border-white shadow-[0_20px_80px_rgba(0,0,0,0.08)] flex flex-col overflow-hidden">

        <!-- TOP -->
        <div class="p-7 border-b border-gray-100">

            <a href="/"
               class="flex items-center gap-4 group">

                <!-- LOGO -->
                <div class="w-16 h-16 rounded-[24px] bg-gradient-to-br from-indigo-600 via-purple-600 to-fuchsia-600 flex items-center justify-center shadow-2xl group-hover:scale-110 transition-all duration-300">

                    <span class="text-white text-2xl">
                        🚀
                    </span>

                </div>

                <!-- TEXT -->
                <div>

                    <h2 class="text-2xl font-black text-gray-900">
                        VinculaBolivia
                    </h2>

                    <p class="text-gray-500 text-sm mt-1">
                        Plataforma profesional
                    </p>

                </div>

            </a>

        </div>


        <!-- PROFILE MINI CARD -->
        <div class="p-6">

            <div class="relative overflow-hidden rounded-[35px] bg-gradient-to-br from-indigo-600 via-purple-600 to-fuchsia-600 p-6 text-white shadow-2xl">

                <!-- glow -->
                <div class="absolute -top-16 -right-16 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>

                <!-- avatar -->
                <div class="relative flex items-center gap-4">

                    @if(Auth::user()->avatar)

                        <img
                            src="{{ asset('storage/' . Auth::user()->avatar) }}"
                            class="w-16 h-16 rounded-2xl object-cover border-4 border-white/30 shadow-xl">

                    @else

                        <div class="w-16 h-16 rounded-2xl bg-white/20 backdrop-blur-xl flex items-center justify-center text-2xl font-black border border-white/20">

                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}

                        </div>

                    @endif

                    <div>

                        <h3 class="font-black text-lg leading-tight">

                            {{ Auth::user()->name }}

                        </h3>

                        <p class="text-white/70 text-sm mt-1">

                            {{ Auth::user()->email }}

                        </p>

                    </div>

                </div>

                <!-- status -->
                <div class="mt-6 flex items-center gap-3 bg-white/10 backdrop-blur-xl border border-white/10 rounded-2xl px-4 py-3">

                    <div class="w-3 h-3 rounded-full bg-green-400 animate-pulse"></div>

                    <span class="text-sm font-semibold">
                        Perfil activo
                    </span>

                </div>

            </div>

        </div>


        <!-- MENU -->
        <nav class="flex-1 px-5 pb-8 space-y-3 overflow-y-auto">

            <!-- DASHBOARD -->
            <a href="{{ route('dashboard') }}"
               class="group flex items-center gap-4 px-5 py-4 rounded-2xl bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-bold shadow-xl hover:scale-[1.02] transition-all duration-300">

                <span class="text-2xl">
                    🏠
                </span>

                Dashboard

            </a>


            <!-- EMPLEOS -->
            <a href="#"
               class="group flex items-center gap-4 px-5 py-4 rounded-2xl text-gray-700 hover:bg-indigo-50 hover:text-indigo-700 transition-all duration-300">

                <span class="text-2xl group-hover:scale-110 transition-all duration-300">
                    💼
                </span>

                <div>

                    <h3 class="font-bold">
                        Empleos
                    </h3>

                    <p class="text-xs text-gray-400">
                        Oportunidades laborales
                    </p>

                </div>

            </a>


            <!-- POSTULACIONES -->
            <a href="#"
               class="group flex items-center gap-4 px-5 py-4 rounded-2xl text-gray-700 hover:bg-purple-50 hover:text-purple-700 transition-all duration-300">

                <span class="text-2xl group-hover:scale-110 transition-all duration-300">
                    📄
                </span>

                <div>

                    <h3 class="font-bold">
                        Postulaciones
                    </h3>

                    <p class="text-xs text-gray-400">
                        Tus solicitudes
                    </p>

                </div>

            </a>


            <!-- PERFIL -->
            <a href="{{ route('profile.edit') }}"
               class="group flex items-center gap-4 px-5 py-4 rounded-2xl text-gray-700 hover:bg-fuchsia-50 hover:text-fuchsia-700 transition-all duration-300">

                <span class="text-2xl group-hover:scale-110 transition-all duration-300">
                    👤
                </span>

                <div>

                    <h3 class="font-bold">
                        Mi perfil
                    </h3>

                    <p class="text-xs text-gray-400">
                        Configuración profesional
                    </p>

                </div>

            </a>


            <!-- CONFIG -->
            <a href="#"
               class="group flex items-center gap-4 px-5 py-4 rounded-2xl text-gray-700 hover:bg-gray-100 transition-all duration-300">

                <span class="text-2xl group-hover:rotate-90 transition-all duration-500">
                    ⚙️
                </span>

                <div>

                    <h3 class="font-bold">
                        Configuración
                    </h3>

                    <p class="text-xs text-gray-400">
                        Preferencias
                    </p>

                </div>

            </a>

        </nav>


        <!-- BOTTOM -->
        <div class="p-5 border-t border-gray-100">

            <form method="POST"
                  action="{{ route('logout') }}">

                @csrf

                <button
                    type="submit"
                    class="w-full bg-gray-100 hover:bg-red-50 hover:text-red-600 text-gray-700 py-4 rounded-2xl font-bold transition-all duration-300">

                    🚪 Cerrar sesión

                </button>

            </form>

        </div>

    </div>

</aside>