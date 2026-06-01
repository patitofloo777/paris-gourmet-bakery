<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; 
use App\Http\Controllers\InsumoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\EncargoController; // 👈 1. IMPORTAMOS EL CONTROLADOR DE ENCARGOS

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
    'index' => 'insumos.index'
]);

// 🟢 RUTAS EXCLUSIVAS DEL POS
Route::get('/api-pos/clientes', function() {
    try {
        $clientes = DB::table('clientes')->orderBy('nombre', 'asc')->get();
        return response()->json($clientes);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

Route::post('/api-pos/clientes/{id}/incrementar', function($id) {
    try {
        DB::table('clientes')->where('id', $id)->increment('compras_frecuentes');
        return response()->json(['success' => true]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

// 🟡 RESOURCES GENERALES
Route::resource('clientes', ClienteController::class);

// 👈 2. REGISTRAMOS LA RUTA DE ENCARGOS PARA QUE DEJE DE DAR ERROR
Route::resource('encargos', EncargoController::class);