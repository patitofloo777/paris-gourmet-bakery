<div class="col-sm-6 col-lg-4 col-xl-3 mb-4">
    <div class="card border-0 shadow-sm h-100 rounded-4 bg-white" style="transition: all 0.2s ease;">
        <div class="card-body p-4 d-flex flex-column">

            <div class="d-flex justify-content-between align-items-start mb-3">
                <h5 class="fw-bold m-0 text-wrap pe-2" style="font-family: 'Playfair Display', serif; color: #3d342e; max-width: 70%;">
                    {{ $producto->nombre }}
                </h5>
                <span class="badge bg-light text-secondary border border-light-subtle rounded-pill small px-2 text-capitalize">
                    {{ $producto->categoria }}
                </span>
            </div>

            <p class="text-muted small flex-grow-1 mb-4" style="line-height: 1.5;">
                {{ $producto->descripción }}
            </p>

            <div class="d-flex justify-content-between align-items-center mt-auto pt-2 border-top border-light-subtle">
                <span class="fs-5 fw-bold" style="color: #3d342e;">
                    ${{ number_format($producto->precio, 2) }}
                </span>

                <button class="btn btn-sm rounded-pill px-3 fw-bold border-0"
                        style="background-color: #f5ebd9; color: #8c7355; transition: all 0.2s;"
                        onmouseover="this.style.backgroundColor='#e6dcd0'"
                        onmouseout="this.style.backgroundColor='#f5ebd9'"
                        onclick="agregarAlTicket('{{ $producto->nombre }}', {{ $producto->precio }})">
                    + Agregar
                </button>
            </div>

        </div>
    </div>
</div>
