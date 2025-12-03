<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight">
            Editar Encuesta
        </h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto">

        <form action="{{ route('encuestas.update', $encuesta->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label>Empresa</label>
            <select name="empresa_id" class="w-full border p-2 mb-3">
                @foreach ($empresas as $empresa)
                    <option value="{{ $empresa->id }}"
                        @if ($empresa->id == $encuesta->empresa_id) selected @endif>
                        {{ $empresa->nombre }}
                    </option>
                @endforeach
            </select>

            <label>Título</label>
            <input type="text" name="titulo" class="w-full border p-2 mb-3" 
                   value="{{ $encuesta->titulo }}">

            <label>Descripción</label>
            <textarea name="descripcion" class="w-full border p-2 mb-3">
                {{ $encuesta->descripcion }}
            </textarea>

            <label>Fecha Inicio</label>
            <input type="date" name="fecha_inicio" class="w-full border p-2 mb-3"
                   value="{{ $encuesta->fecha_inicio }}">

            <label>Fecha Fin</label>
            <input type="date" name="fecha_fin" class="w-full border p-2 mb-3"
                   value="{{ $encuesta->fecha_fin }}">

            <button class="px-4 py-2 bg-green-600 text-white rounded">
                Actualizar
            </button>
        </form>

    </div>
</x-app-layout>

