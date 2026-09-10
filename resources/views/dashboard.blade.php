<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('error'))
                <div class="mb-6 rounded bg-red-100 px-4 py-3 text-red-700 shadow" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg text-center">
                <div class="p-6 text-2xl text-gray-900 dark:text-gray-100">
                    {{ __("Bienvenido al sistema de Gestión de la comisión - 31") }}
                </div>
                <div class="p-6 text-gray-900 dark:text-gray-100 text-xl">
                    Actualmente hay {{ count($alumnos) }} Alumno/s Registrados & {{ count($grupos)  }} Grupos
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
