<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro exclusivo por QR | Mundial QR</title>
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body class="auth-simple-page">
    <main class="auth-simple-card auth-simple-card-register">
        <a class="auth-logo" href="{{ route('home') }}">Mundial QR</a>

        <header class="auth-header">
            <h1 class="auth-title">Registro exclusivo por QR</h1>
            <p class="auth-subtitle">Completa tus datos para activar tu acceso al torneo de predicciones.</p>

            <div class="auth-badge-row" aria-label="Información del QR">
                <span class="auth-badge auth-badge-success">QR válido</span>
                <span class="auth-badge">Código: {{ $codigoQr->codigo }}</span>
            </div>

            <p class="auth-footer-text">Este QR solo puede usarse una vez.</p>
        </header>

        @if($errors->any())
            <div class="auth-error-box" role="alert">
                <strong>Revisa los datos del formulario</strong>
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('registro.qr.store', $token) }}" class="auth-form" data-auth-form>
            @csrf

            <div class="auth-form-grid">
                <div class="auth-field">
                    <label class="auth-label" for="nombre">Nombre</label>
                    <input class="auth-input" id="nombre" type="text" name="nombre" value="{{ old('nombre') }}" required autocomplete="given-name" placeholder="JUAN" style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase()">
                </div>

                <div class="auth-field">
                    <label class="auth-label" for="apellido_paterno">Apellido paterno</label>
                    <input class="auth-input" id="apellido_paterno" type="text" name="apellido_paterno" value="{{ old('apellido_paterno') }}" required autocomplete="family-name" placeholder="PEREZ" style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase()">
                </div>

                <div class="auth-field">
                    <label class="auth-label" for="apellido_materno">Apellido materno</label>
                    <input class="auth-input" id="apellido_materno" type="text" name="apellido_materno" value="{{ old('apellido_materno') }}" autocomplete="additional-name" placeholder="GARCIA" style="text-transform: uppercase;" oninput="this.value = this.value.toUpperCase()">
                </div>

                <div class="auth-field">
                    <label class="auth-label" for="email">Correo electrónico</label>
                    <input class="auth-input" id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="ejemplo@gmail.com">
                </div>

                <div class="auth-field">
                    <label class="auth-label" for="telefono">Teléfono celular (WhatsApp)</label>
                    <input class="auth-input" id="telefono" type="tel" name="telefono" value="{{ old('telefono') }}" maxlength="8" pattern="[67][0-9]{7}" inputmode="numeric" autocomplete="tel" placeholder="Ej: 71234567" data-phone-input>
                    <small class="auth-help">Debe iniciar con 6 o 7 y tener 8 dígitos.</small>
                </div>

                <div class="auth-field">
                    <label class="auth-label" for="ci">CI</label>
                    <input class="auth-input" id="ci" type="text" name="ci" value="{{ old('ci') }}" autocomplete="off" placeholder="Ej: 12345678">
                </div>

                <div class="auth-field">
                    <label class="auth-label" for="password">Contraseña</label>
                    <div class="auth-password-wrapper">
                        <input class="auth-input" id="password" type="password" name="password" required autocomplete="new-password" placeholder="Mínimo 8 caracteres" data-password-input>
                        <button class="auth-password-toggle" type="button" data-password-toggle aria-label="Mostrar u ocultar contraseña">Ver</button>
                    </div>
                    <small class="auth-help">Mínimo 8 caracteres.</small>
                </div>

                <div class="auth-field">
                    <label class="auth-label" for="password_confirmation">Confirmar contraseña</label>
                    <div class="auth-password-wrapper">
                        <input class="auth-input" id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Repite tu contraseña" data-password-input>
                        <button class="auth-password-toggle" type="button" data-password-toggle aria-label="Mostrar u ocultar contraseña">Ver</button>
                    </div>
                </div>
            </div>

            <button class="auth-button" type="submit" data-submit-button>
                <span data-submit-text>Activar mi acceso</span>
            </button>
        </form>

        <footer class="auth-footer">
            <a class="auth-link" href="{{ route('home') }}">Volver al inicio</a>
        </footer>
    </main>

    <script src="{{ asset('js/landing.js') }}"></script>
</body>
</html>
