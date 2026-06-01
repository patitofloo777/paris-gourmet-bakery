@extends('layouts.panaderia')

@section('content')
<div class="container-fluid py-4 min-vh-100" style="background-color: #fdfbf7;">

    <div class="row mb-4">
        <div class="col">
            <h2 class="fw-bold display-6 border-bottom pb-2 text-dark" style="font-family: 'Playfair Display', serif; color: #3d342e !important;">
                🛒 Punto de Venta
            </h2>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                <div class="card-header text-white py-3 fw-bold text-uppercase" id="header-ticket" style="background-color: #3d342e;">
                    TICKET ACTUAL
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 text-center">
                            <thead class="small fw-bold text-uppercase" style="background-color: #f5ebd9;">
                            <tr>
                                <th class="py-3" style="color: #635951;">Cód.</th>
                                <th class="py-3 text-start" style="color: #635951;">Descripción</th>
                                <th class="py-3" style="color: #635951;">Precio</th>
                                <th class="py-3" style="color: #635951;">Cant.</th>
                                <th class="py-3" style="color: #635951;">Importe</th>
                                <th class="py-3" style="color: #635951;">Acción</th>
                            </tr>
                            </thead>
                            <tbody id="tabla-ticket">
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white p-4 border-top-0">
                    <div class="row justify-content-end text-end">
                        <div class="col-md-5">
                            <p class="mb-1 text-muted">Subtotal: <span id="lbl-subtotal" class="fw-bold text-dark">$0.00</span></p>
                            <p class="mb-1 text-muted">IVA (16%): <span id="lbl-iva" class="fw-bold text-dark">$0.00</span></p>
                            <h4 class="fw-bold border-top pt-2 mt-2" style="font-family: 'Playfair Display', serif; color: #3d342e;">
                                Total: <span class="text-success fw-bold" id="lbl-total">$0.00</span>
                            </h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <h5 class="fw-bold border-bottom pb-2 mb-4 text-dark" style="font-family: 'Playfair Display', serif; color: #3d342e !important;">
                    Finalizar Venta
                </h5>

                <div class="d-grid mb-4">
                    <a href="{{ route('menu.index') }}" class="btn text-dark rounded-pill fw-bold shadow-sm py-2" style="background-color: #bda286; color: #ffffff !important;">
                        + Menú de Productos
                    </a>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="form-label small fw-bold text-uppercase text-secondary m-0">TIPO DE VENTA</label>
                        <a href="{{ route('clientes.create') }}" class="small text-decoration-none fw-bold" style="color: #bda286;">+ Nuevo</a>
                    </div>
                    <select class="form-select rounded-pill border-secondary-subtle py-2" id="select-cliente-frecuente" style="font-size: 0.95rem; color: #3d342e;" onchange="evaluarTipoVenta(this.value)">
                        <option value="">Venta al Público General</option>
                        <option value="BUSCAR_CLIENTE">Cliente frecuente</option>
                    </select>
                </div>

                <div class="p-3 rounded-4 mb-4" style="background-color: #faf4eb; border: 1px solid #efe3d0;">
                    <p class="text-muted small fw-bold mb-1">TOTAL A PAGAR</p>
                    <h2 class="fw-bold mb-0" id="lbl-cobro-total" style="font-family: 'Playfair Display', serif; color: #3d342e;">$0.00</h2>
                </div>

                <div class="d-grid gap-2">
                    <button class="btn btn-lg rounded-pill fw-bold text-white shadow-sm" style="background-color: #3d342e;" onclick="cobrarTicket()">
                        💰 Cobrar ahora
                    </button>
                    <button class="btn btn-link text-danger text-decoration-none fw-bold mt-2" onclick="vaciarTicket()">
                        Vaciar Ticket
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTarjeta" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 text-white rounded-top-4" style="background-color: #3d342e;">
                <h5 class="modal-title fw-bold" style="font-family: 'Playfair Display', serif;">💳 Terminal de Pago Bancario</h5>
            </div>
            <div class="modal-body p-4 text-start">
                <div class="mb-4 p-3 rounded-3 text-center" style="background-color: #faf4eb; border: 1px solid #efe3d0;">
                    <span class="text-muted small text-uppercase fw-bold d-block mb-1">Monto Total a Retener:</span>
                    <span class="fs-2 fw-bold text-dark" id="tarjeta-monto-display">$0.00</span>
                </div>

                <form id="formTarjeta" onsubmit="procesarPagoTarjeta(event)">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase text-secondary">Banco Emisor</label>
                        <input type="text" class="form-control rounded-3 py-2 border-secondary-subtle" placeholder="Ej. BBVA, Santander" required id="card-banco">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase text-secondary">Número de Tarjeta</label>
                        <input type="text" class="form-control rounded-3 py-2 border-secondary-subtle" placeholder="XXXX XXXX XXXX XXXX" maxlength="19" required id="card-numero">
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-bold text-uppercase text-secondary">Mes Expiración</label>
                            <select class="form-select rounded-3 py-2 border-secondary-subtle" required id="card-mes">
                                @for($i=1; $i<=12; $i++)
                                <option value="{{ sprintf('%02d', $i) }}">{{ sprintf('%02d', $i) }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label small fw-bold text-uppercase text-secondary">Año Expiración</label>
                            <select class="form-select rounded-3 py-2 border-secondary-subtle" required id="card-anio">
                                @for($i=2026; $i<=2035; $i++)
                                <option value="{{ $i }}">{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn text-white rounded-pill fw-bold py-2 shadow-sm" style="background-color: #3d342e;">Validar y Cobrar</button>
                        <button type="button" class="btn btn-light text-muted rounded-pill fw-bold py-2" data-bs-dismiss="modal">Cancelar Pago</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    let totalMontoVenta = 0;
    let clienteAsociadoId = null;
    let clienteAsociadoNombre = "Público General";

    const nombreVendedor = "{{ Auth::user()->name ?? 'Cajero Administrador' }}";
    const direccionPanaderia = "Tulipanes #39, Rincon Villa del Valle, Valle de Bravo, Estado de México";

    document.addEventListener("DOMContentLoaded", () => {
        renderizarTicket();
    });

    function normalizarTexto(texto) {
        if (!texto) return "";
        return String(texto).normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase().trim().replace(/\s+/g, ' ');
    }

    function resetearUICliente() {
        clienteAsociadoId = null;
        clienteAsociadoNombre = "Público General";
        
        const select = document.getElementById('select-cliente-frecuente');
        select.innerHTML = `
            <option value="" selected>Venta al Público General</option>
            <option value="BUSCAR_CLIENTE">Cliente frecuente</option>
        `;
        document.getElementById('header-ticket').innerText = 'TICKET ACTUAL';
    }

    function evaluarTipoVenta(valor) {
        if (valor === "BUSCAR_CLIENTE") {
            preguntarPorClienteFrecuente();
        } else {
            resetearUICliente();
        }
    }

    function preguntarPorClienteFrecuente() {
        Swal.fire({
            title: 'Buscar Cliente Frecuente',
            input: 'text',
            inputLabel: 'Introduce el nombre completo del cliente:',
            inputPlaceholder: 'Ej. Juan Pérez',
            showCancelButton: true,
            confirmButtonColor: '#3d342e',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Validar',
            cancelButtonText: 'Regresar',
            inputValidator: (value) => {
                if (!value) {
                    return 'Es obligatorio ingresar un nombre para ejecutar la búsqueda.';
                }
            }
        }).then((inputResult) => {
            if (inputResult.isConfirmed) {
                const nombreBuscar = normalizarTexto(inputResult.value);

                // 🟢 LLAMADA CORREGIDA A LA NUEVA RUTA API SEGURA
                fetch("/api-pos/clientes")
                    .then(async res => {
                        if (!res.ok) {
                            const errorText = await res.text();
                            throw new Error(errorText);
                        }
                        return res.json();
                    })
                    .then(clientes => {
                        const encontrado = clientes.find(c => normalizarTexto(c.nombre) === nombreBuscar);

                        if (encontrado) {
                            clienteAsociadoId = encontrado.id;
                            clienteAsociadoNombre = encontrado.nombre; 

                            const select = document.getElementById('select-cliente-frecuente');
                            select.innerHTML = `
                                <option value="${encontrado.id}" selected>⭐ Cliente: ${clienteAsociadoNombre}</option>
                                <option value="">Venta al Público General</option>
                                <option value="BUSCAR_CLIENTE">Cambiar Cliente frecuente</option>
                            `;

                            // Se anida el nombre del cliente en la cabecera del ticket
                            document.getElementById('header-ticket').innerText = `TICKET ACTUAL - (${clienteAsociadoNombre})`;

                            Swal.fire({
                                icon: 'success',
                                title: '¡Cliente Validado!',
                                text: `El registro de "${clienteAsociadoNombre}" fue localizado con éxito.`,
                                confirmButtonColor: '#3d342e'
                            });
                        } else {
                            resetearUICliente();

                            Swal.fire({
                                icon: 'error',
                                title: 'Cliente No Encontrado',
                                html: `<p class="mb-3">El cliente <strong>"${inputResult.value}"</strong> no está registrado en la base de datos.</p>
                                       <p class="small text-muted mb-0">¿Deseas darlo de alta en la sección de clientes?</p>`,
                                showCancelButton: true,
                                confirmButtonColor: '#bda286',
                                cancelButtonColor: '#6c757d',
                                confirmButtonText: '👤 Registrar Cliente',
                                cancelButtonText: 'Volver a Caja'
                            }).then((redirResult) => {
                                if (redirResult.isConfirmed) {
                                    window.location.href = "{{ route('clientes.create') }}";
                                }
                            });
                        }
                    })
                    .catch(err => {
                        console.error("Fallo brutal en la DB:", err);
                        resetearUICliente();
                        Swal.fire('Error del Servidor', 'Abre la consola (Click derecho -> Inspeccionar -> Console) para ver la traza.', 'error');
                    });
            } else {
                resetearUICliente();
            }
        });
    }

    function obtenerCarrito() {
        const datos = localStorage.getItem('ticket_pos');
        return datos ? (JSON.parse(datos).articulos || []) : [];
    }

    function guardarCarrito(articulos) {
        const subtotal = articulos.reduce((acc, item) => acc + (item.precio * item.cantidad), 0);
        const iva = subtotal * 0.16;
        const total = subtotal + iva;

        localStorage.setItem('ticket_pos', JSON.stringify({
            articulos: articulos,
            resumen: { subtotal: subtotal.toFixed(2), iva: iva.toFixed(2), total: total.toFixed(2) }
        }));
    }

    function renderizarTicket() {
        const articulos = obtenerCarrito();
        const tbody = document.getElementById('tabla-ticket');
        tbody.innerHTML = '';
        let subtotal = 0;

        if (articulos.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="py-5 text-muted small">El ticket está vacío. Agrega productos del menú.</td></tr>';
        } else {
            articulos.forEach((item, index) => {
                const importe = item.precio * item.cantidad;
                subtotal += importe;
                tbody.innerHTML += `
                    <tr>
                        <td>${index + 1}</td>
                        <td class="text-start fw-semibold" style="color: #3d342e;">${item.nombre}</td>
                        <td>$${item.precio.toFixed(2)}</td>
                        <td>
                            <input type="number" class="form-control form-control-sm mx-auto text-center" value="${item.cantidad}" style="width:60px; border-color: #efe3d0;" onchange="actualizarCantidad(${index}, this.value)">
                        </td>
                        <td class="fw-bold" style="color: #3d342e;">$${importe.toFixed(2)}</td>
                        <td><button class="btn btn-sm btn-link text-danger text-decoration-none fw-semibold" onclick="eliminarDelTicket(${index})">Eliminar</button></td>
                    </tr>`;
            });
        }

        const iva = subtotal * 0.16;
        totalMontoVenta = subtotal + iva;

        document.getElementById('lbl-subtotal').innerText = '$' + subtotal.toFixed(2);
        document.getElementById('lbl-iva').innerText = '$' + iva.toFixed(2);
        document.getElementById('lbl-total').innerText = '$' + totalMontoVenta.toFixed(2);
        document.getElementById('lbl-cobro-total').innerText = '$' + totalMontoVenta.toFixed(2);
    }

    function actualizarCantidad(index, cant) {
        const articulos = obtenerCarrito();
        if (parseInt(cant) > 0) {
            articulos[index].cantidad = parseInt(cant);
            guardarCarrito(articulos);
            renderizarTicket();
        }
    }

    function eliminarDelTicket(index) {
        const articulos = obtenerCarrito();
        articulos.splice(index, 1);
        guardarCarrito(articulos);
        renderizarTicket();
    }

    function vaciarTicket() {
        if (obtenerCarrito().length === 0) {
            Swal.fire({ icon: "warning", title: "Ticket vacío", text: "No hay productos en la orden actual.", confirmButtonColor: '#bda286' });
            return;
        }

        Swal.fire({
            title: '¿Vaciar venta actual?',
            text: "Esta acción reiniciará el ticket de cobro.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3d342e',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, vaciar',
            cancelButtonText: 'Mantener'
        }).then((result) => {
            if (result.isConfirmed) {
                localStorage.removeItem('ticket_pos');
                renderizarTicket();
                Swal.fire({ icon: "success", title: "Ticket vaciado", text: "La orden actual ha sido borrada de caja.", confirmButtonColor: '#3d342e' });
            }
        });
    }

    function cobrarTicket() {
        if (obtenerCarrito().length === 0) {
            Swal.fire({ icon: "warning", title: "Ticket vacío", text: "Agrega productos desde el menú antes de proceder al cobro.", confirmButtonColor: '#bda286' });
            return;
        }
        abrirOpcionesDePago();
    }

    function abrirOpcionesDePago() {
        Swal.fire({
            title: 'Procesar Cobro de Caja',
            html: `Total: <span class="text-success fw-bold">$${totalMontoVenta.toFixed(2)}</span><br>
                   <span class="small text-muted">Asignado a: <strong>${clienteAsociadoNombre}</strong></span>`,
            icon: 'info',
            showCancelButton: true,
            showDenyButton: true,
            confirmButtonColor: '#3d342e',
            denyButtonColor: '#bda286',
            cancelButtonColor: '#6c757d',
            confirmButtonText: '💵 Efectivo',
            denyButtonText: '💳 Tarjeta',
            cancelButtonText: 'Cancelar'
        }).then((pagoResult) => {
            if (pagoResult.isConfirmed) {
                ejecutarCalculadoraEfectivo(totalMontoVenta);
            } else if (pagoResult.isDenied) {
                document.getElementById('tarjeta-monto-display').innerText = `$${totalMontoVenta.toFixed(2)}`;
                const modalTarjeta = new bootstrap.Modal(document.getElementById('modalTarjeta'));
                modalTarjeta.show();
            }
        });
    }

    function generarContenidoTicketHTML(metodoPago, desgloseEfectivoHTML = '') {
        const articulos = obtenerCarrito();
        const subtotal = articulos.reduce((acc, item) => acc + (item.precio * item.cantidad), 0);
        const iva = subtotal * 0.16;
        const ahora = new Date();

        let articulosHTML = '';
        articulos.forEach(item => {
            articulosHTML += `
                <div class="d-flex justify-content-between align-items-start small mb-1" style="font-size: 0.85rem;">
                    <span class="text-truncate pe-2" style="max-width: 75%;">${item.cantidad}x ${item.nombre}</span>
                    <span class="fw-bold">$${(item.precio * item.cantidad).toFixed(2)}</span>
                </div>`;
        });

        return `
            <div class="card border-0 mx-auto w-100" style="max-width: 380px;">
                <div class="card-body p-4 bg-white text-dark font-monospace text-start">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold m-0 text-dark" style="font-family: 'Playfair Display', serif;">🥐 Paris Gourmet</h3>
                        <p class="small text-muted mb-2" style="font-family: 'Poppins', sans-serif;">El arte de la panadería</p>
                        <div class="border-bottom border-secondary border-dashed opacity-50 my-3"></div>
                        <div class="small text-secondary lh-sm" style="font-size: 0.75rem;">
                            ${direccionPanaderia}<br>
                            RFC: PAG-260529-A10
                        </div>
                    </div>
                    <div class="small text-secondary mb-3 lh-base" style="font-size: 0.8rem;">
                        <div class="d-flex justify-content-between">
                            <span><strong>FECHA:</strong> ${ahora.toLocaleDateString('es-MX')}</span>
                            <span><strong>HORA:</strong> ${ahora.toLocaleTimeString('es-MX', {hour: '2-digit', minute:'2-digit'})}</span>
                        </div>
                        <div><strong>TICKET №:</strong> ${String(Math.floor(Math.random() * 999999)).padStart(6, '0')}</div>
                        <div><strong>ATENDIDO POR:</strong> ${nombreVendedor}</div>
                        <div><strong>MÉTODO PAGO:</strong> ${metodoPago}</div>
                        
                        <div class="text-dark border border-dark p-1 mt-2 bg-light fw-bold text-center" style="font-size: 0.75rem;">
                            👤 CLIENTE: ${clienteAsociadoNombre}
                        </div>
                    </div>
                    <div class="border-bottom border-secondary border-dashed opacity-50 my-3"></div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between fw-bold small text-uppercase mb-2" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                            <span>Descripción / Cant.</span>
                            <span>Total</span>
                        </div>
                        ${articulosHTML}
                    </div>
                    <div class="border-bottom border-secondary border-dashed opacity-50 my-3"></div>
                    <div class="small mb-4 lh-lg" style="font-size: 0.85rem;">
                        <div class="d-flex justify-content-between text-secondary">
                            <span>Subtotal:</span>
                            <span>$${subtotal.toFixed(2)}</span>
                        </div>
                        <div class="d-flex justify-content-between text-secondary">
                            <span>IVA (16.00%):</span>
                            <span>$${iva.toFixed(2)}</span>
                        </div>
                        <div class="d-flex justify-content-between fw-bold border-top border-bottom border-dark py-2 my-2 fs-5 text-dark">
                            <span>TOTAL:</span>
                            <span>$${totalMontoVenta.toFixed(2)}</span>
                        </div>
                        ${desgloseEfectivoHTML}
                    </div>
                    <div class="text-center mt-4">
                        <div class="border-bottom border-secondary border-dashed opacity-50 mb-3"></div>
                        <p class="fst-italic m-0 text-secondary" style="font-family: 'Poppins', sans-serif; font-size: 0.8rem;">
                            ¡Gracias por su preferencia! 🥖
                        </p>
                    </div>
                </div>
            </div>`;
    }

    function ejecutarCalculadoraEfectivo(total) {
        Swal.fire({
            title: 'Cobro en Efectivo',
            text: `Total a pagar: $${total.toFixed(2)}`,
            input: 'number',
            inputAttributes: { min: '0', step: '0.01' },
            inputLabel: 'Monto recibido por el cliente:',
            inputPlaceholder: '0.00',
            showCancelButton: true,
            confirmButtonColor: '#3d342e',
            confirmButtonText: 'Calcular Cambio',
            cancelButtonText: 'Regresar',
            inputValidator: (value) => {
                if (!value || isNaN(value) || parseFloat(value) <= 0) {
                    return 'Debes ingresar una cantidad válida en efectivo.';
                }
            }
        }).then((montoResult) => {
            if (montoResult.isConfirmed) {
                const efectivoRecibido = parseFloat(montoResult.value);

                if (efectivoRecibido < total) {
                    const faltante = total - efectivoRecibido;
                    Swal.fire({
                        title: '⚠️ Pago Insuficiente',
                        text: `El cliente entregó $${efectivoRecibido.toFixed(2)}. Faltan $${faltante.toFixed(2)} pesos para liquidar el ticket.`,
                        icon: 'error',
                        confirmButtonColor: '#3d342e',
                        confirmButtonText: 'Corregir Monto'
                    }).then(() => {
                        ejecutarCalculadoraEfectivo(total);
                    });
                } else {
                    const cambio = efectivoRecibido - total;

                    const desgloseEfectivoHTML = `
                        <div class="d-flex justify-content-between text-secondary mt-2">
                            <span>Efectivo Entregado:</span>
                            <span>$${efectivoRecibido.toFixed(2)}</span>
                        </div>
                        <div class="d-flex justify-content-between fw-bold text-danger">
                            <span>Su Cambio:</span>
                            <span>$${cambio.toFixed(2)}</span>
                        </div>`;

                    Swal.fire({
                        title: "¡Venta Cerrada con Éxito!",
                        html: generarContenidoTicketHTML('💵 Efectivo', desgloseEfectivoHTML),
                        icon: "success",
                        confirmButtonColor: '#3d342e',
                        confirmButtonText: 'Finalizar y Limpiar Caja'
                    }).then(() => {
                        comunicarServidorCompra();
                    });
                }
            }
        });
    }

    function procesarPagoTarjeta(event) {
        event.preventDefault();

        const modalElement = bootstrap.Modal.getInstance(document.getElementById('modalTarjeta'));
        if (modalElement) modalElement.hide();

        const banco = document.getElementById('card-banco').value;
        const tarjeta = document.getElementById('card-numero').value;
        const terminacion = tarjeta.slice(-4);

        Swal.fire({
            title: 'Conectando con el banco...',
            text: `Procesando cobro mediante la terminal de ${banco}`,
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });

        setTimeout(() => {
            const desgloseTarjetaHTML = `
                <div class="border-top border-secondary border-dashed opacity-50 my-2"></div>
                <div class="d-flex justify-content-between text-secondary mt-2" style="font-size: 0.8rem;">
                    <span>Banco Emisor:</span>
                    <span class="fw-bold text-dark">${banco}</span>
                </div>
                <div class="d-flex justify-content-between text-secondary" style="font-size: 0.8rem;">
                    <span>Cuenta Retenida:</span>
                    <span class="fw-bold text-dark">**** **** **** ${terminacion}</span>
                </div>`;

            Swal.fire({
                title: "¡Venta Cerrada con Éxito!",
                html: generarContenidoTicketHTML('💳 Tarjeta Bancaria', desgloseTarjetaHTML),
                icon: "success",
                confirmButtonColor: '#3d342e',
                confirmButtonText: 'Finalizar y Limpiar Caja'
            }).then(() => {
                document.getElementById('formTarjeta').reset();
                comunicarServidorCompra();
            });
        }, 2000);
    }

    // 🟢 LLAMADA CORREGIDA A LA NUEVA RUTA DE AUTOINCREMENTO API
    function comunicarServidorCompra() {
        if (clienteAsociadoId) {
            fetch(`/api-pos/clientes/${clienteAsociadoId}/incrementar`, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Content-Type": "application/json"
                }
            })
            .then(res => res.json())
            .then(data => {
                console.log("Historial actualizado en la DB para ID:", clienteAsociadoId);
                finalOrdenVenta();
            })
            .catch(err => {
                console.error("Error actualizando DB al cerrar venta: ", err);
                finalOrdenVenta();
            });
        } else {
            finalOrdenVenta();
        }
    }

    function finalOrdenVenta() {
        localStorage.removeItem('ticket_pos');
        resetearUICliente();
        renderizarTicket();
    }
</script>
@endsection