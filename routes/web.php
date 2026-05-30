<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\InsumoController;
use App\Http\Controllers\ClienteController;

Auth::routes();

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::get('/home', function () {
    return redirect()->route('inicio');
});

Route::get('/menu', [InsumoController::class, 'mostrarMenu'])->name('menu.index');

Route::get('/pos', [InsumoController::class, 'pos'])->name('pos.index');


Route::resource('insumos', InsumoController::class)->names([
    'index' => 'insumos.index']);

Route::resource('clientes', ClienteController::class);
