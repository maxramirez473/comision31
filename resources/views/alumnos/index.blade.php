<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Alumnos') }}
        </h2>
    </x-slot>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mt-4 w-3/4 mx-auto" role="alert">
            <strong class="font-bold">Éxito!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>  
    @endif

    <div class="mt-12">
        <div class="flex justify-center mb-4">
            <x-primary-button>
                <a href="{{ route('alumnos.create') }}">Agregar Alumno</a>
            </x-primary-button>
        </div>

        @if (count($alumnos)>0)
            <div>
                <table class="table mx-auto dark:text-black text-white bg-gray-50 dark:bg-gray-300 rounded-lg shadow-md">
                    <!-- head -->
                    <thead>
                    <tr class="text-lg">
                        <th>Legajo</th>
                        <th>Nombre/s</th>
                        <th>Apellido/s</th>
                        <th>Email</th>
                        <th>Grupo</th>
                        <th>Acciones</th>
                    </tr>
                    </thead>
                    <tbody class="">
                    @foreach($alumnos as $alumno)
                        <tr class="">
                            <td>{{ $alumno->legajo }}</td>
                            <td>{{ $alumno->nombre }}</td>
                            <td>{{ $alumno->apellido }}</td>
                            <td>{{ $alumno->email }}</td>
                            <td>{{ $alumno->grupo->nombre ?? 'No asignado' }}</td>
                            <td>
                                <x-secondary-button class="btn btn-primary">
                                    <a href="{{ route('alumnos.edit', $alumno->id) }}">Editar</a>
                                </x-secondary-button>
                                <form action="{{ route('alumnos.destroy', $alumno->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <x-secondary-button type="submit" class="btn btn-danger">Eliminar</x-secondary-button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center text-white">
                <p>No hay alumnos/as para mostrar</p>
            </div>
        @endif
        
    </div>
</x-app-layout>