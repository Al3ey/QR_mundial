<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Mundial QR</title>
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body class="player-dashboard">
    <header class="player-topbar">
        <a class="app-logo" href="{{ route('home') }}">Mundial QR</a>

        <div class="player-topbar-meta" aria-label="Estado de cuenta">
            <span class="player-status-chip is-live">
                <span aria-hidden="true"></span>
                QR activo
            </span>
            <span class="player-status-chip">Rol {{ $usuario->rol }}</span>
            <span class="player-status-chip">{{ $usuario->nombre }}</span>
        </div>

        <nav class="app-actions" aria-label="Navegación del panel">
            <a class="player-button player-button-muted" href="{{ route('home') }}">Volver al inicio</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="player-button player-button-primary" type="submit">Cerrar sesión</button>
            </form>
        </nav>
    </header>

    <main class="player-shell">
        @if (session('success'))
            <div class="player-alert player-alert-success player-reveal">
                <strong>Listo</strong>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('warning'))
            <div class="player-alert player-alert-warning player-reveal">
                <strong>Atención</strong>
                <span>{{ session('warning') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="player-alert player-alert-error player-reveal">
                <strong>Revisa estos datos</strong>
                @foreach ($errors->all() as $error)
                    <span>{{ $error }}</span>
                @endforeach
            </div>
        @endif

        @if (! $usuario->onboarding_completado)
            <div class="player-alert player-alert-warning player-reveal">
                <strong>Completa tus preferencias para personalizar tu experiencia.</strong>
                <a class="player-button player-button-primary" href="{{ route('onboarding.show') }}">Completar ahora</a>
            </div>
        @endif

        <section class="player-hero pitch-pattern stadium-glow player-reveal">
            <div class="player-hero-content">
                <p class="panel-kicker">Panel del jugador</p>
                <h1>Bienvenido, {{ $usuario->nombre }} {{ $usuario->apellido_paterno }}</h1>
                <p>Tu camino al ranking empieza con cada predicción.</p>

                @if ($equipoFavorito)
                    <div class="favorite-team-highlight" data-glow-card>
                        <span class="team-flag-bubble">{{ $equipoFavorito->bandera ?: '🏳' }}</span>
                        <div>
                            <span>Selección favorita</span>
                            <strong>{{ $equipoFavorito->nombre }}</strong>
                            <small>{{ $equipoFavorito->codigo_fifa ?: 'Sin código FIFA' }}</small>
                        </div>
                    </div>
                @else
                    <div class="favorite-team-highlight is-empty" data-glow-card>
                        <span class="team-flag-bubble">+</span>
                        <div>
                            <span>Selección favorita</span>
                            <strong>Por elegir</strong>
                            <small>Elige una selección para personalizar tu torneo.</small>
                        </div>
                    </div>
                @endif
            </div>

            <aside class="player-hero-stats" aria-label="Estado rápido del jugador">
                <div class="hero-scoreboard">
                    <span class="player-status-chip is-live">
                        <span aria-hidden="true"></span>
                        QR activo
                    </span>
                    <strong>{{ $ranking?->puntos_totales ?? 0 }}</strong>
                    <small>Puntos actuales</small>
                </div>
                <div class="hero-mini-grid">
                    <div>
                        <span>Ranking</span>
                        <strong>{{ $ranking?->posicion_actual ? '#'.$ranking->posicion_actual : '--' }}</strong>
                    </div>
                    <div>
                        <span>Equipos</span>
                        <strong>{{ $equiposSeguidos->count() }}</strong>
                    </div>
                    <div>
                        <span>Avisos</span>
                        <strong>{{ $cantidadNotificacionesPendientes }}</strong>
                    </div>
                </div>
            </aside>
        </section>

        <section class="player-summary-grid" aria-label="Estadísticas rápidas">
            <article class="player-summary-card player-reveal">
                <div class="player-summary-icon blue">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2l2.8 5.7 6.2.9-4.5 4.4 1.1 6.2L12 16.3 6.4 19.2 7.5 13 3 8.6l6.2-.9L12 2z"/></svg>
                </div>
                <strong class="player-summary-value" data-count="{{ $ranking?->puntos_totales ?? 0 }}">{{ $ranking?->puntos_totales ?? 0 }}</strong>
                <span class="player-summary-label">Puntos actuales</span>
            </article>
            <article class="player-summary-card player-reveal">
                <div class="player-summary-icon gold">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 4h10v3h3v3a5 5 0 0 1-5 5h-.2A5.5 5.5 0 0 1 13 17.7V20h4v2H7v-2h4v-2.3A5.5 5.5 0 0 1 9.2 15H9a5 5 0 0 1-5-5V7h3V4zm10 5v3a3 3 0 0 0 3-3h-3zM7 9H4a3 3 0 0 0 3 3V9z"/></svg>
                </div>
                <strong class="player-summary-value">{{ $ranking?->posicion_actual ? '#'.$ranking->posicion_actual : '--' }}</strong>
                <span class="player-summary-label">Posición ranking</span>
            </article>
            <article class="player-summary-card player-reveal">
                <div class="player-summary-icon red">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 3h14a2 2 0 0 1 2 2v14l-4-2-4 2-4-2-4 2V5a2 2 0 0 1 2-2zm3 5v2h8V8H8zm0 4v2h6v-2H8z"/></svg>
                </div>
                <strong class="player-summary-value" data-count="{{ $cantidadPredicciones }}">{{ $cantidadPredicciones }}</strong>
                <span class="player-summary-label">Predicciones realizadas</span>
            </article>
            <article class="player-summary-card player-reveal">
                <div class="player-summary-icon green">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm1 2.1a8 8 0 0 1 6.9 6.9H17l-4-3V4.1zM4.1 13H8l3 4v2.9A8 8 0 0 1 4.1 13zm8.9 6.9V17l3-4h3.9a8 8 0 0 1-6.9 6.9z"/></svg>
                </div>
                <strong class="player-summary-value" data-count="{{ $equiposSeguidos->count() }}">{{ $equiposSeguidos->count() }}</strong>
                <span class="player-summary-label">Equipos seguidos</span>
            </article>
            <article class="player-summary-card player-reveal">
                <div class="player-summary-icon blue">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v4H4V5zm1 6h14v8H5v-8zm3 2v4h3v-4H8zm5 0v4h3v-4h-3z"/></svg>
                </div>
                <strong class="player-summary-value" data-count="{{ $ligasSeguidas->count() }}">{{ $ligasSeguidas->count() }}</strong>
                <span class="player-summary-label">Torneos seguidos</span>
            </article>
            <article class="player-summary-card player-reveal">
                <div class="player-summary-icon gold">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 22a2.5 2.5 0 0 0 2.4-2h-4.8A2.5 2.5 0 0 0 12 22zM18 16v-5a6 6 0 1 0-12 0v5l-2 2v1h16v-1l-2-2z"/></svg>
                </div>
                <strong class="player-summary-value" data-count="{{ $cantidadNotificacionesPendientes }}">{{ $cantidadNotificacionesPendientes }}</strong>
                <span class="player-summary-label">Notificaciones pendientes</span>
            </article>
        </section>

        <section class="player-section-grid" aria-label="Preferencias futboleras">
            <article class="player-card player-reveal">
                <div class="player-card-heading">
                    <div>
                        <p class="panel-kicker">Mi selección favorita</p>
                        <h2>Tu selección principal</h2>
                    </div>
                    <span class="coming-soon-badge">Editable</span>
                </div>

                @if ($equipoFavorito)
                    <div class="favorite-team-highlight is-card" data-glow-card>
                        <span class="team-flag-bubble large">{{ $equipoFavorito->bandera ?: '🏳' }}</span>
                        <div>
                            <span>Tu selección principal para seguir durante el torneo.</span>
                            <strong>{{ $equipoFavorito->nombre }}</strong>
                            <small>{{ $equipoFavorito->codigo_fifa ?: 'Sin código FIFA' }}</small>
                        </div>
                    </div>
                @else
                    <div class="player-empty-state">
                        <strong>Aún no elegiste tu selección favorita.</strong>
                        <span>Selecciona una de las selecciones cargadas para destacar tu camino en el torneo.</span>
                    </div>
                @endif

                @if ($equipos->isNotEmpty())
                    <form class="player-form" method="POST" action="{{ route('usuario.equipo_favorito') }}">
                        @csrf
                        @method('PATCH')
                        <label for="id_equipo_favorito">Cambiar selección</label>
                        <select class="player-select" id="id_equipo_favorito" name="id_equipo_favorito">
                            <option value="">Sin selección favorita</option>
                            @foreach ($equipos as $equipo)
                                <option value="{{ $equipo->id_equipo }}" @selected(old('id_equipo_favorito', $equipoFavorito?->id_equipo) == $equipo->id_equipo)>
                                    {{ $equipo->bandera }} {{ $equipo->nombre }}
                                </option>
                            @endforeach
                        </select>
                        <button class="player-button player-button-primary" type="submit">Guardar favorito</button>
                    </form>
                @else
                    <div class="player-empty-state">
                        <strong>Aún no hay equipos registrados.</strong>
                        <span>Cuando el seeder cargue selecciones, aparecerán aquí.</span>
                    </div>
                @endif
            </article>

            <article class="player-card player-reveal">
                <div class="player-card-heading">
                    <div>
                        <p class="panel-kicker">Equipos que sigo</p>
                        <h2>Selecciones del Mundial</h2>
                    </div>
                    <span class="follow-badge">{{ $equiposSeguidos->count() }} siguiendo</span>
                </div>

                @if ($equipos->isNotEmpty())
                    <div class="add-follow-panel">
                        <form class="player-form" method="POST" action="{{ route('usuario.seguir_equipo') }}">
                            @csrf
                            <label for="id_equipo">Agregar equipo</label>
                            <select class="player-select" id="id_equipo" name="id_equipo" required>
                                <option value="">Selecciona un equipo</option>
                                @foreach ($equipos as $equipo)
                                    <option value="{{ $equipo->id_equipo }}" @selected(old('id_equipo') == $equipo->id_equipo)>
                                        {{ $equipo->bandera }} {{ $equipo->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            <button class="player-button player-button-primary" type="submit">Seguir equipo</button>
                        </form>
                    </div>
                @else
                    <div class="player-empty-state">
                        <strong>Aún no hay equipos registrados.</strong>
                        <span>No hay selecciones activas disponibles para seguir.</span>
                    </div>
                @endif

                @if ($equiposSeguidos->isNotEmpty())
                    <div class="team-filter-wrap">
                        <label for="team-filter">Filtrar equipos seguidos</label>
                        <input id="team-filter" type="search" placeholder="Buscar por nombre o código" data-team-filter>
                    </div>
                @endif

                <div class="team-card-grid" data-team-grid>
                    @forelse ($equiposSeguidos as $equipo)
                        <article class="team-follow-card" data-team-card data-team-name="{{ strtolower($equipo->nombre.' '.$equipo->codigo_fifa) }}">
                            <div class="team-card-main">
                                <span class="team-flag-bubble">{{ $equipo->bandera ?: '🏳' }}</span>
                                <div>
                                    <strong>{{ $equipo->nombre }}</strong>
                                    <span class="team-code-badge">{{ $equipo->codigo_fifa ?: 'Sin código FIFA' }}</span>
                                </div>
                            </div>
                            <div class="team-card-actions">
                                <span class="follow-badge">Siguiendo</span>
                                <form method="POST" action="{{ route('usuario.dejar_equipo', $equipo) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="player-button player-button-danger" type="submit">Quitar</button>
                                </form>
                            </div>
                        </article>
                    @empty
                        <div class="player-empty-state">
                            <strong>Sigue selecciones para recibir avisos de sus partidos.</strong>
                            <span>Cuando agregues equipos, aparecerán como tarjetas aquí.</span>
                        </div>
                    @endforelse
                </div>
            </article>

            <article class="player-card player-reveal">
                <div class="player-card-heading">
                    <div>
                        <p class="panel-kicker">Torneos que sigo</p>
                        <h2>Competiciones activas</h2>
                    </div>
                    <span class="follow-badge">{{ $ligasSeguidas->count() }} torneos</span>
                </div>

                @if ($ligas->isNotEmpty())
                    <form class="player-form" method="POST" action="{{ route('usuario.seguir_liga') }}">
                        @csrf
                        <label for="id_liga">Agregar torneo</label>
                        <select class="player-select" id="id_liga" name="id_liga" required>
                            <option value="">Selecciona un torneo</option>
                            @foreach ($ligas as $liga)
                                <option value="{{ $liga->id_liga }}" @selected(old('id_liga') == $liga->id_liga)>
                                    {{ $liga->nombre }}
                                </option>
                            @endforeach
                        </select>
                        <button class="player-button player-button-primary" type="submit">Seguir torneo</button>
                    </form>
                @else
                    <div class="player-empty-state">
                        <strong>Aún no hay torneos disponibles.</strong>
                        <span>Cuando exista una liga activa, aparecerá en este selector.</span>
                    </div>
                @endif

                <div class="tournament-card-grid">
                    @forelse ($ligasSeguidas as $liga)
                        <article class="tournament-card">
                            <div>
                                <span class="team-flag-bubble">🏆</span>
                                <strong>{{ $liga->nombre }}</strong>
                                <small>
                                    {{ $liga->fecha_inicio ? \Carbon\Carbon::parse($liga->fecha_inicio)->format('d/m/Y') : 'Inicio por definir' }}
                                    -
                                    {{ $liga->fecha_fin ? \Carbon\Carbon::parse($liga->fecha_fin)->format('d/m/Y') : 'Fin por definir' }}
                                </small>
                            </div>
                            <div class="team-card-actions">
                                <span class="follow-badge">{{ $liga->estado }}</span>
                                <form method="POST" action="{{ route('usuario.dejar_liga', $liga) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button class="player-button player-button-danger" type="submit">Quitar</button>
                                </form>
                            </div>
                        </article>
                    @empty
                        <div class="player-empty-state">
                            <strong>Aún no sigues torneos.</strong>
                            <span>Agrega la Copa Mundial 2026 para tenerla siempre visible.</span>
                        </div>
                    @endforelse
                </div>
            </article>
        </section>

        <section class="player-card player-reveal" aria-label="Zona de juego">
            <div class="player-card-heading">
                <div>
                    <p class="panel-kicker">Zona de juego</p>
                    <h2>Próximas funciones</h2>
                </div>
            </div>

            <div class="game-zone-grid">
                <a class="game-zone-card is-disabled" href="#" aria-disabled="true">
                    <span>PR</span>
                    <strong>Mis predicciones</strong>
                    <small>Marcadores y jugadas guardadas.</small>
                    <em class="coming-soon-badge">Próximamente</em>
                </a>
                <a class="game-zone-card is-disabled" href="#" aria-disabled="true">
                    <span>90</span>
                    <strong>Próximos partidos</strong>
                    <small>Calendario listo para predecir.</small>
                    <em class="coming-soon-badge">Próximamente</em>
                </a>
                <a class="game-zone-card is-disabled" href="#" aria-disabled="true">
                    <span>TOP</span>
                    <strong>Ranking general</strong>
                    <small>La tabla de jugadores del torneo.</small>
                    <em class="coming-soon-badge">Próximamente</em>
                </a>
                <a class="game-zone-card is-disabled" href="#" aria-disabled="true">
                    <span>RG</span>
                    <strong>Reglas del juego</strong>
                    <small>Puntajes, premios y condiciones.</small>
                    <em class="coming-soon-badge">Próximamente</em>
                </a>
                <a class="game-zone-card is-disabled" href="#" aria-disabled="true">
                    <span>NT</span>
                    <strong>Notificaciones</strong>
                    <small>Avisos personalizados por equipo.</small>
                    <em class="coming-soon-badge">Próximamente</em>
                </a>
                <a class="game-zone-card is-disabled" href="#" aria-disabled="true">
                    <span>PTS</span>
                    <strong>Historial de puntos</strong>
                    <small>Evolución de aciertos y resultados.</small>
                    <em class="coming-soon-badge">Próximamente</em>
                </a>
            </div>
        </section>

        <section class="player-card player-reveal" aria-label="Notificaciones">
            <div class="player-card-heading">
                <div>
                    <p class="panel-kicker">Notificaciones</p>
                    <h2>Últimos avisos</h2>
                </div>
                <span class="follow-badge">{{ $ultimasNotificaciones->count() }} recientes</span>
            </div>

            <div class="notification-list">
                @forelse ($ultimasNotificaciones as $notificacion)
                    <article class="notification-card">
                        <span class="team-flag-bubble">!</span>
                        <div>
                            <strong>{{ $notificacion->titulo }}</strong>
                            <p>{{ $notificacion->mensaje }}</p>
                            <small>{{ $notificacion->estado }}</small>
                        </div>
                    </article>
                @empty
                    <div class="player-empty-state">
                        <strong>No tienes notificaciones por ahora.</strong>
                        <span>Cuando haya partidos, resultados o avisos de tus equipos, los verás aquí.</span>
                    </div>
                @endforelse
            </div>
        </section>
    </main>

    <script src="{{ asset('js/landing.js') }}"></script>
</body>
</html>
