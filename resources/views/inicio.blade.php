@extends('layouts.panaderia')

@section('content')
    <div class="row align-items-center mt-5 pt-4">
        <div class="col-6">
            <h1 class="fw-bold display-5">
                El sabor tradicional, <br> más cerca de ti
            </h1>
            <p class="text-secondary mt-3">
                Pan recién horneado, postres irresistibles y la mejor calidad artesanal en Valle de Bravo. Un sistema con datos ordenados para más pan vendido y menos pérdidas.
            </p>

            <div class="mt-4">
                <a href="/menu" class="btn btn-outline-dark me-2">Ver Catálogo</a>
                <a href="/pos" class="btn btn-warning text-dark fw-bold">Ingresar al Sistema</a>
            </div>
        </div>

        <div class="col-6 text-center">
            <img src="https://images.unsplash.com/photo-1509440159596-0249088772ff?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80"
                 class="img-fluid w-100 rounded shadow"
                 alt="Ilustración Paris Gourmet">
        </div>
    </div>

    <div class="row text-center mt-5 mb-5">
        <div class="col border p-3 m-2 rounded bg-light">
            <h4 class="fw-bold">100%</h4>
            <p class="text-secondary mb-0">Calidad Artesanal</p>
        </div>
        <div class="col border p-3 m-2 rounded bg-light">
            <h4 class="fw-bold">50+</h4>
            <p class="text-secondary mb-0">Variedad de Productos</p>
        </div>
        <div class="col border p-3 m-2 rounded bg-light">
            <h4 class="fw-bold">24/7</h4>
            <p class="text-secondary mb-0">Control de Inventario</p>
        </div>
        <div class="col border p-3 m-2 rounded bg-light">
            <h4 class="fw-bold">0%</h4>
            <p class="text-secondary mb-0">Pérdidas de Insumos</p>
        </div>
    </div>

    <div class="row justify-content-center mt-5 mb-5 pt-5">
        <div class="col-md-10">
            <div class="card text-center bg-warning text-dark border-0 shadow-lg rounded-4 p-4 p-md-5">
             <div class="card-body">
                                 <h2 class="display-5 fw-bold mb-4">¡Bienvenido a la familia! 🎁</h2>
                                 <p class="lead mb-4">
                                     ¿Es tu primera vez probando nuestro pan? Activa tu cupón y obtén un <strong class="fs-4">15% de descuento en tu primera compra</strong>.
                                 </p>
                                 <hr class="w-25 mx-auto border-dark border-2 opacity-50">
                                 <p class="fs-5 mt-4 text-dark text-opacity-75">
                                     Además, pregunta por nuestras <em>muestras gratis</em> en sucursal para que compruebes la calidad y el sabor que nos distingue.
                                 </p>

                                 <button onclick="activarCupon()" class="btn btn-dark btn-lg mt-4 fw-bold px-5 rounded-pill shadow-sm">
                                     Obtener mi cupón de descuento
                                 </button>
                             </div>

             <script>
                 function activarCupon() {
                     // Guardamos el cupón en la memoria del navegador
                     localStorage.setItem('cuponParisGourmet', 'true');
                     alert('¡Felicidades! Tu cupón del 15% ha sido activado. Te llevaremos al Punto de Venta para que lo uses.');
                     // Lo mandamos directo a la caja registradora
                     window.location.href = '/pos';
                 }
             </script>
            </div>
        </div>
    </div>
@endsection
