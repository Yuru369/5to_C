<?php

use App\Http\Controllers\DatosController;
use App\Http\Controllers\primerController;
use App\Http\Controllers\ListaController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\PacienteController;
Route::get('/', function () {
    return view('welcome');
});

Route::get('Hola',function(){
    return('Hola mundo');
});

//Manda mensaje//
Route::get('Hi',function(){
    return('hola');
});

//muestra una vista//
Route::get('Amy',function(){
    return view('Amy');
});

//Ruta con parametros//
Route::get('usuarios/{nombre}/{id}',function($nombre,$id){
    return 'Este es el usuario '. $nombre .' su id es '. $id;
});


//Ruta que manda datos a la vista//
Route:: get('cursos', function(){
    $nombre='Amy';
    return view ('cursos', compact ('nombre'));
});

//Rutas con expresiones regulares//
Route::get('user/{name}', function($name){
    return ('usuario valido');
})
->where('name','[A-Za-z]+');
//Otra forma de hacerlo//
Route::get('user/{id}', function($id){
    return ('id valido');
})
->where('id','[0-9]+');

//Ruta ejercicios//
Route :: get('ejercicios', function(){
    return view ('ejercicios');
});

//Rutas con controlador//
Route::get('uno', [primerController::class, 'uno'])->name('uno');
Route::get('dos', [primerController::class, 'dos'])->name('dos');

//vista datos//
Route::get('datos', function(){
    return view ('datos');
});
//Rutas para formulario y datos//
Route::get("datos", [DatosController::class, 'mostrar'])->name('mostrar');
Route::post("datos", [DatosController::class, 'store'])->name('store');

Route::get('lista', [ListaController::class, 'lista'])->name('lista');

Route::get('vistaAlumnos', [ListaController::class, 'lista'])->name('vistaAlumnos');

Route::delete('/lista/{id}', [ListaController::class, 'destroy'])->name('lista.destroy');

Route::get('/buscar', [ListaController::class, 'buscar'])->name('buscar');

Route::get('/alumnos/create', [ListaController::class, 'create'])->name('alumnos.create');
Route::post('/alumnos', [ListaController::class, 'store'])->name('alumnos.store');

Route::get('/alumnos/{id}/edit', [ListaController::class, 'edit'])->name('alumnos.edit');
Route::patch('/alumnos/{id}', [ListaController::class, 'update'])->name('alumnos.update');

Route::resource('projects', ProjectController::class);

Route::resource('productos', ProductoController::class);

Route::resource('pacientes', PacienteController::class);
