<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR utilizado | Mundial QR</title>
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body class="auth-simple-page">
    <main class="auth-simple-card">
        <a class="auth-logo" href="{{ route('home') }}">Mundial QR</a>

        <header class="auth-header">
            <h1 class="auth-title">Este QR ya fue utilizado</h1>
            <p class="auth-subtitle">El código QR ya está asociado a una cuenta y no puede volver a utilizarse.</p>
        </header>

        <a class="auth-button" href="{{ route('login') }}">Iniciar sesión</a>

        <footer class="auth-footer">
            <a class="auth-link" href="{{ route('home') }}">Volver al inicio</a>
        </footer>
    </main>

    <script src="{{ asset('js/landing.js') }}"></script>
</body>
</html>
