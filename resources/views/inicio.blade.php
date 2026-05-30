@extends('layouts.panaderia')

@section('content')
<div class="container-fluid py-4 bg-body-tertiary min-vh-100">

    <div class="mb-5">
        <p class="text-uppercase small fw-bold mb-1" style="letter-spacing: 2px; color: #bda286;">
            Bienvenido, Patricio.
        </p>
        <h1 class="display-5 fw-bold text-dark" style="font-family: 'Playfair Display', serif;">
            El arte de la <span style="color: #bda286;">panadería</span>,
        </h1>
        <h1 class="display-5 fw-bold text-dark" style="font-family: 'Playfair Display', serif;">
            elevado por la <span class="text-secondary opacity-75">ingeniería.</span>
        </h1>
    </div>

    <div class="row g-4 mb-4">

        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold m-0 text-dark" style="font-family: 'Playfair Display', serif; font-size: 1.3rem;">
                            🏆 Favoritos del Mes
                        </h5>
                        <span class="badge rounded-pill px-3 py-2 fw-semibold text-dark" style="background-color: #f5ebd9;">
                            Mayo 2026
                        </span>
                    </div>

                    <div class="row g-3 text-center">
                        <div class="col-4">
                            <div class="p-3 rounded-4 border-bottom border-4" style="background-color: #fcf8f2; border-color: #bda286 !important;">
                                <h2 class="fw-bold mb-0 text-dark">450</h2>
                                <p class="small text-muted mb-0">Conchas</p>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 rounded-4 border-bottom border-4" style="background-color: #fcf8f2; border-color: #d6c5b3 !important;">
                                <h2 class="fw-bold mb-0 text-dark">320</h2>
                                <p class="small text-muted mb-0">Croissants</p>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 rounded-4 border-bottom border-4" style="background-color: #fcf8f2; border-color: #ebd9c5 !important;">
                                <h2 class="fw-bold mb-0 text-dark">280</h2>
                                <p class="small text-muted mb-0">Baguettes</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 p-4 justify-content-center text-white" style="background-color: #3d342e;">
                <h5 class="fw-bold mb-3" style="font-family: 'Playfair Display', serif; color: #bda286; font-size: 1.3rem;">
                    ✨ Novedades
                </h5>
                <p class="mb-1 fw-bold fs-5 text-white">Pan de Centeno</p>
                <small class="text-white-50">Lanzamiento: 10 Mayo</small>
            </div>
        </div>
    </div>

    <div class="row g-4">

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-5 d-flex flex-column align-items-center justify-content-center text-center text-white"
                 style="background-color: #4a3f35; min-height: 340px;">

                <div class="border border-white border-2 py-4 px-5 mb-4 rounded-3 w-100" style="max-width: 400px; border-color: rgba(255, 254, 250, 0.3) !important;">
                    <h2 class="fw-bold m-0 text-white" style="font-family: 'Playfair Display', serif; font-size: 2.1rem; letter-spacing: 0.5px;">
                        Noticias <br> <span style="color: #e6dcd0;">Paris Gourmet</span>
                    </h2>
                </div>

                <p class="mb-4 fs-6 opacity-75">Consulta los eventos y lanzamientos más recientes.</p>
                <a href="{{ route('menu.index') }}" class="btn btn-outline-light rounded-pill px-5 fw-bold btn-sm shadow-sm">Aquí</a>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-5 d-flex flex-column align-items-center justify-content-center text-center border-light-subtle"
                 style="background-color: #faf4eb; min-height: 340px;">

                <div class="border border-2 py-4 px-5 mb-4 rounded-3 w-100" style="max-width: 400px; border-color: #bda286 !important;">
                    <h2 class="fw-bold m-0 text-dark" style="font-family: 'Playfair Display', serif; font-size: 2.1rem; letter-spacing: 0.5px;">
                        Conoce nuestras <br> <span style="color: #bda286;">Promociones</span>
                    </h2>
                </div>

                <p class="mb-4 fs-6 text-muted">Aplica términos y condiciones de temporada.</p>
                <a href="#" class="btn btn-outline-dark rounded-pill px-5 fw-bold btn-sm shadow-sm">Ver más</a>
            </div>
        </div>
    </div>

</div>
@endsection
