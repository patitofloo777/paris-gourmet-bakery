<?php

namespace App\Http\Controllers;

use App\Models\Encargo;
use App\Models\Cliente;
use Illuminate\Http\Request;

class EncargoController extends Controller
{
    public function index()
    {
        // Traemos los encargos con la información del cliente relacionado
        $encargos = Encargo::with('cliente')->orderBy('fecha_entrega', 'asc')->get();
        return view('encargos.index', compact('encargos'));
    }

    public function create()
    {
        $clientes = Cliente::orderBy('nombre', 'asc')->get();
        return view('encargos.create', compact('clientes'));
    }

    public function store(Request $request)
    {
        // 1. Limpieza de datos antes de validar
        if (empty($request->cliente_id)) {
            $request->merge(['cliente_id' => null]);
        } else {
            // Si eligen un cliente registrado, forzamos el nombre casual a null
            $request->merge(['nombre_cliente_casual' => null]);
        }

        $request->validate([
            'cliente_id' => 'nullable|exists:clientes,id',
            'nombre_cliente_casual' => 'required_without:cliente_id|string|max:255|nullable',
            'producto' => 'required|string|max:255',
            'cantidad' => 'required|integer|min:1',
            'fecha_entrega' => 'required|date',
            'total' => 'required|numeric|min:0',
            'anticipo' => 'required|numeric|min:0',
        ]);

        Encargo::create($request->all());

        return redirect()->route('encargos.index');
    }

    public function edit(Encargo $encargo)
    {
        $clientes = Cliente::orderBy('nombre', 'asc')->get();
        return view('encargos.edit', compact('encargo', 'clientes'));
    }

    public function update(Request $request, Encargo $encargo)
    {
        // 2. Misma lógica de limpieza para el update
        if (empty($request->cliente_id)) {
            $request->merge(['cliente_id' => null]);
        } else {
            $request->merge(['nombre_cliente_casual' => null]);
        }

        $request->validate([
            'cliente_id' => 'nullable|exists:clientes,id',
            'nombre_cliente_casual' => 'required_without:cliente_id|string|max:255|nullable',
            'producto' => 'required|string|max:255',
            'cantidad' => 'required|integer|min:1',
            'fecha_entrega' => 'required|date',
            'total' => 'required|numeric|min:0',
            'anticipo' => 'required|numeric|min:0',
        ]);

        $encargo->update($request->only([
            'cliente_id', 'nombre_cliente_casual', 'producto', 'cantidad', 
            'cupon_descuento', 'descripcion_detallada', 'telefono_contacto', 
            'fecha_entrega', 'total', 'anticipo', 'estado'
        ]));

        return redirect()->route('encargos.index');
    }

    public function destroy(Encargo $encargo)
    {
        $encargo->delete();
        return redirect()->route('encargos.index');
    }
}