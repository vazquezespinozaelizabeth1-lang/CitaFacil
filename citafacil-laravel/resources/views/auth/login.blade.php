@extends('layouts.app')
@section('titulo', 'Iniciar sesión')

@section('contenido')
<section class="card shadow-sm rounded-4 mx-auto my-sm-4" style="max-width: 30rem;" aria-labelledby="auth-title">
    <div class="card-body p-3 p-sm-4">
        <h1 id="auth-title" class="h3 fw-bold mb-2">Iniciar sesión</h1>
        <p class="text-body-secondary mb-4">Ingresa con tu correo y contraseña para consultar tus citas.</p>

        <form method="POST" action="{{ route('login') }}" novalidate>
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label fw-bold">Correo electrónico</label>
                <input type="email" id="email" name="email"
                       class="form-control form-control-lg @error('email') is-invalid @enderror"
                       autocomplete="email" value="{{ old('email') }}" required
                       aria-describedby="email-error" @error('email') aria-invalid="true" @enderror>
                @error('email')
                    <div id="email-error" class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-bold">Contraseña</label>
                <div class="input-group has-validation">
                    <input type="password" id="password" name="password"
                           class="form-control form-control-lg @error('password') is-invalid @enderror"
                           autocomplete="current-password" required
                           aria-describedby="password-error" @error('password') aria-invalid="true" @enderror>
                    <button class="btn btn-outline-secondary toggle-password" type="button"
                            data-target="password" aria-label="Mostrar contraseña" aria-controls="password">
                        <i class="bi bi-eye" aria-hidden="true"></i>
                    </button>
                    @error('password')
                        <div id="password-error" class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember" @checked(old('remember'))>
                <label class="form-check-label" for="remember">Recordarme</label>
            </div>

            <button type="submit" class="btn btn-primary btn-lg btn-primario w-100">Ingresar</button>
        </form>

        <p class="text-center mt-4 mb-0">¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate</a></p>
    </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('js/password.js') }}"></script>
@endpush
