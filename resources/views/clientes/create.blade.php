@extends('layouts.panaderia')

@section('content')
<div class="container-fluid py-4 min-vh-100" style="background-color: #fdfbf7;">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">

            <div class="mb-3">
                <a href="{{ route('clientes.index') }}" class="text-decoration-none fw-bold small" style="color: #bda286;">
                    ← Volver al Listado
                </a>
            </div>

            <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
                <div class="mb-4 border-bottom pb-2" style="border-color: #efe3d0 !important;">
                    <h3 class="fw-bold m-0" style="font-family: 'Playfair Display', serif; color: #3d342e;">
                        👤 Nuevo Cliente Frecuente
                    </h3>
                    <p class="text-muted small mb-1">Registra los datos de contacto para el programa de recompensas</p>
                </div>

                <form method="POST" action="{{ route('clientes.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase" style="color: #3d342e; letter-spacing: 0.5px;">
                            Nombre Completo
                        </label>
                        <input type="text" name="nombre" class="form-control rounded-3 py-2" required
                               style="border-color: #efe3d0; color: #3d342e;" placeholder="Ej. Juan Pérez">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-uppercase" style="color: #3d342e; letter-spacing: 0.5px;">
                                Número Telefónico
                            </label>
                            <input type="text" name="telefono" class="form-control rounded-3 py-2" required
                                   style="border-color: #efe3d0; color: #3d342e;"
                                   placeholder="5512345678"
                                   maxlength="10"
                                   pattern="\d{10}"
                                   title="El número telefónico debe tener exactamente 10 dígitos numéricos"
                                   oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                   value="{{ isset($cliente) ? old('telefono', $cliente->telefono) : old('telefono') }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small text-uppercase" style="color: #3d342e; letter-spacing: 0.5px;">
                                Compras Iniciales
                            </label>
                            <input type="number" name="compras_frecuentes" class="form-control rounded-3 py-2"
                                   value="1" min="0" required style="border-color: #efe3d0; color: #3d342e;">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase" style="color: #3d342e; letter-spacing: 0.5px;">
                            Fecha de Nacimiento
                        </label>
                        <input type="date" name="fecha_nacimiento" class="form-control rounded-3 py-2" required
                               style="border-color: #efe3d0; color: #3d342e;">
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small text-uppercase" style="color: #3d342e; letter-spacing: 0.5px;">
                            Dirección Completa
                        </label>
                        <textarea name="direccion" class="form-control rounded-3 py-2" rows="3" required
                                  style="border-color: #efe3d0; color: #3d342e;" placeholder="Calle, Número, Colonia..."></textarea>
                    </div>

                    <button type="submit" class="btn text-white rounded-pill w-100 py-2 fw-bold shadow-sm"
                            style="background-color: #3d342e; font-size: 1.05rem;">
                        Guardar Cliente Premium
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
