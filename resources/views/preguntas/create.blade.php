<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            Agregar pregunta a la encuesta: {{ $encuesta->titulo }}
        </h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto">
        <div class="bg-white p-6 shadow rounded">

            <form action="{{ route('preguntas.store', $encuesta->id) }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block mb-1 font-semibold">Texto de la pregunta:</label>
                    <input type="text" name="texto" class="w-full border px-3 py-2 rounded" required>
                </div>

                <div class="mb-4">
                    <label class="block mb-1 font-semibold">Tipo de pregunta:</label>

                    <select name="tipo" class="w-full border px-3 py-2 rounded" required>
                        <option value="">Seleccione una opción</option>
                        <option value="texto">Respuesta de texto</option>
                        <option value="opcion">Opción única</option>
                        <option value="multiple">Múltiple selección</option>
                    </select>
                </div>

                <button class="bg-green-600 text-white px-4 py-2 rounded">
                    Guardar Pregunta
                </button>

                <a href="{{ route('preguntas.index', $encuesta->id) }}"
                   class="ml-3 text-blue-600">
                    Volver
                </a>
            </form>

        </div>
    </div>
</x-app-layout>
