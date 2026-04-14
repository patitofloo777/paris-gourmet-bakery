<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paris Gourmet - Sistema</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container">
    <div class="row mt-3">
        <div class="col">
           <nav class="navbar navbar-expand-lg">
               <div class="container-fluid">
                   <a class="navbar-brand fw-bold text-warning" href="/">🥐 Paris Gourmet</a>

                   <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                       <span class="navbar-toggler-icon"></span>
                   </button>

                   <div class="collapse navbar-collapse" id="navbarNav">
                       <ul class="navbar-nav ms-auto gap-2">
                           <li class="nav-item">
                               <a class="nav-link btn btn-outline-warning text-dark fw-semibold px-3" href="/">Inicio</a>
                           </li>
                           <li class="nav-item">
                               <a class="nav-link btn btn-outline-warning text-dark fw-semibold px-3" href="/menu">Menú</a>
                           </li>
                           <li class="nav-item">
                               <a class="nav-link btn btn-outline-warning text-dark fw-semibold px-3" href="/insumos">Inventario</a>
                           </li>
                           <li class="nav-item">
                               <a class="nav-link btn btn-warning text-dark fw-bold px-3 shadow-sm" href="/pos">Punto de Venta</a>
                           </li>
                       </ul>

                       <ul class="navbar-nav ms-3 gap-2 border-start ps-3">
                           @guest
                               <li class="nav-item">
                                   <a class="nav-link btn btn-outline-dark fw-semibold px-3" href="/login">Ingresar</a>
                               </li>
                               <li class="nav-item">
                                   <a class="nav-link btn btn-dark text-white fw-bold px-3" href="/register">Registrarse</a>
                               </li>
                           @else
                               <li class="nav-item dropdown">
                                   <a class="nav-link dropdown-toggle btn btn-light fw-bold" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                       👤 {{ Auth::user()->name }}
                                   </a>
                                   <ul class="dropdown-menu dropdown-menu-end">
                                       <li>
                                           <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                                              onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                               Cerrar Sesión
                                           </a>
                                           <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                               @csrf
                                           </form>
                                       </li>
                                   </ul>
                               </li>
                           @endguest
                       </ul>
                   </div>
               </div>
           </nav>
        </div>
    </div>

    <main class="mt-4">
        @yield('content')
    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
