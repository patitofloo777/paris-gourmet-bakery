<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Paris Gourmet - Sistema</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>
<body class="bg-light" style="font-family: 'Poppins', sans-serif;">

<div class="container-fluid">
    <div class="row">

        <nav class="col-md-3 col-lg-2 d-md-block shadow-sm vh-100 position-fixed p-4 overflow-auto border-end"
             style="z-index: 1030; background-color: #faf4eb; border-color: #efe3d0 !important;">

            <div class="text-center mb-5 pb-2 border-bottom" style="border-color: #efe3d0 !important;">
                <a href="{{ route('inicio') }}" class="text-decoration-none">
                    <h1 class="fw-bold m-0" style="font-family: 'Playfair Display', serif; color: #3d342e; font-size: 1.8rem;">
                        🥐 Paris <br> <span style="color: #bda286;">Gourmet</span>
                    </h1>
                </a>
            </div>

            <div class="nav flex-column gap-1">
                @php
                $links = [
                ['url' => route('inicio'),         'icon' => '🏠', 'name' => 'Inicio'],
                ['url' => route('pos.index'),      'icon' => '💰', 'name' => 'Ventas'],
                ['url' => route('insumos.index'),  'icon' => '📦', 'name' => 'Inventario'],
                ['url' => route('menu.index'),     'icon' => '🥐', 'name' => 'Menú'],
                ['url' => route('clientes.index'), 'icon' => '👤', 'name' => 'Clientes'],
                ['url' => route('encargos.index'), 'icon' => '⌛️', 'name' => 'Encargos']
                ];
                @endphp

                @foreach($links as $link)
                @php
                $isActive = Request::url() == $link['url'] || (str_contains($link['url'], 'clientes') && Request::is('clientes*')) || (str_contains($link['url'], 'insumos') && Request::is('insumos*'));
                $isMuted = $link['url'] == '#';
                @endphp

                <a href="{{ $link['url'] }}"
                   class="nav-link p-3 mb-1 rounded-pill d-flex align-items-center fw-bold transition-all"
                   style="
                      text-decoration: none;
                      font-size: 1.05rem;
                      transition: all 0.25s ease;
                      {{ $isActive ? 'background-color: #3d342e; color: #ffffff !important; shadow-sm;' : 'color: #635951;' }}
                      {{ $isMuted ? 'color: #a0968d !important; opacity: 0.6; cursor: not-allowed;' : '' }}
                   "
                   @if(!$isMuted)
                   onmouseover="if(!{{ $isActive ? 'true' : 'false' }}) { this.style.backgroundColor='#f5ebd9'; this.style.color='#3d342e'; }"
                   onmouseout="if(!{{ $isActive ? 'true' : 'false' }}) { this.style.backgroundColor='transparent'; this.style.color='#635951'; }"
                   @endif>
                    <span class="me-3 fs-4" style="{{ $isActive ? 'filter: drop-shadow(0px 0px 1px white);' : '' }}">{{ $link['icon'] }}</span>
                    {{ $link['name'] }}
                </a>
                @endforeach
            </div>

            @auth
            <div class="mt-5 pt-3 border-top text-center" style="border-color: #efe3d0 !important;">
                <p class="text-secondary mb-1" style="font-size: 0.72rem; letter-spacing: 0.5px; text-transform: uppercase; font-weight: 600;">
                    Administrador:
                </p>
                <h6 class="fw-bold m-0 text-truncate px-2" style="color: #3d342e; font-size: 0.92rem;" title="{{ Auth::user()->name }}">
                    👤 {{ Auth::user()->name }}
                </h6>
            </div>
            @endauth

            <div class="mt-3 mb-5">
                <hr style="border-color: #efe3d0 !important; opacity: 1;">
                
                {{-- Botón de Cierre de Sesión Seguro --}}
                <a class="btn btn-outline-danger w-100 rounded-pill fw-bold py-2" href="{{ route('logout') }}"
                   style="border-color: #ea868f; color: #ea868f; font-size: 0.95rem;"
                   onclick="event.preventDefault(); document.getElementById('logout-sidebar-form').submit();">
                    Cerrar Sesión
                </a>

                {{-- Formulario POST anidado para evitar conflictos de rutas --}}
                <form id="logout-sidebar-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-5 py-5" style="margin-left: 16.666667%;">
            @yield('content')
        </main>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>
</html>