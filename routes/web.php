<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\GrupoController;
use App\Http\Controllers\EvaluacionController;  
use App\Http\Controllers\EntregaController;
use App\Models\Alumno;
use App\Models\Grupo;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $alumnos = Alumno::all();
    $grupos = Grupo::all();
    return view('dashboard', compact('alumnos','grupos'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('alumnos', AlumnoController::class)->only(['index', 'show']);
    Route::resource('alumnos', AlumnoController::class)
        ->middleware('role')
        ->only(['create', 'store', 'edit', 'update', 'destroy']); //resource route es para crear todas las rutas de un CRUD

    Route::resource('grupos', GrupoController::class)->only(['index', 'show']);
    Route::resource('grupos', GrupoController::class)
        ->middleware('role')
        ->only(['create', 'store', 'edit', 'update', 'destroy']);

    Route::resource('evaluaciones', EvaluacionController::class)->only(['index', 'show']);
    Route::resource('evaluaciones', EvaluacionController::class)
        ->middleware('role')
        ->only(['create', 'store', 'edit', 'update', 'destroy']);

    Route::resource('entregas', EntregaController::class)->only(['index', 'show']);
    Route::resource('entregas', EntregaController::class)
        ->middleware('role')
        ->only(['create', 'store', 'edit', 'update', 'destroy']);
});

require __DIR__.'/auth.php';
