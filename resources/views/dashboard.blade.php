<x-app-layout>
    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Menú superior --}}
            <div class="bg-white shadow-md rounded-xl p-6 mb-8">
                <h1 class="text-2xl font-bold text-gray-800">
                    Bienvenido, {{ Auth::user()->name }} 👋
                </h1>
                <p class="text-gray-600 mt-1">
                    Sistema de Encuestas – Panel principal
                </p>
            </div>

            {{-- Tarjetas de estadísticas --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                
                <div class="bg-blue-500 text-white p-6 rounded-xl shadow-md">
                    <h3 class="text-lg font-semibold">Empresas registradas</h3>
                    <p class="text-3xl font-bold mt-2">{{ \App\Models\Empresa::count() }}</p>
                </div>

                <div class="bg-green-500 text-white p-6 rounded-xl shadow-md">
                    <h3 class="text-lg font-semibold">Encuestas creadas</h3>
                    <p class="text-3xl font-bold mt-2">{{ \App\Models\Encuesta::count() }}</p>
                </div>

                <div class="bg-purple-500 text-white p-6 rounded-xl shadow-md">
                    <h3 class="text-lg font-semibold">Preguntas registradas</h3>
                    <p class="text-3xl font-bold mt-2">{{ \App\Models\Pregunta::count() }}</p>
                </div>

            </div>

            {{-- Acciones principales --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <a href="{{ route('empresas.index') }}"
                   class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition border">
                    <h3 class="text-xl font-semibold mb-2">📁 Empresas</h3>
                    <p class="text-gray-600 mb-2">Gestiona las empresas registradas.</p>
                    <button class="mt-2 bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">
                        Ir a empresas
                    </button>
                </a>

                <a href="{{ route('encuestas.index') }}"
                   class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition border">
                    <h3 class="text-xl font-semibold mb-2">📊 Encuestas</h3>
                    <p class="text-gray-600 mb-2">Crea y administra encuestas.</p>
                    <button class="mt-2 bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg">
                        Ir a encuestas
                    </button>
                </a>

                <a href="{{ route('preguntas.index', 1) }}"
                   class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition border">
                    <h3 class="text-xl font-semibold mb-2">❓ Preguntas</h3>
                    <p class="text-gray-600 mb-2">Añade preguntas a tus encuestas.</p>
                    <button class="mt-2 bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded-lg">
                        Ver preguntas
                    </button>
                </a>

            </div>

        </div>
    </div>
</x-app-layout>
