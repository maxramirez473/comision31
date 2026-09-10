<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Editar grupo') }}
        </h2>
    </x-slot>

    <div class="mt-12">
        <div class="overflow-x-auto">
            <form action="{{ route('grupos.update', $grupo->id) }}" method="POST" class="w-1/2 mx-auto bg-gray-50 dark:bg-gray-800 rounded-lg shadow-md p-6 ">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="nombre" class="block text-gray-700 dark:text-gray-200 font-bold mb-2">Nombre de Grupo:</label>
                    <input type="text" name="nombre" id="nombre" value="{{ $grupo->nombre }}" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300">
                </div>
                @error('nombre')
                    <p class="text-red-600">{{ $message }}</p>
                @enderror

                <div class="mb-4">
                    <label for="trabajo_practico" class="block text-gray-700 dark:text-gray-200 font-bold mb-2">Trabajo Practico:</label>
                    <input type="text" name="trabajo_practico" id="trabajo_practico" value="{{ $grupo->trabajo_practico}}" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300">
                </div>
                @error('trabajo_practico')
                    <p class="text-red-600">{{ $message }}</p>
                @enderror

                <div class="mb-4">
                    <label for="descripcion_trabajo" class="block text-gray-700 dark:text-gray-200 font-bold mb-2">Descripción TP:</label>
                    <textarea name="descripcion_trabajo" id="descripcion_trabajo" value="{{ $grupo->descripcion_trabajo }}" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300">{{ $grupo->descripcion_trabajo }}</textarea>
                </div>
                @error('descripcion_trabajo')
                    <p class="text-red-600">{{ $message }}</p>
                @enderror
                @error('email')
                    <p class="text-red-600">{{ $message }}</p>
                @enderror


                <div class="flex justify-center mt-6">
                    <x-primary-button>
                        <a href="{{ route('grupos.index') }}">Volver</a>
                    </x-primary-button>
                    <x-primary-button type="submit" class="ml-4">
                        {{ __('Actualizar grupo') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>