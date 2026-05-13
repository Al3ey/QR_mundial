<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión | Mundial QR</title>
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body class="auth-page">
    <main class="auth-shell">
        <a class="auth-back-link" href="{{ route('home') }}">
            <span aria-hidden="true">←</span>
            Volver al inicio
        </a>

        <section class="auth-card reveal">
            <div class="auth-brand">
                <span class="auth-brand-mark">QR</span>
                <span>Mundial QR</span>
            </div>

            <div class="auth-copy">
                <p class="auth-kicker">Acceso al torneo</p>
                <h1>Iniciar sesión</h1>
                <p>Entra a tu cuenta y continúa con tus predicciones.</p>
            </div>

            @if ($errors->any())
                <div class="auth-error-box" role="alert">
                    <strong>No pudimos iniciar sesión</strong>
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="auth-form">
                @csrf

                <div class="auth-field">
                    <label for="email">Correo electrónico</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus placeholder="jugador@email.com">
                </div>

                <div class="auth-field">
                    <label for="password">Contraseña</label>
                    <input id="password" type="password" name="password" autocomplete="current-password" required placeholder="Ingresa tu contraseña">
                </div>

                <button class="btn btn-primary btn-full auth-submit" type="submit">Entrar al juego</button>
            </form>

            <div class="auth-note">
                <span aria-hidden="true">◆</span>
                El registro solo está disponible mediante QR.
            </div>
        </section>

        <aside class="auth-side-card reveal" aria-label="Resumen del juego">
            <div class="auth-score">
                <span>Ranking</span>
                <strong>QR</strong>
            </div>
            <h2>Tu llavero es tu entrada al campeonato.</h2>
            <p>Escanea una sola vez, predice partidos, suma puntos y compite por el cupón de cafetería.</p>
            <div class="auth-mini-field" aria-hidden="true">
                <span></span>
                <span></span>
            </div>
        </aside>
    </main>

    <script src="{{ asset('js/landing.js') }}"></script>
</body>
</html>
