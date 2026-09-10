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

    Route::resource('alumnos', AlumnoController::class); //resource route es para crear todas las rutas de un CRUD
    Route::get('alumnos/create', [AlumnoController::class, 'create'])->name('alumnos.create');
    Route::get('alumnos/{alumno}/edit', [AlumnoController::class, 'edit'])->name('alumnos.edit');

    Route::resource('grupos', GrupoController::class); 
    Route::get('grupos/create', [GrupoController::class, 'create'])->name('grupos.create');

    Route::resource('evaluaciones', EvaluacionController::class);
    Route::get('evaluaciones/create', [EvaluacionController::class, 'create'])->name('evaluaciones.create');

    Route::resource('entregas', EntregaController::class);
    Route::get('entregas/create', [EntregaController::class, 'create'])->name('entregas.create');
});

require __DIR__.'/auth.php';
