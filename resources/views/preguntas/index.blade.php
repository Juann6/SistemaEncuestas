<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            Preguntas de la encuesta: {{ $encuesta->titulo }}
        </h2>
    </x-slot>

    <div class="py-6 max-w-4xl mx-auto">
        <a href="{{ route('preguntas.create', $encuesta->id) }}"
           class="bg-blue-600 text-white px-4 py-2 rounded">
            Agregar Pregunta
        </a>

        <div class="mt-6 bg-white shadow rounded p-6">
            <table class="w-full">
                <thead>
                    <tr class="border-b">
                        <th class="p-2 text-left">Texto</th>
                        <th class="p-2 text-left">Tipo</th>
                        <th class="p-2 text-left">Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($preguntas as $pregunta)
                        <tr class="border-b">
                            <td class="p-2">{{ $pregunta->texto }}</td>
                            <td class="p-2">{{ $pregunta->tipo }}</td>
                            <td class="p-2">
                                <form action="{{ route('preguntas.destroy', $pregunta->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="bg-red-600 text-white px-3 py-1 rounded"
                                            onclick="return confirm('¿Eliminar pregunta?')">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if($preguntas->count() === 0)
                <p class="text-gray-500 mt-4">No hay preguntas registradas.</p>
            @endif
        </div>
    </div>
</x-app-layout>
