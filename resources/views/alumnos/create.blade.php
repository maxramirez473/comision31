<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Agregar Alumno') }}
        </h2>
    </x-slot>

    <div class="mt-12">
        <div class="overflow-x-auto">
            <form action="{{ route('alumnos.store') }}" method="POST" class="w-1/2 mx-auto bg-gray-50 dark:bg-gray-800 rounded-lg shadow-md p-6 ">
                @csrf
                @method('POST')

                <div class="mb-4">
                    <label for="nombre" class="block text-gray-700 dark:text-gray-200 font-bold mb-2">Nombre/s:</label>
                    <input type="text" name="nombre" id="nombre" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300">
                </div>
                @error('nombre')
                    <p class="text-red-600">{{ $message }}</p>
                @enderror

                <div class="mb-4">
                    <label for="apellido" class="block text-gray-700 dark:text-gray-200 font-bold mb-2">Apellido/s:</label>
                    <input type="text" name="apellido" id="apellido" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300">
                </div>
                @error('apellido')
                    <p class="text-red-600">{{ $message }}</p>
                @enderror

                <div class="mb-4">
                    <label for="legajo" class="block text-gray-700 dark:text-gray-200 font-bold mb-2">Legajo:</label>
                    <input type="text" name="legajo" id="legajo" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300">
                </div>
                @error('legajo')
                    <p class="text-red-600">{{ $message }}</p>
                @enderror

                <div class="mb-4">
                    <label for="email" class="block text-gray-700 dark:text-gray-200 font-bold mb-2">Email:</label>
                    <input type="email" name="email" id="email" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300">
                </div>
                @error('email')
                    <p class="text-red-600">{{ $message }}</p>
                @enderror

                <div class="mb-4">
                    <label for="grupo_id" class="block text-gray-700 dark:text-gray-200 font-bold mb-2">Grupo:</label>
                    <select name="grupo_id" id="grupo_id" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300">
                        @foreach($grupos as $grupo)
                            <option value="{{ $grupo->id }}">{{ $grupo->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex justify-center mt-6">
                    <x-primary-button>
                        <a href="{{ route('alumnos.index') }}">Volver</a>
                    </x-primary-button>
                    <x-primary-button type="submit" class="ml-4">
                        Agregar Alumno
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>