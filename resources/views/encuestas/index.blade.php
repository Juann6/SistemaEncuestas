<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight">
            Encuestas
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <a href="{{ route('encuestas.create') }}" 
               class="px-4 py-2 bg-blue-600 text-white rounded mb-3 inline-block">
                Crear nueva encuesta
            </a>

            @if(session('success'))
                <div class="p-3 bg-green-200 text-green-800 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <table class="min-w-full bg-white border">
                <thead class="bg-gray-200">
                <tr>
                    <th class="p-3 border">Título</th>
                    <th class="p-3 border">Empresa</th>
                    <th class="p-3 border">Fechas</th>
                    <th class="p-3 border">Acciones</th>
                </tr>
                </thead>

                <tbody>
                @foreach ($encuestas as $encuesta)
                    <tr>
                        <td class="border p-3">{{ $encuesta->titulo }}</td>
                        <td class="border p-3">{{ $encuesta->empresa->nombre }}</td>
                        <td class="border p-3">
                            {{ $encuesta->fecha_inicio }} - {{ $encuesta->fecha_fin }}
                        </td>
                        <td class="border p-3 flex gap-2">
                            <a href="{{ route('encuestas.edit', $encuesta->id) }}" 
                               class="px-2 py-1 bg-yellow-500 text-white rounded">
                                Editar
                            </a>

                            <a href="{{ route('preguntas.index', $encuesta->id) }}" 
                               class="px-2 py-1 bg-blue-500 text-white rounded">
                                Preguntas
                            </a>

                            <form action="{{ route('encuestas.destroy', $encuesta->id) }}" 
                                  method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="px-2 py-1 bg-red-600 text-white rounded">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>

            </table>
        </div>
    </div>
</x-app-layout>
