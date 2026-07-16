<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Editar Alumno') }}
        </h2>
    </x-slot>

    <div class="mt-12">
        <div class="overflow-x-auto">
            <form action="{{ route('alumnos.update', $alumno->id) }}" method="POST" class="w-1/2 mx-auto bg-gray-50 dark:bg-gray-800 rounded-lg shadow-md p-6 ">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="nombre" class="block text-gray-700 dark:text-gray-200 font-bold mb-2">Nombre/s:</label>
                    <input type="text" name="nombre" id="nombre" value="{{ $alumno->nombre }}" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300">
                </div>
                @error('nombre')
                    <p class="text-red-600">{{ $message }}</p>
                @enderror

                <div class="mb-4">
                    <label for="apellido" class="block text-gray-700 dark:text-gray-200 font-bold mb-2">Apellido/s:</label>
                    <input type="text" name="apellido" id="apellido" value="{{ $alumno->apellido }}" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300">
                </div>
                @error('apellido')
                    <p class="text-red-600">{{ $message }}</p>
                @enderror

                <div class="mb-4">
                    <label for="legajo" class="block text-gray-700 dark:text-gray-200 font-bold mb-2">Legajo:</label>
                    <input type="text" name="legajo" id="legajo" value="{{ $alumno->legajo }}" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300">
                </div>
                @error('legajo')
                    <p class="text-red-600">{{ $message }}</p>
                @enderror

                <div class="mb-4">
                    <label for="email" class="block text-gray-700 dark:text-gray-200 font-bold mb-2">Email:</label>
                    <input type="email" name="email" id="email" value="{{ $alumno->email }}" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300">
                </div>
                @error('email')
                    <p class="text-red-600">{{ $message }}</p>
                @enderror

                <div class="mb-4">
                    <label for="grupo_id" class="block text-gray-700 dark:text-gray-200 font-bold mb-2">Grupo:</label>
                    <select name="grupo_id" id="grupo_id" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300">
                        <option value="">Seleccionar Grupo</option>
                        @foreach($grupos as $grupo)
                            <option value="{{ $grupo->id }}" {{ $alumno->grupo_id == $grupo->id ? 'selected' : '' }}>{{ $grupo->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex justify-center">
                    <x-primary-button type="submit">
                        {{ __('Actualizar Alumno') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>