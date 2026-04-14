<?php

namespace App\Http\Controllers;

use App\Models\Insumo;
use Illuminate\Http\Request;

class InsumoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $insumos = Insumo::all(); // Trae todo de la base de datos
        return view('insumos.index', compact('insumos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('insumos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $insumo = new Insumo();
                $insumo->nombre = $request->nombre;
                $insumo->cantidad = $request->cantidad;
                $insumo->fecha_entrada = $request->fecha_entrada;
                $insumo->fecha_caducidad = $request->fecha_caducidad;
                $insumo->estado = $request->estado;
                $insumo->save();

                // Al terminar, te regresa a la tabla de inventario
                return redirect()->route('insumos.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
