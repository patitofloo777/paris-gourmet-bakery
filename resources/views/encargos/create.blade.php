@extends('layouts.panaderia')

@section('content')
<div class="container-fluid py-4 min-vh-100" style="background-color: #fdfbf7;">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h2 class="fw-bold display-6 border-bottom pb-2 text-dark" style="font-family: 'Playfair Display', serif; color: #3d342e !important;">📝 Registrar Encargo</h2>
            
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mt-4">
                <form action="{{ route('encargos.store') }}" method="POST">
                    @csrf
                    
                    <h5 class="fw-bold text-uppercase mb-3" style="color: #bda286;">1. Datos del Cliente</h5>
                    <div class="row mb-4">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold text-secondary">Tipo de Cliente</label>
                            <select name="cliente_id" id="select_cliente" class="form-select border-secondary-subtle py-2" onchange="toggleCliente()">
                                <option value="">Público General</option>
                                @foreach($clientes as $cliente)
                                    <option value="{{ $cliente->id }}">⭐ {{ $cliente->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-4" id="div_cliente_casual">
                            <label class="form-label fw-semibold text-secondary">Nombre de la persona</label>
                            <input type="text" name="nombre_cliente_casual" id="input_cliente_casual" class="form-control border-secondary-subtle py-2" placeholder="Ej. Mariana López">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-secondary">Teléfono</label>
                            <input type="text" name="telefono_contacto" class="form-control border-secondary-subtle py-2" placeholder="Ej. 722 123 4567">
                        </div>
                    </div>

                    <h5 class="fw-bold text-uppercase mb-3 border-top pt-4" style="color: #bda286;">2. Detalles del Producto</h5>
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label fw-semibold text-secondary">¿Qué producto encargó?</label>
                            <input type="text" name="producto" class="form-control border-secondary-subtle py-2" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold text-secondary">Cantidad</label>
                            <input type="number" name="cantidad" class="form-control border-secondary-subtle py-2" value="1" min="1" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary">Instrucciones Especiales</label>
                        <textarea name="descripcion_detallada" class="form-control border-secondary-subtle" rows="2"></textarea>
                    </div>

                    <h5 class="fw-bold text-uppercase mb-4 border-top pt-4" style="color: #bda286;">3. Entrega y Cobro</h5>
                    
                    <div class="row mb-4">
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold text-secondary">Fecha y Hora de Entrega</label>
                            <input type="datetime-local" name="fecha_entrega" class="form-control border-secondary-subtle py-2" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold text-secondary">Precio Total ($)</label>
                            <input type="number" step="0.01" name="total" class="form-control border-secondary-subtle py-2" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold text-secondary">Anticipo Dejado ($)</label>
                            <input type="number" step="0.01" name="anticipo" class="form-control border-secondary-subtle py-2" value="0.00" required>
                        </div>
                    </div>
                    
                    <div class="mb-5">
                        <label class="form-label fw-semibold text-secondary">Descuento Aplicable (Opcional)</label>
                        <select name="cupon_descuento" class="form-select border-secondary-subtle py-2">
                            <option value="">Ninguno (Precio Regular)</option>
                            <option value="Amigos y Familiares (15%)">Amigos y Familiares (15%)</option>
                            <option value="Empleados (10%)">Empleados (10%)</option>
                            <option value="Recomendados (7%)">Recomendados (7%)</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-end gap-3 mt-5 border-top pt-4">
                        <a href="{{ route('encargos.index') }}" class="btn btn-light text-muted fw-bold rounded-pill px-4 py-2">Cancelar</a>
                        <button type="submit" class="btn text-white fw-bold rounded-pill px-4 py-2" style="background-color: #3d342e;">💾 Guardar Encargo</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleCliente() {
        let select = document.getElementById('select_cliente');
        let divCasual = document.getElementById('div_cliente_casual');
        let inputCasual = document.getElementById('input_cliente_casual');

        if (select.value === "") {
            divCasual.classList.remove('d-none');
            inputCasual.setAttribute('required', 'required');
        } else {
            divCasual.classList.add('d-none');
            inputCasual.removeAttribute('required');
            inputCasual.value = '';
        }
    }
    document.addEventListener("DOMContentLoaded", toggleCliente);
</script>
@endsection