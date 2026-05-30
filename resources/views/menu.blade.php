@extends('layouts.panaderia')

@section('content')
<div class="container-fluid py-4 min-vh-100" style="background-color: #fdfbf7;">
    <div class="row">
        <div class="col-12">

            <div class="text-center mb-5">
                <h1 class="display-4 fw-bold text-dark" style="font-family: 'Playfair Display', serif; color: #3d342e !important;">Menú Paris Gourmet</h1>
                <p class="text-secondary fs-5 fw-light">Calidad artesanal en cada pieza</p>
                <div class="mx-auto mt-3 rounded-pill" style="width: 60px; height: 5px; background-color: #bda286;"></div>
            </div>

            <ul class="nav nav-pills justify-content-center gap-3 mb-5" id="pills-tab" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active rounded-pill px-4 fw-bold shadow-sm border border-0 text-white"
                            id="pills-todo-tab" data-bs-toggle="pill" data-bs-target="#pills-todo" type="button"
                            style="background-color: #3d342e;">
                        Todo
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link rounded-pill px-4 fw-bold shadow-sm border text-secondary bg-white"
                            id="pills-pan-tab" data-bs-toggle="pill" data-bs-target="#pills-pan" type="button">
                        Pan Tradicional
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link rounded-pill px-4 fw-bold shadow-sm border text-secondary bg-white"
                            id="pills-reposteria-tab" data-bs-toggle="pill" data-bs-target="#pills-reposteria" type="button">
                        Repostería
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link rounded-pill px-4 fw-bold shadow-sm border text-secondary bg-white"
                            id="pills-bebidas-tab" data-bs-toggle="pill" data-bs-target="#pills-bebidas" type="button">
                        Bebidas
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="pills-todo" role="tabpanel">
                    <div class="row g-4">
                        @foreach($productos as $p)
                        @include('partials.menu_item', ['producto' => $p])
                        @endforeach
                    </div>
                </div>

                <div class="tab-pane fade" id="pills-pan" role="tabpanel">
                    <div class="row g-4">
                        @foreach($productos->where('categoria', 'pan') as $p)
                        @include('partials.menu_item', ['producto' => $p])
                        @endforeach
                    </div>
                </div>

                <div class="tab-pane fade" id="pills-reposteria" role="tabpanel">
                    <div class="row g-4">
                        @foreach($productos->where('categoria', 'reposteria') as $p)
                        @include('partials.menu_item', ['producto' => $p])
                        @endforeach
                    </div>
                </div>

                <div class="tab-pane fade" id="pills-bebidas" role="tabpanel">
                    <div class="row g-4">
                        @foreach($productos->where('categoria', 'bebidas') as $p)
                        @include('partials.menu_item', ['producto' => $p])
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="position-fixed bottom-0 end-0 m-4" style="z-index: 1050;">
    <button class="btn btn-lg rounded-pill shadow-lg px-4 py-3 text-white fw-bold border border-2 border-white"
            data-bs-toggle="modal" data-bs-target="#modalTicket"
            style="background-color: #241e1a; letter-spacing: 0.5px; transition: all 0.3s ease;"
            onmouseover="this.style.backgroundColor='#3d342e'; this.style.transform='scale(1.05)';"
            onmouseout="this.style.backgroundColor='#241e1a'; this.style.transform='scale(1)';"
            type="button">
        <i class="bi bi-cart-fill me-2"></i> Ver Pedido
        <span id="ticket-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none">
            0
        </span>
    </button>
</div>

