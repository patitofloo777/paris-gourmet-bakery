@extends('layouts.panaderia')

@section('content')
    <div class="container mt-4 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-dark text-white fw-bold fs-5">
                        Añadir Nuevo Insumo
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('insumos.store') }}" method="POST">
                            @csrf <div class="mb-3">
                                <label class="form-label fw-bold text-secondary">Nombre del Insumo / Producto</label>
                                <input type="text" name="nombre" class="form-control" required placeholder="Ej. Harina de Trigo">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold text-secondary">Cantidad Disponible</label>
                                <input type="text" name="cantidad" class="form-control" required placeholder="Ej. 50 Costales (20kg)">
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold text-secondary">Fecha de Entrada</label>
                                    <input type="date" name="fecha_entrada" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold text-secondary">Fecha de Caducidad</label>
                                    <input type="date" name="fecha_caducidad" class="form-control" required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold text-secondary">Estado</label>
                                <select name="estado" class="form-select">
                                    <option value="Óptimo">Óptimo</option>
                                    <option value="Por Resurtir">Por Resurtir</option>
                                    <option value="Próximo a Caducar">Próximo a Caducar</option>
                                </select>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="{{ route('insumos.index') }}" class="btn btn-outline-secondary fw-bold me-md-2">Cancelar</a>
                                <button type="submit" class="btn btn-warning fw-bold text-dark px-5">Guardar en Inventario</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
