@extends('layouts.panaderia')

@section('content')

    <div class="container mt-4 mb-5">
        <div class="row text-center mb-5">
            <div class="col">
                <h2 class="fw-bolder display-5 border-bottom pb-3 text-dark">Nuestro Menú Artesanal</h2>
                <p class="text-secondary mt-2 fs-5">Horneado con pasión todos los días en Valle de Bravo.</p>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-12 mb-4">
                <h3 class="fw-bold text-warning border-start border-4 border-warning ps-3">🥐 Pan Tradicional</h3>
            </div>

            <div class="col-md-3 col-sm-6 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="https://cdn7.kiwilimon.com/recetaimagen/15278/960x640/7461.jpg.jpg" class="card-img-top rounded-top" alt="Concha" style="height: 220px; object-fit: cover;">
                    <div class="card-body d-flex flex-column text-center">
                        <h5 class="card-title fw-bold text-dark">Concha de Vainilla</h5>
                        <p class="card-text text-secondary small flex-grow-1">Clásica y esponjosa con costra dulce.</p>
                        <h4 class="fw-bold mt-2" style="color: #fca311;">$15.00</h4>
                        <button class="btn btn-sm btn-dark w-100 mt-2 fw-bold" onclick="agregarAlTicket('001', 'Concha de Vainilla', 15.00)">+ Agregar al Ticket</button>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="https://lirp.cdn-website.com/aa64bbc2/dms3rep/multi/opt/17844-640w.jpg" class="card-img-top rounded-top" alt="Cuerno" style="height: 220px; object-fit: cover;">
                    <div class="card-body d-flex flex-column text-center">
                        <h5 class="card-title fw-bold text-dark">Cuerno</h5>
                        <p class="card-text text-secondary small flex-grow-1">Hojaldre crujiente de pura mantequilla.</p>
                        <h4 class="fw-bold mt-2" style="color: #fca311;">$18.00</h4>
                        <button class="btn btn-sm btn-dark w-100 mt-2 fw-bold" onclick="agregarAlTicket('002', 'Cuerno', 18.00)">+ Agregar al Ticket</button>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="https://images.unsplash.com/photo-1598373182133-52452f7691ef?q=80&w=600&auto=format&fit=crop" class="card-img-top rounded-top" alt="Baguette" style="height: 220px; object-fit: cover;">
                    <div class="card-body d-flex flex-column text-center">
                        <h5 class="card-title fw-bold text-dark">Baguette Rústica</h5>
                        <p class="card-text text-secondary small flex-grow-1">Corteza dura y miga suave. Ideal para sándwiches.</p>
                        <h4 class="fw-bold mt-2" style="color: #fca311;">$30.00</h4>
                        <button class="btn btn-sm btn-dark w-100 mt-2 fw-bold" onclick="agregarAlTicket('003', 'Baguette Rústica', 30.00)">+ Agregar al Ticket</button>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-sm-6 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="https://images.getrecipekit.com/20230117012442-25102021-xcd_0029-20-20editado.png?aspect_ratio=16:9&quality=90&" class="card-img-top rounded-top" alt="Pan de Muerto" style="height: 220px; object-fit: cover;">
                    <div class="card-body d-flex flex-column text-center">
                        <h5 class="card-title fw-bold text-dark">Pan de Muerto</h5>
                        <p class="card-text text-secondary small flex-grow-1">Especialidad de temporada con azahar.</p>
                        <h4 class="fw-bold mt-2" style="color: #fca311;">$25.00</h4>
                        <button class="btn btn-sm btn-dark w-100 mt-2 fw-bold" onclick="agregarAlTicket('004', 'Pan de Muerto', 25.00)">+ Agregar al Ticket</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-12 mb-4">
                <h3 class="fw-bold text-dark border-start border-4 border-dark ps-3">🍰 Línea de Postres</h3>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?q=80&w=600&auto=format&fit=crop" class="card-img-top rounded-top" alt="Pastel Chocolate" style="height: 220px; object-fit: cover;">
                    <div class="card-body d-flex flex-column text-center">
                        <h5 class="card-title fw-bold text-dark">Pastel de Chocolate</h5>
                        <p class="card-text text-secondary small flex-grow-1">Bizcocho húmedo con ganache belga.</p>
                        <h4 class="fw-bold mt-2" style="color: #fca311;">$45.00</h4>
                        <button class="btn btn-sm btn-dark w-100 mt-2 fw-bold" onclick="agregarAlTicket('005', 'Pastel de Chocolate', 45.00)">+ Agregar al Ticket</button>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="https://www.hola.com/horizon/landscape/51e72d602478-frutos-rojos-adobe-t.jpg" class="card-img-top rounded-top" alt="Tarta Fruta" style="height: 220px; object-fit: cover;">
                    <div class="card-body d-flex flex-column text-center">
                        <h5 class="card-title fw-bold text-dark">Tarta de Frutos Rojos</h5>
                        <p class="card-text text-secondary small flex-grow-1">Crema pastelera y fruta fresca de estación.</p>
                        <h4 class="fw-bold mt-2" style="color: #fca311;">$55.00</h4>
                        <button class="btn btn-sm btn-dark w-100 mt-2 fw-bold" onclick="agregarAlTicket('006', 'Tarta de Frutos Rojos', 55.00)">+ Agregar al Ticket</button>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="https://media.istockphoto.com/id/1167344045/es/foto/rebanada-de-tarta-de-queso-pastel-de-queso-cl%C3%A1sico-al-estilo-neoyorquino.jpg?s=612x612&w=0&k=20&c=yn0S9VD9n7QhBmvm9zi_pCTAFUIvuk_OhYuK6rIbUSk=" class="card-img-top rounded-top" alt="Cheesecake" style="height: 220px; object-fit: cover;">
                    <div class="card-body d-flex flex-column text-center">
                        <h5 class="card-title fw-bold text-dark">Cheesecake Clásico</h5>
                        <p class="card-text text-secondary small flex-grow-1">Estilo NY con mermelada artesanal.</p>
                        <h4 class="fw-bold mt-2" style="color: #fca311;">$50.00</h4>
                        <button class="btn btn-sm btn-dark w-100 mt-2 fw-bold" onclick="agregarAlTicket('007', 'Cheesecake Clásico', 50.00)">+ Agregar al Ticket</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-12 mb-4">
                <h3 class="fw-bold text-info border-start border-4 border-info ps-3">☕ Acompañamientos</h3>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="https://cdn.recetasderechupete.com/wp-content/uploads/2023/11/Cafe-americano-portada.jpg" class="card-img-top rounded-top" alt="Café" style="height: 220px; object-fit: cover;">
                    <div class="card-body d-flex flex-column text-center">
                        <h5 class="card-title fw-bold text-dark">Café Americano</h5>
                        <p class="card-text text-secondary small flex-grow-1">Mezcla de granos de altura, tostado medio.</p>
                        <h4 class="fw-bold mt-2" style="color: #fca311;">$25.00</h4>
                        <button class="btn btn-sm btn-dark w-100 mt-2 fw-bold" onclick="agregarAlTicket('008', 'Café Americano', 25.00)">+ Agregar al Ticket</button>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="https://static.bainet.es/clip/8eff3335-bc0b-49d7-b15d-c2da05ddaf9d_source-aspect-ratio_1600w_0.jpg" class="card-img-top rounded-top" alt="Capuchino" style="height: 220px; object-fit: cover;">
                    <div class="card-body d-flex flex-column text-center">
                        <h5 class="card-title fw-bold text-dark">Capuchino Clásico</h5>
                        <p class="card-text text-secondary small flex-grow-1">Espresso con leche espumada y canela.</p>
                        <h4 class="fw-bold mt-2" style="color: #fca311;">$35.00</h4>
                        <button class="btn btn-sm btn-dark w-100 mt-2 fw-bold" onclick="agregarAlTicket('009', 'Capuchino Clásico', 35.00)">+ Agregar al Ticket</button>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <img src="https://lonegoosebakery.com/wp-content/uploads/2025/03/mocha-frappuccino-recipe-main.jpg" class="card-img-top rounded-top" alt="Frappé" style="height: 220px; object-fit: cover;">
                    <div class="card-body d-flex flex-column text-center">
                        <h5 class="card-title fw-bold text-dark">Frappé Mocha</h5>
                        <p class="card-text text-secondary small flex-grow-1">Bebida helada de chocolate con crema batida.</p>
                        <h4 class="fw-bold mt-2" style="color: #fca311;">$45.00</h4>
                        <button class="btn btn-sm btn-dark w-100 mt-2 fw-bold" onclick="agregarAlTicket('010', 'Frappé Mocha', 45.00)">+ Agregar al Ticket</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function agregarAlTicket(id, nombre, precio) {
            let carrito = JSON.parse(localStorage.getItem('carritoParisGourmet')) || [];
            let productoExistente = carrito.find(item => item.id === id);

            if (productoExistente) {
                productoExistente.cantidad += 1;
            } else {
                carrito.push({ id: id, nombre: nombre, precio: precio, cantidad: 1 });
            }

            localStorage.setItem('carritoParisGourmet', JSON.stringify(carrito));
            alert(nombre + " se agregó a tu Punto de Venta 🛒");
        }
    </script>
@endsection
