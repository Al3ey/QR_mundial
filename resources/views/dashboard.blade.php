<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Mundial QR</title>
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body class="dashboard-page">
    <header class="app-topbar">
        <a class="app-logo" href="{{ route('home') }}">Mundial QR</a>

        <nav class="app-actions" aria-label="Navegación del panel">
            <a class="btn btn-outline app-action-btn" href="{{ route('home') }}">Volver al inicio</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-primary app-action-btn" type="submit">Cerrar sesión</button>
            </form>
        </nav>
    </header>

    <main class="dashboard-shell">
        <section class="dashboard-hero-panel reveal">
            <div>
                <p class="panel-kicker">Panel del jugador</p>
                <h1>Bienvenido, {{ $usuario->nombre }} {{ $usuario->apellido_paterno }}</h1>
                <p>Ya estás dentro del juego de predicciones del Mundial.</p>
            </div>

            <div class="dashboard-ticket" aria-hidden="true">
                <span>Acceso QR</span>
                <strong>Activo</strong>
            </div>
        </section>

        <section class="dashboard-grid" aria-label="Funciones futuras">
            @foreach ([
                ['icon' => 'PR', 'title' => 'Mis predicciones', 'desc' => 'Prepara tus marcadores y revisa tus jugadas guardadas.'],
                ['icon' => '90', 'title' => 'Próximos partidos', 'desc' => 'Consulta los encuentros que se habilitarán para predecir.'],
                ['icon' => 'TOP', 'title' => 'Ranking', 'desc' => 'Sigue tu posición y mira quién lidera la tabla.'],
                ['icon' => 'EQ', 'title' => 'Equipos seguidos', 'desc' => 'Organiza tus favoritos para tenerlos siempre a mano.'],
                ['icon' => 'NT', 'title' => 'Notificaciones', 'desc' => 'Recibe avisos importantes del torneo y tus resultados.'],
            ] as $item)
                <article class="dashboard-card reveal">
                    <div class="dashboard-card-icon" aria-hidden="true">{{ $item['icon'] }}</div>
                    <h2>{{ $item['title'] }}</h2>
                    <p>{{ $item['desc'] }}</p>
                    <span>Próximamente</span>
                </article>
            @endforeach
        </section>
    </main>

    <script src="{{ asset('js/landing.js') }}"></script>
</body>
</html>