<div class="modal fade" id="modalTicket" tabindex="-1" aria-labelledby="modalTicketLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 text-white rounded-top-4" style="background-color: #3d342e;">
                <h5 class="modal-title fw-bold" id="modalTicketLabel" style="font-family: 'Playfair Display', serif;">Mi Pedido - Paris Gourmet</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="cuerpo-ticket">
                <p class="text-center text-muted">No hay productos en el pedido.</p>
            </div>
            <div class="modal-footer border-0 d-flex flex-column align-items-stretch">
                <div class="d-flex justify-content-between mb-2 px-2">
                    <span class="fw-bold fs-5 text-dark" style="font-family: 'Playfair Display', serif;">Total estimado:</span>
                    <span class="fw-bold fs-5 text-success" id="total-ticket">$0.00</span>
                </div>
                <div class="d-grid gap-2">
                    <button type="button" class="btn fw-bold rounded-pill text-white py-2 shadow-sm" style="background-color: #bda286;" onclick="enviarAPuntoVenta()">
                        Mandar a Caja (POS)
                    </button>
                    <button type="button" class="btn btn-light text-danger fw-bold rounded-pill py-2" onclick="vaciarTicket()">Vaciar Carrito</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let ticket = [];

    function agregarAlTicket(nombre, precio) {
        const index = ticket.findIndex(item => item.nombre === nombre);
        if (index !== -1) {
            ticket[index].cantidad++;
        } else {
            ticket.push({ nombre: nombre, precio: precio, cantidad: 1 });
        }
        actualizarContador();
        actualizarVistaTicket();
    }

    function actualizarContador() {
        const totalProductos = ticket.reduce((acc, item) => acc + item.cantidad, 0);
        const badge = document.getElementById('ticket-count');
        if(badge) {
            badge.innerText = totalProductos;
            if(totalProductos > 0) {
                badge.classList.remove('d-none');
            } else {
                badge.classList.add('d-none');
            }
        }
    }

    function actualizarVistaTicket() {
        const cuerpo = document.getElementById('cuerpo-ticket');
        const totalDisplay = document.getElementById('total-ticket');
        let html = '';
        let total = 0;

        if (ticket.length === 0) {
            cuerpo.innerHTML = '<p class="text-center text-muted">No hay productos en el pedido.</p>';
            totalDisplay.innerText = '$0.00';
            return;
        }

        ticket.forEach((item) => {
            const subtotal = item.precio * item.cantidad;
            total += subtotal;
            html += `
                <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                    <div>
                        <h6 class="mb-0 fw-bold" style="color: #3d342e;">${item.nombre}</h6>
                        <small class="text-muted">${item.cantidad} x $${item.precio.toFixed(2)}</small>
                    </div>
                    <span class="fw-bold" style="color: #3d342e;">$${subtotal.toFixed(2)}</span>
                </div>`;
        });

        cuerpo.innerHTML = html;
        totalDisplay.innerText = `$${total.toFixed(2)}`;
    }

    function vaciarTicket() {
        if (ticket.length > 0) {
            Swal.fire({
                title: '¿Vaciar carrito?',
                text: "Se eliminarán todos los panes seleccionados.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3d342e',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, vaciar',
                cancelButtonText: 'No, mantener'
            }).then((result) => {
                if (result.isConfirmed) {
                    ticket = [];
                    actualizarContador();
                    actualizarVistaTicket();
                    const badge = document.getElementById('ticket-count');
                    if(badge) badge.classList.add('d-none');

                    const modalInstance = bootstrap.Modal.getInstance(document.getElementById('modalTicket'));
                    if(modalInstance) modalInstance.hide();
                }
            });
        }
    }

    function enviarAPuntoVenta() {
        if (ticket.length === 0) return;

        const subtotal = ticket.reduce((acc, item) => acc + (item.precio * item.cantidad), 0);
        const iva = subtotal * 0.16;
        const totalFinal = subtotal + iva;

        localStorage.setItem('ticket_pos', JSON.stringify({
            articulos: ticket,
            resumen: { subtotal: subtotal.toFixed(2), iva: iva.toFixed(2), total: totalFinal.toFixed(2) }
        }));

        Swal.fire({
            title: '¡Orden enviada a caja!',
            text: 'Redirigiendo al Punto de Venta para procesar el cobro...',
            icon: 'success',
            timer: 1300,
            showConfirmButton: false
        });

        setTimeout(() => {
            window.location.href = '/pos';
        }, 1300);
    }
</script>

<style>
    .nav-pills .nav-link:not(.active):hover {
        background-color: #f5ebd9 !important;
        color: #3d342e !important;
    }
</style>
@endsection
