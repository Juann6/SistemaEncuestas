<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Editar Empresa
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">

            <form action="{{ route('empresas.update', $empresa->id) }}" 
                  method="POST" class="p-6 bg-white rounded shadow">
                @csrf
                @method('PUT')

                <label class="block mb-2">Nombre</label>
                <input type="text" name="nombre" value="{{ $empresa->nombre }}" 
                       class="w-full mb-4 border rounded" required>

                <label class="block mb-2">NIT</label>
                <input type="text" name="nit" value="{{ $empresa->nit }}" 
                       class="w-full mb-4 border rounded" required>

                <label class="block mb-2">Dirección</label>
                <input type="text" name="direccion" value="{{ $empresa->direccion }}" 
                       class="w-full mb-4 border rounded" required>

                <label class="block mb-2">Teléfono</label>
                <input type="text" name="telefono" value="{{ $empresa->telefono }}" 
                       class="w-full mb-4 border rounded" required>

                <button class="px-4 py-2 text-white bg-blue-600 rounded hover:bg-blue-700">
                    Actualizar
                </button>

                <a href="{{ route('empresas.index') }}" 
                   class="px-4 py-2 ml-2 text-white bg-gray-600 rounded hover:bg-gray-700">
                    Cancelar
                </a>
            </form>

        </div>
    </div>
</x-app-layout>
