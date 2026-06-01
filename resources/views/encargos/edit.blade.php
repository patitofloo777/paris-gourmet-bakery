@extends('layouts.panaderia')

@section('content')
<div class="container-fluid py-4 min-vh-100" style="background-color: #fdfbf7;">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h2 class="fw-bold display-6 border-bottom pb-2 text-dark" style="font-family: 'Playfair Display', serif; color: #3d342e !important;">✏️ Editar Encargo</h2>
            
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4 mt-4">
                <form action="{{ route('encargos.update', $encargo->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold text-uppercase" style="color: #bda286;">Estado del Pedido</label>
                        <select name="estado" class="form-select border-secondary-subtle fw-bold py-2">
                            <option value="Pendiente" {{ $encargo->estado == 'Pendiente' ? 'selected' : '' }}>⏳ Pendiente</option>
                            <option value="Entregado" {{ $encargo->estado == 'Entregado' ? 'selected' : '' }}>✅ Entregado</option>
                            <option value="Cancelado" {{ $encargo->estado == 'Cancelado' ? 'selected' : '' }}>❌ Cancelado</option>
                        </select>
                    </div>

                    <h5 class="fw-bold text-uppercase mb-3 border-top pt-4" style="color: #bda286;">1. Datos del Cliente</h5>
                    <div class="row mb-4">
                        <div class="col-md-7">
                            <label class="form-label fw-semibold text-secondary">Selecciona al Cliente</label>
                            <select name="cliente_id" class="form-select border-secondary-subtle py-2" required>
                                @foreach($clientes as $cliente)
                                    <option value="{{ $cliente->id }}" {{ $encargo->cliente_id == $cliente->id ? 'selected' : '' }}>{{ $cliente->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-semibold text-secondary">Teléfono (Contacto del pedido)</label>
                            <input type="text" name="telefono_contacto" value="{{ $encargo->telefono_contacto }}" class="form-control border-secondary-subtle py-2">
                        </div>
                    </div>

                    <h5 class="fw-bold text-uppercase mb-3 border-top pt-4" style="color: #bda286;">2. Detalles del Producto</h5>
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label fw-semibold text-secondary">¿Qué producto encargó?</label>
                            <input type="text" name="producto" value="{{ $encargo->producto }}" class="form-control border-secondary-subtle py-2" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-semibold text-secondary">Cantidad</label>
                            <input type="number" name="cantidad" value="{{ $encargo->cantidad }}" class="form-control border-secondary-subtle py-2" min="1" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary">Instrucciones Especiales</label>
                        <textarea name="descripcion_detallada" class="form-control border-secondary-subtle" rows="2">{{ $encargo->descripcion_detallada }}</textarea>
                    </div>

                    <h5 class="fw-bold text-uppercase mb-3 border-top pt-4" style="color: #bda286;">3. Entrega y Cobro</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold text-secondary">Fecha y Hora de Entrega</label>
                            <input type="datetime-local" name="fecha_entrega" value="{{ \Carbon\Carbon::parse($encargo->fecha_entrega)->format('Y-m-d\TH:i') }}" class="form-control border-secondary-subtle py-2" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold text-secondary">Tipo de Descuento</label>
                            <select name="cupon_descuento" class="form-select border-secondary-subtle py-2">
                                <option value="" {{ $encargo->cupon_descuento == '' ? 'selected' : '' }}>Ninguno (Precio Regular)</option>
                                <option value="Amigos y Familiares (15%)" {{ $encargo->cupon_descuento == 'Amigos y Familiares (15%)' ? 'selected' : '' }}>Amigos y Familiares (15%)</option>
                                <option value="Empleados (10%)" {{ $encargo->cupon_descuento == 'Empleados (10%)' ? 'selected' : '' }}>Empleados (10%)</option>
                                <option value="Recomendados (7%)" {{ $encargo->cupon_descuento == 'Recomendados (7%)' ? 'selected' : '' }}>Recomendados (7%)</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold text-secondary">Precio Total Final ($)</label>
                            <input type="number" step="0.01" name="total" value="{{ $encargo->total }}" class="form-control border-secondary-subtle py-2" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold text-secondary">Anticipo Dejado ($)</label>
                            <input type="number" step="0.01" name="anticipo" value="{{ $encargo->anticipo }}" class="form-control border-secondary-subtle py-2" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('encargos.index') }}" class="btn btn-light text-muted fw-bold rounded-pill px-4 py-2">Cancelar</a>
                        <button type="submit" class="btn text-white fw-bold rounded-pill px-4 py-2" style="background-color: #3d342e;">Actualizar Encargo</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection