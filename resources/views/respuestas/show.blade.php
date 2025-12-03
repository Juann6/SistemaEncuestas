<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Respuesta Guardada
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">

                <h3 class="text-lg font-bold mb-3">
                    Pregunta:
                </h3>
                <p>{{ $respuesta->pregunta->texto }}</p>

                <h3 class="text-lg font-bold mt-4 mb-3">
                    Tu respuesta:
                </h3>
                <p>{{ $respuesta->respuesta }}</p>

                <a href="{{ url()->previous() }}"
                   class="mt-4 inline-block bg-gray-500 text-white px-4 py-2 rounded">
                    Volver
                </a>

            </div>
        </div>
    </div>
</x-app-layout>
