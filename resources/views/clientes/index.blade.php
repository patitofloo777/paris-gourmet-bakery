@extends('layouts.panaderia')

@section('content')
<div class="container-fluid py-4 min-vh-100" style="background-color: #fdfbf7;">

    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
        <div>
            <h2 class="fw-bold display-6 mb-1 text-dark" style="font-family: 'Playfair Display', serif; color: #3d342e !important;">
                👤 Clientes Frecuentes
            </h2>
            <p class="text-secondary mb-0">Programa de lealtad y registro de comensales exclusivos de Paris Gourmet.</p>
        </div>
        <div>
            <a href="{{ route('clientes.create') }}" class="btn text-white rounded-pill fw-bold px-4 py-2 shadow-sm" style="background-color: #3d342e;">
                + Registrar Cliente
            </a>
        </div>
    </div>

    {{-- SweetAlert2 CDN incluido antes de evaluar las sesiones --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Alerta de éxito elegante con SweetAlert2 --}}
    @if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                title: '¡Excelente!',
                text: "{{ session('success') }}",
                icon: 'success',
                confirmButtonColor: '#3d342e',
                timer: 3000
            });
        });
    </script>
    @endif

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #fdfbf7;">
                <tr>
                    <th class="px-4 py-3 text-secondary small text-uppercase">ID</th>
                    <th class="py-3 text-secondary small text-uppercase">Nombre Completo</th>
                    <th class="py-3 text-secondary small text-uppercase">Teléfono</th>
                    <th class="py-3 text-secondary small text-uppercase text-center">Compras Realizadas</th>
                    <th class="py-3 text-secondary small text-uppercase text-center">Fecha de Nacimiento</th>
                    <th class="py-3 text-secondary small text-uppercase">Dirección</th>
                    {{-- 🟢 Cambiamos 'text-end px-4' por 'text-center' para centrar el título del encabezado --}}
                    <th class="py-3 text-secondary small text-uppercase text-center">Acciones</th>
                </tr>
                </thead>
                <tbody>
                @foreach($clientes as $cliente)
                <tr>
                    <td class="px-4 fw-bold" style="color: #3d342e;">{{ $cliente->id }}</td>
                    <td>{{ $cliente->nombre }}</td>
                    <td>{{ $cliente->telefono }}</td>
                    <td class="text-center">
            <span class="badge rounded-pill px-3 py-2" style="background-color: #efe3d0; color: #3d342e;">
                ☕ {{ $cliente->compras_frecuentes }} visitas
            </span>
                    </td>
                    <td class="text-center">{{ $cliente->fecha_nacimiento }}</td>
                    <td class="text-truncate" style="max-width: 200px;">{{ $cliente->direccion }}</td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-2">

                            <a href="{{ route('clientes.edit', $cliente->id) }}" class="btn btn-sm text-white fw-bold px-3 rounded-pill" style="background-color: #bda286; font-size: 0.85rem;">
                                ✏️ Editar
                            </a>

                            <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST" class="d-inline form-eliminar">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm text-white fw-bold px-3 rounded-pill" style="background-color: #9e473a; font-size: 0.85rem; border: none;">
                                    🗑️ Eliminar
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Script de control para la confirmación de eliminación --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const formularios = document.querySelectorAll('.form-eliminar');

        formularios.forEach(formulario => {
            formulario.addEventListener('submit', function (e) {
                e.preventDefault(); // Detiene el envío inmediato del formulario

                Swal.fire({
                    title: '¿Estás seguro?',
                    text: "Esta acción eliminará al cliente permanentemente.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3d342e', // Tono oscuro París Gourmet
                    cancelButtonColor: '#c94a4a',  // Tono rojo de advertencia
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        formulario.submit(); // Envía el formulario si se confirma
                    }
                });
            });
        });
    });
</script>
@endsection
