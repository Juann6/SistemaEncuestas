<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\EncuestaController;
use App\Http\Controllers\PreguntaController;
use App\Http\Controllers\RespuestaController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Aquí se registran las rutas de la aplicación. 
| Breeze ya trae login, registro y dashboard integrados.
|
*/

// Página principal (puedes cambiar la vista si quieres)
Route::get('/', function () {
    return view('welcome');
});

// Dashboard protegido
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Grupo de rutas protegidas por autenticación
Route::middleware('auth')->group(function () {

    // Rutas Breeze para perfil de usuario
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    /*
    |--------------------------------------------------------------------------
    | RUTAS DEL SISTEMA DE ENCUESTAS
    |--------------------------------------------------------------------------
    */

    // CRUD de empresas
    Route::resource('empresas', EmpresaController::class);

    // CRUD de encuestas
    Route::resource('encuestas', EncuestaController::class);

    // Gestión de preguntas por encuesta
    Route::get('encuestas/{encuesta}/preguntas', [PreguntaController::class, 'index'])->name('preguntas.index');
    Route::get('encuestas/{encuesta}/preguntas/create', [PreguntaController::class, 'create'])->name('preguntas.create');
    Route::post('encuestas/{encuesta}/preguntas', [PreguntaController::class, 'store'])->name('preguntas.store');

    // Guardar respuestas de los usuarios
    Route::post('preguntas/{pregunta}/respuesta', [RespuestaController::class, 'store'])->name('respuestas.store');
});

// Archivo con rutas de autenticación (login, register, logout)
require __DIR__.'/auth.php';
