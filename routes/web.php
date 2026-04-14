<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; // <- Importante para las rutas de usuarios
use App\Http\Controllers\InsumoController;

// 1. Activamos las rutas de Login y Registro
Auth::routes();

// 2. Rutas de tus páginas separadas
Route::get('/', function () {
    return view('inicio');
});

Route::get('/menu', function () {
    return view('menu');
});

Route::get('/pos', function () {
    return view('pos');
});

// 3. Tu ruta del CRUD de Inventario
Route::resource('insumos', InsumoController::class);

// 4. Cuando el usuario inicie sesión, Laravel lo manda a /home.
// Con esto lo redirigimos automáticamente a tu página de inicio.
Route::get('/home', function () {
    return redirect('/');
});
