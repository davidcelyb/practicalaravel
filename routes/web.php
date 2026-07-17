<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProgramasController;
use App\http\Controllers\DepartamentosController;
use App\Http\Controllers\EmpleadosController;


Route::get('/', function () {
    return view('index');
});

Route::get('sobres', function () {
    return view('sobres/sobres');
});
Route::get('documentacion', function () {
    return view('documentacion/documentacion');
});
Route::get('contacto', function () {
    return view('contacto/contacto');
});
Route::get('catalogo', function () {
    return view('catalogo/catalogo');
});
Route::get('website', function () {
    return view('website/website');
});
Route::get('ofertaprogramas', function () {
    return view('programas/programas');
});
Route::get('produccion', function () {
    return view('produccion/inicioproduccion');
});
Route::get('empresa', function () {
    return view('empresa/inicioempresa');
});
Route::get('/listadepartamentos', [DepartamentosController::class, 'index'])
->name('departamentos.index');

route::get('/listarempleados', [EmpleadosController::class, 'index'])
->name('empleados.index');



route::get('programas', [ProgramasController::class, 'index']) 
->name('programas.index');
