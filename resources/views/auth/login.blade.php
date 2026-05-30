@extends('layouts.app')

@section('content')
<div class="container-fluid min-vh-100 d-flex align-items-center justify-content-center" style="background-color: #fdfbf7;">

    <div class="row justify-content-center w-100">
        <div class="col-md-6 col-lg-4">

            <div class="card border-0 shadow-sm rounded-4 bg-white p-4">

                <div class="text-center my-4">
                    <h1 class="fw-bold m-0" style="font-family: 'Playfair Display', serif; color: #3d342e; font-size: 2.2rem;">
                        🥐 Paris <br> <span style="color: #bda286;">Gourmet</span>
                    </h1>
                    <p class="text-muted small mt-2">Introduce tus credenciales para acceder al sistema</p>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="email" class="form-label fw-bold small text-uppercase" style="color: #3d342e; letter-spacing: 0.5px;">
                                Correo Electrónico
                            </label>
                            <input id="email" type="email" name="email"
                                   class="form-control rounded-3 py-2 @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}" required autocomplete="email" autofocus
                                   placeholder="ejemplo@parisgourmet.com"
                                   style="border-color: #efe3d0; color: #3d342e;">

                            @error('email')
                            <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label fw-bold small text-uppercase" style="color: #3d342e; letter-spacing: 0.5px;">
                                Contraseña
                            </label>
                            <input id="password" type="password" name="password"
                                   class="form-control rounded-3 py-2 @error('password') is-invalid @enderror"
                                   required autocomplete="current-password"
                                   placeholder="••••••••"
                                   style="border-color: #efe3d0; color: #3d342e;">

                            @error('password')
                            <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-4 d-flex justify-content-between align-items-center">
                            <div class="form-check">
                                <input class="form-check-input border-secondary-subtle" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label small text-secondary" for="remember">
                                    Recuérdame
                                </label>
                            </div>

                            @if (Route::has('password.request'))
                            <a class="small text-decoration-none fw-bold" href="{{ route('password.request') }}" style="color: #bda286;">
                                ¿Olvidaste tu contraseña?
                            </a>
                            @endif
                        </div>

                        <div class="mb-2 mt-4">
                            <button type="submit" class="btn text-white rounded-pill w-100 py-2 fw-bold shadow-sm"
                                    style="background-color: #3d342e; font-size: 1.05rem;">
                                Iniciar Sesión
                            </button>
                        </div>

                    </form>
                </div>
            </div>

            <div class="text-center mt-3 text-muted small">
                &copy; {{ date('Y') }} Paris Gourmet. Todos los derechos reservados.
            </div>

        </div>
    </div>
</div>
@endsection
