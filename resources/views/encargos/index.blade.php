@extends('layouts.panaderia')

@section('content')
<div class="container-fluid py-4 min-vh-100" style="background-color: #fdfbf7;">

    <div class="row mb-4">
        <div class="col d-flex justify-content-between align-items-center">
            <div>
                <h2 class="fw-bold display-6 border-bottom pb-2 text-dark" style="font-family: 'Playfair Display', serif; color: #3d342e !important;">
                    📦 Gestión de Encargos
                </h2>
            </div>
            <a href="{{ route('encargos.create') }}" class="btn rounded-pill fw-bold shadow-sm py-2 px-4" style="background-color: #bda286; color: #ffffff !important;">
                + Nuevo Encargo
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
        <div class="card-header text-white py-3 fw-bold text-uppercase" style="background-color: #3d342e;">
            Listado de Pedidos Activos
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 text-center text-nowrap">
                    <thead class="small fw-bold text-uppercase" style="background-color: #f5ebd9;">
                        <tr>
                            <th class="py-3 text-start ps-4" style="color: #635951;">Cliente</th>
                            <th class="py-3 text-center" style="color: #635951;">Producto Encargado</th>
                            <th class="py-3" style="color: #635951;">Fecha Ingreso</th>
                            <th class="py-3 text-center" style="color: #635951;">Entrega Programada</th>
                            <th class="py-3" style="color: #635951;">Cupón</th>
                            <th class="py-3" style="color: #635951;">Subtotal (Sin IVA)</th>
                            <th class="py-3" style="color: #635951;">Total</th>
                            <th class="py-3 pe-4" style="color: #635951;">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($encargos as $encargo)
                            <tr style="border-bottom: transparent;">
                                <td class="text-start ps-4 fw-semibold border-bottom-0 pt-3" style="color: #3d342e;">
                                    👤 {{ $encargo->cliente->nombre ?? 'Público General' }}
                                </td>
                                
                                <td class="text-center border-bottom-0 pt-3">
                                    <span class="badge bg-secondary rounded-pill me-1">{{ $encargo->cantidad }}x</span> 
                                    {{ $encargo->producto }}
                                </td>
                                
                                <td class="text-muted small border-bottom-0 pt-3">
                                    {{ $encargo->created_at->format('d/m/Y') }}
                                </td>
                                
                                <td class="text-center fw-bold border-bottom-0 pt-3" style="color: #c14141;">
                                    {{ \Carbon\Carbon::parse($encargo->fecha_entrega)->format('d/m/Y \a \l\a\s H:i') }}
                                </td>
                                
                                <td class="border-bottom-0 pt-3">
                                    @if($encargo->cupon_descuento)
                                        <span class="badge rounded-pill" style="background-color: #3d342e;">{{ $encargo->cupon_descuento }}</span>
                                    @else
                                        <span class="text-muted small">N/A</span>
                                    @endif
                                </td>
                                
                                <td class="fw-semibold text-secondary border-bottom-0 pt-3">
                                    ${{ number_format($encargo->total / 1.16, 2) }}
                                </td>
                                <td class="fw-bold text-success border-bottom-0 pt-3">
                                    ${{ number_format($encargo->total, 2) }}
                                </td>
                                
                                <td class="pe-4 border-bottom-0 pt-3">
                                    @if($encargo->estado == 'Pendiente')
                                        <span class="badge rounded-pill fw-semibold px-3 py-2" style="background-color: #fcf4e8; color: #a17846; border: 1px solid #eaddcc;">⏳ Pendiente</span>
                                    @elseif($encargo->estado == 'Entregado')
                                        <span class="badge rounded-pill fw-semibold px-3 py-2" style="background-color: #eff6ee; color: #4e824c; border: 1px solid #d4ebd2;">✅ Entregado</span>
                                    @else
                                        <span class="badge rounded-pill fw-semibold px-3 py-2" style="background-color: #faecef; color: #a34e5a; border: 1px solid #f0ced4;">❌ Cancelado</span>
                                    @endif
                                </td>
                            </tr>
                            
                            <tr>
                                
                                <td colspan="8" class="text-center pb-3 pt-2">
                                    <div class="d-flex justify-content-center gap-5">
                                        
                                        <a href="{{ route('encargos.edit', $encargo->id) }}" class="btn rounded-pill text-white fw-bold shadow-sm px-4 py-1" style="background-color: #bda286; font-size: 0.85rem;">
                                            ✏️ Editar
                                        </a>
                                        
                                        <form action="{{ route('encargos.destroy', $encargo->id) }}" method="POST" class="m-0" onsubmit="confirmarEliminacion(event, this)">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn rounded-pill text-white fw-bold shadow-sm px-4 py-1" style="background-color: #9c4b40; font-size: 0.85rem;">
                                                🗑️ Eliminar
                                            </button>
                                        </form>
                                        
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-5 text-muted">
                                    <h5 class="fw-bold mb-1">No hay encargos pendientes</h5>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmarEliminacion(event, formulario) {
        event.preventDefault(); 
        
        Swal.fire({
            title: '¿Eliminar Encargo?',
            text: "Esta acción cancelará el pedido y no se podrá deshacer.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#9c4b40',
            cancelButtonColor: '#bda286',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Mantener'
        }).then((result) => {
            if (result.isConfirmed) {
                formulario.submit();
            }
        });
    }
</script>
@endsection