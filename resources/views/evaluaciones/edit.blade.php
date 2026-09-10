<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Editar Evaluación') }}
        </h2>
    </x-slot>

    <div class="mt-12">
        <div class="overflow-x-auto">
            <form action="{{ route('evaluaciones.update', $evaluacione->id) }}" method="POST" class="w-1/2 mx-auto bg-gray-50 dark:bg-gray-800 rounded-lg shadow-md p-6 ">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="nombre" class="block text-gray-700 dark:text-gray-200 font-bold mb-2">Nombre de Evaluación:</label>
                    <input type="text" name="nombre" id="nombre" value="{{ $evaluacione->nombre }}" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300">
                </div>
                @error('nombre')
                    <p class="text-red-600">{{ $message }}</p>
                @enderror

                <div class="mb-4">
                    <label for="descripcion" class="block text-gray-700 dark:text-gray-200 font-bold mb-2">Descripción Evaluación:</label>
                    <input type="text" name="descripcion" id="descripcion" value="{{ $evaluacione->descripcion}}" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300">
                </div>
                @error('descripcion')
                    <p class="text-red-600">{{ $message }}</p>
                @enderror

                <div class="mb-4">
                    <label for="nota_aprobacion" class="block text-gray-700 dark:text-gray-200 font-bold mb-2">Nota Min. Aprob.:</label>
                    <input type="number" min=4 max=10 name="nota_aprobacion" id="nota_aprobacion" value="{{ $evaluacione->nota_aprobacion}}" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300">
                </div>
                @error('nota_aprobacion')
                    <p class="text-red-600">{{ $message }}</p>
                @enderror

                <div class="mb-4">
                    <label for="nota_promocion" class="block text-gray-700 dark:text-gray-200 font-bold mb-2">Nota Min. Prom.:</label>
                    <input type="number" min=4 max=10 name="nota_promocion" id="nota_promocion" value="{{ $evaluacione->nota_promocion}}" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300">
                </div>
                @error('nota_promocion')
                    <p class="text-red-600">{{ $message }}</p>
                @enderror


                <div class="flex justify-center mt-6">
                    <x-primary-button>
                        <a href="{{ route('evaluaciones.index') }}">Volver</a>
                    </x-primary-button>
                    <x-primary-button type="submit" class="ml-4">
                        {{ __('Actualizar Evaluación') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>