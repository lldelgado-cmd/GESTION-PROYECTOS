<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Modules\{
    ProyectoController,
    UsuarioController,
    TareaController,
    CategoriaController,
    AreaController,
    EstadoController,
    RolController
}; 

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::prefix('modules')->group(function () {
    //Route::get('/proyectos', [ProyectoController::class, 'index'])->name('proyectos.index');
Route::get('proyectos', [ProyectoController::class, 'index'])
        ->name('proyectos.index');

    Route::get('proyectos/create', [ProyectoController::class, 'create'])
        ->name('proyectos.create');

    Route::post('proyectos', [ProyectoController::class, 'store'])
        ->name('proyectos.store');

    Route::get('proyectos/{id}', [ProyectoController::class, 'show'])
        ->name('proyectos.show');

    Route::get('proyectos/{id}/edit', [ProyectoController::class, 'edit'])
        ->name('proyectos.edit');

    Route::put('proyectos/{id}', [ProyectoController::class, 'update'])
        ->name('proyectos.update');

    Route::delete('proyectos/{id}', [ProyectoController::class, 'destroy'])
        ->name('proyectos.destroy');
    //users
    Route::get('usuarios', [UsuarioController::class, 'index'])->name('usuarios.index');
    Route::get('usuarios/create', [UsuarioController::class, 'create'])->name('usuarios.create');
    Route::post('usuarios', [UsuarioController::class, 'store'])->name('usuarios.store');
    Route::get('usuarios/{id}/edit', [UsuarioController::class, 'edit'])->name('usuarios.edit');
    Route::put('usuarios/{id}', [UsuarioController::class, 'update'])->name('usuarios.update');
    Route::delete('usuarios/{id}', [UsuarioController::class, 'destroy'])->name('usuarios.destroy');
    //end user
   
    //tareas
    Route::get('/tareas', [TareaController::class, 'index'])->name('tareas.index');
    
    //categorias
    Route::get('/categorias', [CategoriaController::class, 'index'])->name('categorias.index');
    Route::post('/categorias', [CategoriaController::class, 'store'])->name('categorias.store');
    Route::put('/categorias/{id}', [CategoriaController::class, 'update'])->name('categorias.update');
    Route::delete('/categorias/{id}', [CategoriaController::class, 'destroy'])->name('categorias.destroy');
    //end categorias

    //areas
    Route::get('/areas', [AreaController::class, 'index'])->name('areas.index');
    Route::post('/areas', [AreaController::class, 'store'])->name('areas.store');
    Route::put('/areas/{id}', [AreaController::class, 'update'])->name('areas.update');
    Route::delete('/areas/{id}', [AreaController::class, 'destroy'])->name('areas.destroy');
    //end areas

     // estados
     Route::get('/estados', [EstadoController::class, 'index'])->name('estados.index');
    Route::post('/estados', [EstadoController::class, 'store'])->name('estados.store');
    Route::put('/estados/{id}', [EstadoController::class, 'update'])->name('estados.update');
    Route::delete('/estados/{id}', [EstadoController::class, 'destroy'])->name('estados.destroy');
     //end estados

     //rol
     Route::get('/roles', [RolController::class, 'index'])->name('roles.index');
    Route::post('/roles', [RolController::class, 'store'])->name('roles.store');
    Route::put('/roles/{id}', [RolController::class, 'update'])->name('roles.update');
    Route::delete('/roles/{id}', [RolController::class, 'destroy'])->name('roles.destroy');
    //end rol
    // routes/web.php
     Route::get(
    '/proyectos/{id}/cronograma',
    [ProyectoController::class, 'cronograma']
    )->name('proyectos.cronograma');
    // Cronograma
    Route::get('/proyectos/{id}/cronograma', [ProyectoController::class, 'cronograma'])
    ->name('proyectos.cronograma');

      // Tareas (CRUD desde cronograma)
    //   Route::post('/tareas', [TareaController::class, 'store'])->name('tareas.store');
    //   Route::put('/tareas/{id}', [TareaController::class, 'update'])->name('tareas.update');
    //   Route::delete('/tareas/{id}', [TareaController::class, 'destroy'])->name('tareas.destroy');
    

    Route::prefix('modules/tareas')->name('tareas.')->group(function () {
    Route::post('/',        [TareaController::class, 'store'])->name('store');
    Route::put('{id}',      [TareaController::class, 'update'])->name('update');
    Route::delete('{id}',   [TareaController::class, 'destroy'])->name('destroy');
});


});