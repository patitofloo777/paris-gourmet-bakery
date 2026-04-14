@extends('layouts.panaderia')

@section('content')
    <div class="container mt-4 mb-5">
        <div class="row mb-4">
            <div class="col">
                <h2 class="fw-bold display-6 border-bottom pb-2">🛒 Punto de Venta</h2>
                <p class="text-secondary mt-2 mb-0">Sistema dinámico con cálculo de IVA (16%)</p>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8 mb-4">
                <div class="card shadow-sm border-0 bg-light h-100">
                    <div class="card-header bg-dark text-white fw-bold">
                        TICKET ACTUAL
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 text-center">
                                <thead class="table-secondary">
                                    <tr>
                                        <th scope="col">Cód.</th>
                                        <th scope="col">Descripción</th>
                                        <th scope="col">Precio Venta</th>
                                        <th scope="col">Cant.</th>
                                        <th scope="col">Importe</th>
                                        <th scope="col">Acción</th>
                                    </tr>
                                </thead>
                                <tbody id="tabla-ticket">
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-white text-end py-3">
                        <h6 class="text-secondary mb-1">Subtotal: <span id="lbl-subtotal" class="fw-bold text-dark">$0.00</span></h6>
                        <h6 class="text-secondary mb-2">IVA (16%): <span id="lbl-iva" class="fw-bold text-dark">$0.00</span></h6>
                        <h4 class="fw-bold mb-0 border-top pt-2">Total: <span class="text-success" id="lbl-total">$0.00</span></h4>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h5 class="fw-bold border-bottom pb-2 mb-3">Cobro</h5>

                        <div class="d-grid gap-2 mb-4">
                            <a href="/menu" class="btn btn-outline-warning text-dark fw-bold">+ Ir al Menú a agregar productos</a>
                        </div>

                        <div class="mb-3 text-secondary border-top pt-3">
                            <div class="d-flex justify-content-between">
                                <span>A Pagar:</span>
                                <span class="fw-bold text-dark" id="lbl-cobro-total">$0.00</span>
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                            <button class="btn btn-success btn-lg fw-bold shadow-sm" onclick="cobrarTicket()">💰 Cobrar Ticket</button>
                        </div>
                        <div class="d-grid mt-2">
                            <button class="btn btn-outline-danger btn-sm shadow-sm" onclick="vaciarTicket()">🗑 Vaciar Ticket</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
    // Se ejecuta al cargar la página
    document.addEventListener("DOMContentLoaded", () => {
        renderizarTicket();
    });

    function obtenerCarrito() {
        return JSON.parse(localStorage.getItem('carritoParisGourmet')) || [];
    }

    function guardarCarrito(carrito) {
        localStorage.setItem('carritoParisGourmet', JSON.stringify(carrito));
    }

    function renderizarTicket() {
        let carrito = obtenerCarrito();
        let tbody = document.getElementById('tabla-ticket');
        tbody.innerHTML = ''; // Limpiamos la tabla

        let subtotal = 0;

        if(carrito.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-muted py-4">El ticket está vacío. Agrega productos desde el Menú.</td></tr>';
        } else {
            carrito.forEach((item, index) => {
                let importe = item.precio * item.cantidad;
                subtotal += importe;

                tbody.innerHTML += `
                    <tr>
                        <th scope="row">${item.id}</th>
                        <td class="text-start">${item.nombre}</td>
                        <td>$${item.precio.toFixed(2)}</td>
                        <td class="d-flex justify-content-center">
                            <input type="number" class="form-control form-control-sm text-center"
                                   value="${item.cantidad}" min="1" style="width: 65px;"
                                   onchange="actualizarCantidad(${index}, this.value)">
                        </td>
                        <td class="fw-bold">$${importe.toFixed(2)}</td>
                        <td>
                            <button class="btn btn-sm btn-outline-danger" onclick="eliminarDelTicket(${index})">X</button>
                        </td>
                    </tr>
                `;
            });
        }

        // Cálculos matemáticos
        let iva = subtotal * 0.16;
        let total = subtotal + iva;

        // Actualizar textos en la pantalla
        document.getElementById('lbl-subtotal').innerText = '$' + subtotal.toFixed(2);
        document.getElementById('lbl-iva').innerText = '$' + iva.toFixed(2);
        document.getElementById('lbl-total').innerText = '$' + total.toFixed(2);
        document.getElementById('lbl-cobro-total').innerText = '$' + total.toFixed(2);
    }

    function actualizarCantidad(index, nuevaCantidad) {
        let carrito = obtenerCarrito();
        nuevaCantidad = parseInt(nuevaCantidad);
        if(nuevaCantidad > 0) {
            carrito[index].cantidad = nuevaCantidad;
            guardarCarrito(carrito);
            renderizarTicket(); // Recalcula todo instantáneamente
        }
    }

    function eliminarDelTicket(index) {
        let carrito = obtenerCarrito();
        carrito.splice(index, 1); // Borra el elemento de la lista
        guardarCarrito(carrito);
        renderizarTicket();
    }

    function vaciarTicket() {
        if(confirm("¿Estás seguro de vaciar el ticket?")) {
            localStorage.removeItem('carritoParisGourmet');
            renderizarTicket();
        }
    }

    function cobrarTicket() {
        let carrito = obtenerCarrito();
        if(carrito.length === 0) {
            alert("El ticket está vacío.");
            return;
        }
        alert("¡Cobro realizado con éxito! Registrando en el sistema...");
        localStorage.removeItem('carritoParisGourmet'); // Limpia tras cobrar
        renderizarTicket();
    }
</script>
@endsection
