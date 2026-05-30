
@extends('layouts.panaderia')

@section('content')
<div class="container-fluid py-4 min-vh-100" style="background-color: #fdfbf7;">

    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">

            <div class="mb-3">
                <a href="{{ route('insumos.index') }}" class="text-decoration-none fw-bold small" style="color: #bda286;">
    ← Volver al Inventario
</a>
            </div>

            <div class="card border-0 shadow-sm rounded-4 bg-white p-4">

                <div class="mb-4 border-bottom pb-2" style="border-color: #efe3d0 !important;">
                    <h3 class="fw-bold m-0" style="font-family: 'Playfair Display', serif; color: #3d342e;">
    📝 Editar Insumo
</h3>
                    <p class="text-muted small mb-1">Modifica los parámetros técnicos del lote de materia prima</p>
                </div>

                <div class="card-body p-0">
                    <form method="POST" action="{{ route('insumos.update', $insumo->id) }}">
    @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nombre" class="form-label fw-bold small text-uppercase" style="color: #3d342e; letter-spacing: 0.5px;">
    Insumo / Producto
                            </label>
                            <input type="text" name="nombre" id="nombre"
                                   class="form-control rounded-3 py-2 @error('nombre') is-invalid @enderror"
                                   value="{{ old('nombre', $insumo->nombre) }}" required
                                   style="border-color: #efe3d0; color: #3d342e;">
                        </div>

                        <div class="mb-3">
                            <label for="cantidad" class="form-label fw-bold small text-uppercase" style="color: #3d342e; letter-spacing: 0.5px;">
    Cantidad Disponible
</label>
                            <input type="text" name="cantidad" id="cantidad"
                                   class="form-control rounded-3 py-2"
                                   value="{{ old('cantidad', $insumo->cantidad) }}" required
                                   style="border-color: #efe3d0; color: #3d342e;">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="fecha_entrada" class="form-label fw-bold small text-uppercase" style="color: #3d342e; letter-spacing: 0.5px;">
    Fecha de Entrada
</label>
                                <input type="date" name="fecha_entrada" id="fecha_entrada"
                                       class="form-control rounded-3 py-2"
                                       value="{{ old('fecha_entrada', $insumo->fecha_entrada) }}" required
                                       style="border-color: #efe3d0; color: #3d342e;">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="fecha_caducidad" class="form-label fw-bold small text-uppercase" style="color: #3d342e; letter-spacing: 0.5px;">
    Fecha de Caducidad
</label>
                                <input type="date" name="fecha_caducidad" id="fecha_caducidad"
                                       class="form-control rounded-3 py-2"
                                       value="{{ old('fecha_caducidad', $insumo->fecha_caducidad) }}" required
                                       style="border-color: #efe3d0; color: #3d342e;">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="estado" class="form-label fw-bold small text-uppercase" style="color: #3d342e; letter-spacing: 0.5px;">
    Estado del Insumo
</label>
                            <select name="estado" id="estado" class="form-select rounded-3 py-2" required
                                    style="border-color: #efe3d0; color: #3d342e;">
                                <option value="Óptimo" {{ $insumo->estado == 'Óptimo' ? 'selected' : '' }}>Óptimo</option>
                                <option value="Próximo a Caducar" {{ $insumo->estado == 'Próximo a Caducar' ? 'selected' : '' }}>Próximo a Caducar</option>
                                <option value="Por Resurtir" {{ $insumo->estado == 'Por Resurtir' ? 'selected' : '' }}>Por Resurtir</option>
                            </select>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn text-white rounded-pill w-100 py-2 fw-bold shadow-sm"
                                    style="background-color: #3d342e; font-size: 1.05rem;">
                                        Guardar Cambios
</button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection
