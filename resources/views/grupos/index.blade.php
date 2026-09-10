<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('grupos') }}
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
                <a href="{{ route('grupos.create') }}">Agregar grupo</a>
            </x-primary-button>
        </div>

        @if (count($grupos)>0)
            <div>
                <table class="table max-w-3/4  mx-auto dark:text-black text-white bg-gray-50 dark:bg-gray-300 rounded-lg shadow-md">
                    <!-- head -->
                    <thead>
                    <tr class="text-lg">
                        <th>Grupo</th>
                        <th>Descripción Trabajo</th>
                        <th>Cantidad de Alumnos/as</th>
                        <th>Acciones</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($grupos as $grupo)
                        <tr class="">
                            <td>{{ $grupo->nombre}}</td>
                            <td>{{ $grupo->trabajo_practico }}</td>
                            <td>{{ $grupo->alumnos->count() }}</td>
                            <td>
                                <x-secondary-button class="btn btn-primary">
                                    <a href="{{ route('grupos.edit', $grupo->id) }}">Editar</a>
                                </x-secondary-button>
                                <form action="{{ route('grupos.destroy', $grupo->id) }}" method="POST" style="display:inline-block;">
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
                <p>No hay grupos/as para mostrar</p>
            </div>
        @endif
        
    </div>
</x-app-layout>