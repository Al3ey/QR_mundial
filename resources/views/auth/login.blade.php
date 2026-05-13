<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | Mundial QR</title>
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body class="auth-simple-page">
    <main class="auth-simple-card">
        <a class="auth-logo" href="{{ route('home') }}">Mundial QR</a>

        <header class="auth-header">
            <h1 class="auth-title">Iniciar sesión</h1>
            <p class="auth-subtitle">Entra a tu cuenta y continúa con tus predicciones.</p>
        </header>

        @if ($errors->any())
            <div class="auth-error-box" role="alert">
                <strong>No pudimos iniciar sesión</strong>
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="auth-form" data-auth-form>
            @csrf

            <div class="auth-field">
                <label class="auth-label" for="email">Correo electrónico</label>
                <input class="auth-input" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus placeholder="ejemplo@gmail.com">
            </div>

            <div class="auth-field">
                <label class="auth-label" for="password">Contraseña</label>
                <div class="auth-password-wrapper">
                    <input class="auth-input" id="password" type="password" name="password" autocomplete="current-password" required placeholder="Ingresa tu contraseña" data-password-input>
                    <button class="auth-password-toggle" type="button" data-password-toggle aria-label="Mostrar u ocultar contraseña">Ver</button>
                </div>
            </div>

            <button class="auth-button" type="submit" data-submit-button>
                <span data-submit-text>Entrar al juego</span>
            </button>
        </form>

        <footer class="auth-footer">
            <a class="auth-link" href="{{ route('home') }}">Volver al inicio</a>
            <p class="auth-footer-text">El registro solo está disponible mediante QR.</p>
        </footer>
    </main>

    <script src="{{ asset('js/landing.js') }}"></script>
</body>
</html>
