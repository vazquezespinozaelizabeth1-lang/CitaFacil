@extends('layouts.app')
@section('titulo', 'Crear cuenta')

@section('contenido')
<section class="card shadow-sm rounded-4 mx-auto my-sm-4" style="max-width: 30rem;" aria-labelledby="auth-title">
    <div class="card-body p-3 p-sm-4">
        <h1 id="auth-title" class="h3 fw-bold mb-2">Crear cuenta</h1>
        <p class="text-body-secondary mb-4">Completa todos los campos para registrarte en CitaFácil.</p>

        <form method="POST" action="{{ route('register') }}" novalidate>
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label fw-bold">Nombre completo</label>
                <input type="text" id="name" name="name"
                       class="form-control form-control-lg @error('name') is-invalid @enderror"
                       autocomplete="name" value="{{ old('name') }}" required
                       aria-describedby="name-error" @error('name') aria-invalid="true" @enderror>
                @error('name')
                    <div id="name-error" class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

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
                <div class="small text-body-secondary mb-1" id="password-help">Usa al menos 8 caracteres.</div>
                <div class="input-group has-validation">
                    <input type="password" id="password" name="password"
                           class="form-control form-control-lg @error('password') is-invalid @enderror"
                           autocomplete="new-password" required
                           aria-describedby="password-help password-error" @error('password') aria-invalid="true" @enderror>
                    <button class="btn btn-outline-secondary toggle-password" type="button"
                            data-target="password" aria-label="Mostrar contraseña" aria-controls="password">
                        <i class="bi bi-eye" aria-hidden="true"></i>
                    </button>
                    @error('password')
                        <div id="password-error" class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label fw-bold">Confirmar contraseña</label>
                <div class="input-group has-validation">
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="form-control form-control-lg @error('password_confirmation') is-invalid @enderror"
                           autocomplete="new-password" required
                           aria-describedby="password_confirmation-error" @error('password_confirmation') aria-invalid="true" @enderror>
                    <button class="btn btn-outline-secondary toggle-password" type="button"
                            data-target="password_confirmation" aria-label="Mostrar contraseña" aria-controls="password_confirmation">
                        <i class="bi bi-eye" aria-hidden="true"></i>
                    </button>
                    <div id="password_confirmation-error" class="invalid-feedback" role="alert">
                        @error('password_confirmation') {{ $message }} @enderror
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg btn-primario w-100">Registrarse</button>
        </form>

        <p class="text-center mt-4 mb-0">¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a></p>
    </div>
</section>
@endsection

@push('scripts')
<script src="{{ asset('js/password.js') }}"></script>
<script>
    const password = document.getElementById('password');
    const confirmation = document.getElementById('password_confirmation');
    const feedback = document.getElementById('password_confirmation-error');

    function checkConfirmation() {
        const mismatch = password.value !== confirmation.value;
        confirmation.classList.toggle('is-invalid', mismatch);
        confirmation.setAttribute('aria-invalid', String(mismatch));
        feedback.textContent = mismatch ? 'Las contraseñas no coinciden.' : '';
        return !mismatch;
    }

    confirmation.form.addEventListener('submit', (event) => {
        if (!checkConfirmation()) {
            event.preventDefault();
            confirmation.focus();
        }
    });

    for (const input of [password, confirmation]) {
        input.addEventListener('input', () => {
            if (confirmation.classList.contains('is-invalid')) checkConfirmation();
        });
    }
</script>
@endpush
