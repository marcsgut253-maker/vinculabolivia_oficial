<div class="group relative overflow-hidden rounded-[35px] bg-white/80 backdrop-blur-2xl border border-white shadow-[0_10px_50px_rgba(0,0,0,0.08)] hover:shadow-[0_20px_70px_rgba(99,102,241,0.20)] transition-all duration-500 hover:-translate-y-2">

    {{-- glow --}}
    <div class="absolute -top-20 -right-20 w-52 h-52 bg-indigo-500/10 rounded-full blur-3xl opacity-0 group-hover:opacity-100 transition-all duration-500"></div>

    <div class="relative p-8">

        {{-- TOP --}}
        <div class="flex items-start justify-between gap-5">

            <div class="flex items-center gap-5">

                {{-- logo --}}
                <div class="w-20 h-20 rounded-[28px] bg-gradient-to-br from-indigo-600 via-purple-600 to-fuchsia-600 flex items-center justify-center text-white text-3xl shadow-2xl">

                    💼

                </div>

                {{-- info --}}
                <div>

                    <h2 class="text-2xl font-black text-gray-900">

                        {{ $title }}

                    </h2>

                    <p class="text-gray-500 font-semibold mt-1">

                        {{ $company }}

                    </p>

                    <div class="flex items-center gap-3 mt-4 flex-wrap">

                        <span class="bg-indigo-100 text-indigo-700 px-4 py-2 rounded-full text-sm font-bold">

                            {{ $location }}

                        </span>

                        <span class="bg-emerald-100 text-emerald-700 px-4 py-2 rounded-full text-sm font-bold">

                            {{ $type }}

                        </span>

                    </div>

                </div>

            </div>

            {{-- save --}}
            <button class="w-14 h-14 rounded-2xl bg-gray-100 hover:bg-indigo-100 flex items-center justify-center text-2xl transition-all duration-300 hover:scale-110">

                ⭐

            </button>

        </div>


        {{-- salary --}}
        <div class="mt-8 flex items-center justify-between flex-wrap gap-4">

            <div>

                <p class="text-gray-400 text-sm uppercase tracking-wider">

                    Salario estimado

                </p>

                <h3 class="text-3xl font-black text-gray-900 mt-1">

                    {{ $salary }}

                </h3>

            </div>

            {{-- IA --}}
            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-4 rounded-3xl shadow-xl">

                <p class="text-xs uppercase tracking-widest text-white/70">

                    Match IA

                </p>

                <h3 class="text-2xl font-black mt-1">

                    {{ $match }}

                </h3>

            </div>

        </div>


        {{-- description --}}
        <p class="mt-8 text-gray-600 leading-relaxed text-lg">

            {{ $description }}

        </p>


        {{-- skills --}}
        <div class="flex flex-wrap gap-3 mt-8">

            @foreach($skills as $skill)

                <span class="bg-gray-100 hover:bg-indigo-100 hover:text-indigo-700 px-4 py-2 rounded-2xl text-sm font-semibold transition-all duration-300">

                    {{ $skill }}

                </span>

            @endforeach

        </div>


        {{-- bottom --}}
        <div class="mt-10 flex items-center justify-between flex-wrap gap-5">

            <div class="flex items-center gap-3 text-gray-400">

                ⏰

                Publicado hace 2 días

            </div>

            <button class="bg-gradient-to-r from-indigo-600 via-purple-600 to-fuchsia-600 text-white px-8 py-4 rounded-2xl font-bold shadow-xl hover:scale-105 transition-all duration-300">

                Postular ahora

            </button>

        </div>

    </div>

</div>