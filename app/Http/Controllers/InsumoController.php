<?php

namespace App\Http\Controllers;

use App\Models\Insumo;
use App\Models\Producto;
use Illuminate\Http\Request;

class InsumoController extends Controller
{
    // MÓDULO: PUNTO DE VENTA (POS)
    public function pos()
    {
        $productos = Producto::all();
        return view('pos', compact('productos'));
    }

    // MÓDULO: CATÁLOGO DEL MENÚ
    public function mostrarMenu()
    {
        $productos = Producto::all();
        return view('menu', compact('productos'));
    }

    // MÓDULO: LISTADO DE INVENTARIO
    public function index()
    {
        $insumos = Insumo::all();
        return view('insumos.index', compact('insumos'));
    }

    // MÓDULO: FORMULARIO DE CREACIÓN
    public function create()
    {
        return view('insumos.create');
    }

    // ACCIÓN: ALMACENAR NUEVO INSUMO (CORREGIDO DE RAÍZ)
    public function store(Request $request)
    {
        // 1. Validación estricta con el campo real de tu tabla MySQL
        $request->validate([
            'nombre' => 'required|string|max:255',
            'cantidad' => 'required|string|max:255',
            'fecha_entrada' => 'required|date',
            'fecha_caducidad' => 'required|date',
            'estado' => 'required|string', // <-- Cambiado a 'estado'
        ]);

        // 2. Inserción directa mapeando la columna correcta de la BD
        Insumo::create([
            'nombre'          => $request->input('nombre'),
            'cantidad'        => $request->input('cantidad'),
            'fecha_entrada'   => $request->input('fecha_entrada'),
            'fecha_caducidad' => $request->input('fecha_caducidad'),
            'estado'          => $request->input('estado'), // <-- Mapeo directo a 'estado'
        ]);

        return redirect()->route('insumos.index')->with('success', 'Insumo registrado correctamente.');
    }

    // MÓDULO: DETALLE DE INSUMO
    public function show(string $id)
    {
        $insumo = Insumo::findOrFail($id);
        return view('insumos.show', compact('insumo'));
    }

    // MÓDULO: FORMULARIO DE EDICIÓN
    public function edit(string $id)
    {
        $insumo = Insumo::findOrFail($id);
        return view('insumos.edit', compact('insumo'));
    }

    // ACCIÓN: ACTUALIZAR INSUMO (CORREGIDO)
    public function update(Request $request, string $id)
    {
        $insumo = Insumo::findOrFail($id);

        // 1. Validación estricta para la actualización
        $request->validate([
            'nombre' => 'required|string|max:255',
            'cantidad' => 'required|string|max:255',
            'fecha_entrada' => 'required|date',
            'fecha_caducidad' => 'required|date',
            'estado' => 'required|string', // <-- Cambiado a 'estado'
        ]);

        // 2. Actualización explícita sobre la columna 'estado'
        $insumo->update([
            'nombre'          => $request->input('nombre'),
            'cantidad'        => $request->input('cantidad'),
            'fecha_entrada'   => $request->input('fecha_entrada'),
            'fecha_caducidad' => $request->input('fecha_caducidad'),
            'estado'          => $request->input('estado'), // <-- Mapeo directo a 'estado'
        ]);

        return redirect()->route('insumos.index')->with('success', 'Insumo actualizado correctamente.');
    }

    // ACCIÓN: ELIMINAR INSUMO
    public function destroy(string $id)
    {
        $insumo = Insumo::findOrFail($id);
        $insumo->delete();
        return redirect()->route('insumos.index')->with('success', 'Insumo eliminado con éxito.');
    }
}
