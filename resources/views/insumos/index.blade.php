@extends('layouts.panaderia')

@section('content')
<div class="container-fluid py-4 min-vh-100" style="background-color: #fdfbf7;">

    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
        <div>
            <h2 class="fw-bold display-6 mb-1 text-dark" style="font-family: 'Playfair Display', serif; color: #3d342e !important;">
                📦 Control de Inventario
            </h2>
            <p class="text-secondary mb-0">Gestión de materia prima y productos. Recuerda que el abastecimiento foráneo se realiza cada dos semanas.</p>
        </div>
        <div>
            <a href="{{ route('insumos.create') }}" class="btn text-white rounded-pill fw-bold px-4 py-2 shadow-sm" style="background-color: #3d342e;">
                + Agregar Insumo
            </a>
        </div>
    </div>

    <div class="p-3 rounded-4 mb-4" style="background-color: #faf4eb; border: 1px solid #efe3d0;">
        <p class="mb-0 font-cuerpo" style="color: #635951;">
            <span class="fw-bold" style="color: #3d342e;">Nota de Logística:</span> Capacidad de los 2 refrigeradores al 75%. Espacio suficiente para la próxima entrega de postres y lácteos.
        </p>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm mb-4" role="alert" style="background-color: #e2f0d9; color: #385723;">
        <strong>¡Inventario Actualizado!</strong> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 text-center">
                <thead class="text-white small fw-bold text-uppercase" style="background-color: #3d342e;">
                <tr>
                    <th class="py-3">ID</th>
                    <th class="py-3 text-start">Insumo / Producto</th>
                    <th class="py-3">Cantidad Disponible</th>
                    <th class="py-3">Fecha de Entrada</th>
                    <th class="py-3">Fecha de Caducidad</th>
                    <th class="py-3">Estado</th>
                    <th class="py-3">Acciones</th> </tr>
                </thead>
                <tbody class="border-top-0">
                @forelse($insumos as $insumo)
                <tr>
                    <td class="fw-bold text-secondary">{{ $insumo->id }}</td>

                    <td class="text-start fw-semibold text-capitalize" style="color: #3d342e;">
                        {{ $insumo->nombre }}
                    </td>

                    <td class="text-secondary">{{ $insumo->cantidad }}</td>

                    <td>{{ $insumo->fecha_entrada }}</td>

                    <td>{{ $insumo->fecha_caducidad }}</td>

                    <td>
                        @if($insumo->estado == 'Óptimo' || $insumo->estado == 'optimo')
                        <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background-color: #e2f0d9; color: #385723;">
                                        Óptimo
                                    </span>
                        @elseif($insumo->estado == 'Próximo a Caducar' || $insumo->estado == 'proximo a caducar')
                        <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background-color: #fce8e6; color: #a83232;">
                                        Próximo a Caducar
                                    </span>
                        @else
                        <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background-color: #f5ebd9; color: #8c7355;">
                                        {{ $insumo->estado }}
                                    </span>
                        @endif
                    </td>

                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            <button type="button" class="btn btn-sm rounded-pill px-3 fw-bold border"
                                    data-bs-toggle="modal" data-bs-target="#modalEstado{{ $insumo->id }}"
                                    style="background-color: #f5ebd9; border-color: #efe3d0; color: #8c7355; transition: all 0.2s;"
                                    onmouseover="this.style.backgroundColor='#e6dcd0'"
                                    onmouseout="this.style.backgroundColor='#f5ebd9'">
                                ⚡ Estado
                            </button>

                            <a href="{{ route('insumos.edit', $insumo->id) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-bold">
                                Editar
                            </a>
                        </div>
                    </td>
                </tr>

                <div class="modal fade" id="modalEstado{{ $insumo->id }}" tabindex="-1" aria-labelledby="modalEstadoLabel{{ $insumo->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 rounded-4 shadow">
                            <div class="modal-header text-white border-0 py-3" style="background-color: #3d342e;">
                                <h5 class="modal-title fw-bold" id="modalEstadoLabel{{ $insumo->id }}" style="font-family: 'Playfair Display', serif;">
                                    Modificar Estado: {{ $insumo->nombre }}
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="{{ route('insumos.update', $insumo->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <input type="hidden" name="nombre" value="{{ $insumo->nombre }}">
                                <input type="hidden" name="cantidad" value="{{ $insumo->cantidad }}">
                                <input type="hidden" name="fecha_entrada" value="{{ $insumo->fecha_entrada }}">
                                <input type="hidden" name="fecha_caducidad" value="{{ $insumo->fecha_caducidad }}">

                                <div class="modal-body p-4 text-start">
                                    <label for="estado" class="form-label fw-bold text-uppercase small text-secondary mb-2" style="letter-spacing: 0.5px;">
                                        Selecciona la condición actual:
                                    </label>
                                    <select name="estado" class="form-select rounded-3 py-2 border-secondary-subtle" required style="color: #3d342e;">
                                        <option value="Óptimo" {{ $insumo->estado == 'Óptimo' || $insumo->estado == 'optimo' ? 'selected' : '' }}>Óptimo</option>
                                        <option value="Próximo a Caducar" {{ $insumo->estado == 'Próximo a Caducar' || $insumo->estado == 'proximo a caducar' ? 'selected' : '' }}>Próximo a Caducar</option>
                                        <option value="Por Resurtir" {{ $insumo->estado == 'Por Resurtir' || $insumo->estado == 'por resurtir' ? 'selected' : '' }}>Por Resurtir</option>
                                    </select>
                                </div>
                                <div class="modal-footer border-0 bg-light rounded-bottom-4 py-2">
                                    <button type="button" class="btn btn-sm btn-secondary rounded-pill px-3 fw-bold" data-bs-dismiss="modal">Cancelar</button>
                                    <button type="submit" class="btn btn-sm text-white rounded-pill px-4 fw-bold" style="background-color: #3d342e;">Actualizar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <tr>
                    <td colspan="7" class="py-4 text-muted fw-semibold">
                        📦 No hay insumos registrados en el inventario.
                    </td>
                </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
