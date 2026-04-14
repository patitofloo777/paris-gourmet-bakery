@extends('layouts.panaderia')

@section('content')
    <div class="row mb-4 align-items-center">
            <div class="col">
                <h2 class="fw-bold display-6 border-bottom pb-2">📦 Control de Inventario</h2>
                <p class="text-secondary mt-2">
                    Gestión de materia prima y productos. Recuerda que el abastecimiento foráneo se realiza cada dos semanas.
                </p>
            </div>
            <div class="col-auto">
                <a href="{{ route('insumos.create') }}" class="btn btn-success btn-lg fw-bold shadow-sm">
                    + Agregar Insumo
                </a>
            </div>
        </div>

    <div class="row">
        <div class="col-12">
            <div class="alert alert-info d-flex align-items-center mb-4 shadow-sm" role="alert">
                <div>
                    <strong>Nota de Logística:</strong> Capacidad de los 2 refrigeradores al 75%. Espacio suficiente para la próxima entrega de postres y lácteos.
                </div>
            </div>

            <div class="table-responsive shadow-sm rounded">
                <table class="table table-hover table-striped align-middle mb-0 text-center">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Insumo / Producto</th>
                            <th scope="col">Cantidad Disponible</th>
                            <th scope="col">Fecha de Entrada</th>
                            <th scope="col">Fecha de Caducidad</th>
                            <th scope="col">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($insumos as $insumo)
                            <tr>
                                <th scope="row">{{ $insumo->id }}</th>
                                <td>{{ $insumo->nombre }}</td>
                                <td>{{ $insumo->cantidad }}</td>
                                <td>{{ $insumo->fecha_entrada }}</td>
                                <td>{{ $insumo->fecha_caducidad }}</td>
                                <td>
                                    <span class="badge bg-success">{{ $insumo->estado }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

