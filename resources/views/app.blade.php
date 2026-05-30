<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paris Gourmet - Sistema de Gestión</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row mt-3">
        <div class="col">
            <nav class="navbar navbar-expand-lg">
                <div class="container-fluid">
                    <a class="navbar-brand fw-bold text-warning" href="/">🥐 Paris Gourmet</a>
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
