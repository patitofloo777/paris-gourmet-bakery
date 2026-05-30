@extends('layouts.panaderia')

@section('content')
<div class="container-fluid py-5 min-vh-100" style="background-color: #fdfbf7;">

    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">

                <div class="card-header text-white py-3 px-4 fw-bold fs-5" style="background-color: #3d342e; font-family: 'Playfair Display', serif;">
                    Añadir Nuevo Insumo
                </div>

                <div class="card-body p-4 text-dark">
                    <form action="{{ route('insumos.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label for="nombre" class="form-label fw-bold small text-uppercase" style="color: #3d342e; letter-spacing: 0.5px;">
                                Nombre del Insumo / Producto
                            </label>
                            <input type="text" name="nombre" id="nombre" class="form-control rounded-3 py-2"
                                   placeholder="Ej. Harina de Trigo" required
                                   style="border-color: #efe3d0; color: #3d342e;">
                        </div>

                        <div class="mb-4">
                            <label for="cantidad" class="form-label fw-bold small text-uppercase" style="color: #3d342e; letter-spacing: 0.5px;">
                                Cantidad Disponible
                            </label>
                            <input type="text" name="cantidad" id="cantidad" class="form-control rounded-3 py-2"
                                   placeholder="Ej. 50 Costales (20kg)" required
                                   style="border-color: #efe3d0; color: #3d342e;">
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="fecha_entrada" class="form-label fw-bold small text-uppercase" style="color: #3d342e; letter-spacing: 0.5px;">
                                    Fecha de Entrada
                                </label>
                                <input type="date" name="fecha_entrada" id="fecha_entrada" class="form-control rounded-3 py-2" required
                                       style="border-color: #efe3d0; color: #3d342e;">
                            </div>
                            <div class="col-md-6">
                                <label for="fecha_caducidad" class="form-label fw-bold small text-uppercase" style="color: #3d342e; letter-spacing: 0.5px;">
                                    Fecha de Caducidad
                                </label>
                                <input type="date" name="fecha_caducidad" id="fecha_caducidad" class="form-control rounded-3 py-2" required
                                       style="border-color: #efe3d0; color: #3d342e;">
                            </div>
                        </div>

                        <div class="mb-5">
                            <label for="id_status" class="form-label fw-bold small text-uppercase" style="color: #3d342e; letter-spacing: 0.5px;">
                                Estado
                            </label>
                            <select name="estado" id="estado" class="form-select rounded-3 py-2" required>
                                <option value="Óptimo" selected>Óptimo</option>
                                <option value="Próximo a Caducar">Próximo a Caducar</option>
                                <option value="Por Resurtir">Por Resurtir</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-end gap-3 border-top pt-4">
                            <a href="{{ route('insumos.index') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-bold text-decoration-none transition-all"
                               style="border-color: #6c757d; color: #6c757d;">
                                Cancelar
                            </a>
                            <button type="submit" class="btn text-white rounded-pill px-4 py-2 fw-bold shadow-sm"
                                    style="background-color: #3d342e; transition: all 0.2s;">
                                Guardar en Inventario
                            </button>
                        </div>

                    </form>
                </div>

            </div>

        </div>
    </div>

</div>

<style>
    .form-control:focus, .form-select:focus {
        border-color: #bda286 !important;
        box-shadow: 0 0 0 0.25rem rgba(189, 162, 134, 0.25) !important;
    }
</style>
@endsection
