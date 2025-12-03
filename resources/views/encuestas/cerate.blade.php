<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight">
            Crear Encuesta
        </h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto">

        <form action="{{ route('encuestas.store') }}" method="POST">
            @csrf

            <label>Empresa</label>
            <select name="empresa_id" class="w-full border p-2 mb-3">
                @foreach ($empresas as $empresa)
                    <option value="{{ $empresa->id }}">{{ $empresa->nombre }}</option>
                @endforeach
            </select>

            <label>Título</label>
            <input type="text" name="titulo" class="w-full border p-2 mb-3">

            <label>Descripción</label>
            <textarea name="descripcion" class="w-full border p-2 mb-3"></textarea>

            <label>Fecha Inicio</label>
            <input type="date" name="fecha_inicio" class="w-full border p-2 mb-3">

            <label>Fecha Fin</label>
            <input type="date" name="fecha_fin" class="w-full border p-2 mb-3">

            <button class="px-4 py-2 bg-blue-600 text-white rounded">
                Guardar
            </button>
        </form>

    </div>
</x-app-layout>
