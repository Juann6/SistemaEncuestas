<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Lista de Empresas
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-6xl sm:px-6 lg:px-8">
            
            <a href="{{ route('empresas.create') }}" 
               class="px-4 py-2 text-white bg-blue-600 rounded hover:bg-blue-700">
               + Crear Empresa
            </a>

            <div class="mt-6 overflow-hidden bg-white shadow sm:rounded-lg">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gray-100 text-left">
                            <th class="px-4 py-2">Nombre</th>
                            <th class="px-4 py-2">NIT</th>
                            <th class="px-4 py-2">Teléfono</th>
                            <th class="px-4 py-2">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($empresas as $empresa)
                            <tr class="border-b">
                                <td class="px-4 py-2">{{ $empresa->nombre }}</td>
                                <td class="px-4 py-2">{{ $empresa->nit }}</td>
                                <td class="px-4 py-2">{{ $empresa->telefono }}</td>
                                <td class="px-4 py-2">
                                    <a href="{{ route('empresas.edit', $empresa->id) }}" 
                                       class="text-blue-500 hover:underline">Editar</a>

                                    <form action="{{ route('empresas.destroy', $empresa->id) }}" 
                                          method="POST" 
                                          class="inline-block ml-2">
                                        @csrf
                                        @method('DELETE')

                                        <button onclick="return confirm('¿Eliminar empresa?')" 
                                                class="text-red-500 hover:underline">
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-4 py-2 text-center" colspan="4">
                                    No hay empresas registradas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
