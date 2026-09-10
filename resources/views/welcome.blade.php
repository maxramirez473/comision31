<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-white">
        @if (session('error'))
            <div class="fixed top-4 left-1/2 -translate-x-1/2 rounded bg-red-100 px-4 py-3 text-red-700 shadow" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100 dark:bg-gray-900">
            <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white dark:bg-gray-800 shadow-md sm:rounded-lg">
                <div class="card shadow-sm">
                    <div class="card-body items-center text-center">
                        <h2 class="card-title text-2xl my-8 ">Aplicación de Alumnos - Comisión 31</h2>
                        <p class="text-lg italic">Bienvenidos a la Aplicación de Alumnos de muestra de la comisión 31 de la 
                            carrera de Ingeniería en Sistemas de la Universidad Tecnológica Nacional - 
                        Facultad Regional La Plata</p>
                    </div>
                </div>
                <div class="flex justify-around mt-8">
                    @if (Route::has('login'))
                        <x-primary-button>
                            <a href="{{ route('login') }}">
                                {{ __('Login') }}
                            </a>
                        </x-primary-button>
                    @endif
                    

                    <x-secondary-button>
                        <a href="{{ route('register') }}">
                            {{ __('Register') }}
                        </a>
                    </x-secondary-button>
                </div>
            </div>
        </div>
    </body>
</html>
