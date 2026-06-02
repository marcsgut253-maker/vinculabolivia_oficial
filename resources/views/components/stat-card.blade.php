<div class="relative overflow-hidden rounded-[35px] bg-white/80 backdrop-blur-2xl border border-white shadow-[0_10px_50px_rgba(0,0,0,0.08)] p-8 group hover:-translate-y-2 hover:shadow-[0_20px_70px_rgba(99,102,241,0.15)] transition-all duration-500">

    {{-- glow --}}
    <div class="absolute -top-16 -right-16 w-40 h-40 bg-indigo-500/10 rounded-full blur-3xl opacity-0 group-hover:opacity-100 transition-all duration-500"></div>

    <div class="relative">

        {{-- icon --}}
        <div class="w-20 h-20 rounded-[28px] bg-gradient-to-br from-indigo-600 via-purple-600 to-fuchsia-600 flex items-center justify-center text-4xl shadow-2xl">

            {{ $icon }}

        </div>

        {{-- number --}}
        <h2 class="text-5xl font-black text-gray-900 mt-8">

            {{ $number }}

        </h2>

        {{-- title --}}
        <p class="text-gray-500 text-lg mt-3">

            {{ $title }}

        </p>

        {{-- growth --}}
        <div class="mt-6 inline-flex items-center gap-2 bg-emerald-100 text-emerald-700 px-4 py-2 rounded-2xl font-bold text-sm">

            📈 {{ $growth }}

        </div>

    </div>

</div>