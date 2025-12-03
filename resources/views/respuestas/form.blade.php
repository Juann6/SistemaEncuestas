<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Responder Pregunta
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <h3 class="text-lg font-bold mb-4">
                    {{ $pregunta->texto }}
                </h3>

                @if (session('success'))
                    <div class="p-3 mb-4 bg-green-200 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('respuestas.store', $pregunta->id) }}" method="POST">
                    @csrf

                    <label class="block mb-2 font-semibold">Tu respuesta:</label>

                    @if($pregunta->tipo === 'texto')
                        <textarea 
                            name="respuesta" 
                            class="w-full border rounded p-2"
                            rows="4"
                            required
                        ></textarea>
                    @else
                        <input 
                            type="text"
                            name="respuesta"
                            class="w-full border rounded p-2"
                            required
                        >
                    @endif

                    <button 
                        type="submit"
                        class="mt-4 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Guardar Respuesta
                    </button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
