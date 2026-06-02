```blade
{{-- MODAL POSTULACIÓN --}}
<div
    x-show="openApplyModal"
    x-transition
    class="fixed inset-0 z-50 flex items-center justify-center p-6"
    style="display:none"
>

    {{-- BACKDROP --}}
    <div
        @click="openApplyModal = false"
        class="absolute inset-0 bg-black/60 backdrop-blur-sm"
    ></div>


    {{-- MODAL --}}
    <div
        class="relative w-full max-w-2xl rounded-[40px] bg-white shadow-2xl overflow-hidden"
    >

        {{-- HEADER --}}
        <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-fuchsia-600 p-10 text-white">

            <div class="flex items-center justify-between">

                <div>

                    <h2 class="text-4xl font-black">

                        Postularme 🚀

                    </h2>

                    <p class="text-white/80 mt-2">

                        Envía tu perfil profesional

                    </p>

                </div>

                <button
                    @click="openApplyModal = false"
                    class="w-12 h-12 rounded-2xl bg-white/10 hover:bg-white/20 transition flex items-center justify-center text-2xl"
                >
                    ✕

                </button>

            </div>

        </div>


        {{-- BODY --}}
        <form
            action="{{ route('applications.store', $job) }}"
            method="POST"
            enctype="multipart/form-data"
            class="p-10 space-y-8"
        >

            @csrf


            {{-- MENSAJE --}}
            <div>

                <label class="font-bold text-gray-700 block mb-3">

                    Mensaje personalizado

                </label>

                <textarea
                    name="message"
                    rows="5"
                    class="w-full rounded-3xl border border-gray-200 px-6 py-5 focus:ring-2 focus:ring-indigo-500 focus:outline-none"
                    placeholder="Cuéntale a la empresa por qué eres ideal..."
                ></textarea>

            </div>


            {{-- CV --}}
            <div>

                <label class="font-bold text-gray-700 block mb-3">

                    Subir CV

                </label>

                <input
                    type="file"
                    name="cv"
                    class="w-full border border-dashed border-indigo-300 rounded-3xl p-6 bg-indigo-50"
                >

                <p class="text-sm text-gray-500 mt-3">

                    PDF, DOC, DOCX — Máximo 2MB

                </p>

            </div>


            {{-- FOOTER --}}
            <div class="flex items-center justify-end gap-4 pt-4">

                <button
                    type="button"
                    @click="openApplyModal = false"
                    class="px-8 py-4 rounded-2xl bg-gray-100 hover:bg-gray-200 transition font-bold"
                >

                    Cancelar

                </button>


                <button
                    type="submit"
                    class="px-10 py-4 rounded-2xl bg-gradient-to-r from-indigo-600 to-fuchsia-600 text-white font-black shadow-xl hover:scale-105 transition"
                >

                    🚀 Enviar postulación

                </button>

            </div>

        </form>

    </div>

</div>
```
