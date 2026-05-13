<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personaliza tu experiencia | Mundial QR</title>
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body class="onboarding-page">
    <main class="onboarding-card">
        <header class="onboarding-header">
            <a class="auth-logo" href="{{ route('home') }}">Mundial QR</a>
            <p class="panel-kicker">Primeros ajustes</p>
            <h1 class="onboarding-title">Personaliza tu experiencia</h1>
            <p class="onboarding-subtitle">Configura tus selecciones favoritas y recibe avisos importantes durante el torneo.</p>

            <div class="onboarding-progress" aria-hidden="true">
                <span class="onboarding-progress-bar"></span>
            </div>
        </header>

        @if ($errors->any())
            <div class="auth-error-box" role="alert">
                <strong>Revisa tus preferencias</strong>
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('onboarding.store') }}" class="onboarding-form" data-auth-form data-onboarding-form>
            @csrf

            <section class="onboarding-step" data-onboarding-step>
                <div class="onboarding-step-heading">
                    <span>01</span>
                    <h2 class="onboarding-step-title">¿Cuál es tu selección favorita?</h2>
                </div>

                <select class="onboarding-select" name="id_equipo_favorito">
                    <option value="">Elegir después</option>
                    @foreach ($equipos as $equipo)
                        <option value="{{ $equipo->id_equipo }}" @selected(old('id_equipo_favorito', $usuario->id_equipo_favorito) == $equipo->id_equipo)>
                            {{ $equipo->bandera ? $equipo->bandera.' ' : '' }}{{ $equipo->nombre }}{{ $equipo->codigo_fifa ? ' · '.$equipo->codigo_fifa : '' }}
                        </option>
                    @endforeach
                </select>
            </section>

            <section class="onboarding-step" data-onboarding-step>
                <div class="onboarding-step-heading">
                    <span>02</span>
                    <h2 class="onboarding-step-title">¿Qué selecciones quieres seguir?</h2>
                </div>

                <input class="onboarding-search" type="search" placeholder="Buscar selección..." data-onboarding-search data-target="[data-team-option]">

                <div class="onboarding-grid">
                    @php
                        $equiposSeleccionados = collect(old('equipos_seguidos', $usuario->equiposSeguidos()->pluck('equipos.id_equipo')->all()))->map(fn ($id) => (string) $id)->all();
                    @endphp
                    @foreach ($equipos as $equipo)
                        <label class="onboarding-checkbox-card" data-onboarding-check data-team-option data-search-text="{{ strtolower($equipo->nombre.' '.$equipo->codigo_fifa) }}">
                            <input type="checkbox" name="equipos_seguidos[]" value="{{ $equipo->id_equipo }}" @checked(in_array((string) $equipo->id_equipo, $equiposSeleccionados, true))>
                            <span class="onboarding-option">
                                <strong>{{ $equipo->bandera ?: 'QR' }}</strong>
                                <span>{{ $equipo->nombre }}</span>
                                <small>{{ $equipo->codigo_fifa ?: 'Selección' }}</small>
                            </span>
                        </label>
                    @endforeach
                </div>
            </section>

            <section class="onboarding-step" data-onboarding-step>
                <div class="onboarding-step-heading">
                    <span>03</span>
                    <h2 class="onboarding-step-title">¿Qué torneos quieres seguir?</h2>
                </div>

                <div class="onboarding-grid onboarding-grid-compact">
                    @php
                        $ligasSeleccionadas = collect(old('ligas_seguidas', $usuario->ligasSeguidas()->pluck('ligas.id_liga')->all()))->map(fn ($id) => (string) $id)->all();
                    @endphp
                    @foreach ($ligas as $liga)
                        <label class="onboarding-checkbox-card" data-onboarding-check>
                            <input type="checkbox" name="ligas_seguidas[]" value="{{ $liga->id_liga }}" @checked(in_array((string) $liga->id_liga, $ligasSeleccionadas, true))>
                            <span class="onboarding-option">
                                <strong>🏆</strong>
                                <span>{{ $liga->nombre }}</span>
                                <small>{{ $liga->fecha_inicio ? \Illuminate\Support\Str::of($liga->fecha_inicio)->substr(0, 4) : 'Torneo' }}</small>
                            </span>
                        </label>
                    @endforeach
                </div>
            </section>

            <section class="onboarding-step" data-onboarding-step>
                <div class="onboarding-step-heading">
                    <span>04</span>
                    <h2 class="onboarding-step-title">Notificaciones</h2>
                </div>

                <div class="onboarding-grid onboarding-grid-compact">
                    @foreach ([
                        'notifica_partido_cercano' => 'Avisarme cuando un partido esté cerca.',
                        'notifica_partido_en_vivo' => 'Avisarme cuando un partido esté en vivo.',
                        'notifica_prediccion_pendiente' => 'Recordarme predicciones pendientes.',
                        'notifica_ranking' => 'Avisarme cuando el ranking se actualice.',
                    ] as $campo => $label)
                        <label class="onboarding-checkbox-card" data-onboarding-check>
                            <input type="checkbox" name="{{ $campo }}" value="1" @checked(old($campo, $usuario->{$campo} ?? true))>
                            <span class="onboarding-option onboarding-option-text">
                                <strong>✓</strong>
                                <span>{{ $label }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
            </section>

            <section class="onboarding-step" data-onboarding-step>
                <div class="onboarding-step-heading">
                    <span>05</span>
                    <h2 class="onboarding-step-title">Recordatorio de predicciones</h2>
                </div>

                <select class="onboarding-select" name="recordatorio_prediccion_minutos">
                    <option value="">Sin recordatorio</option>
                    <option value="30" @selected(old('recordatorio_prediccion_minutos', $usuario->recordatorio_prediccion_minutos) == 30)>30 minutos antes</option>
                    <option value="60" @selected(old('recordatorio_prediccion_minutos', $usuario->recordatorio_prediccion_minutos) == 60)>1 hora antes</option>
                    <option value="180" @selected(old('recordatorio_prediccion_minutos', $usuario->recordatorio_prediccion_minutos) == 180)>3 horas antes</option>
                    <option value="1440" @selected(old('recordatorio_prediccion_minutos', $usuario->recordatorio_prediccion_minutos) == 1440)>1 día antes</option>
                </select>
            </section>

            <div class="onboarding-actions">
                <button class="onboarding-button onboarding-button-primary" type="submit" data-submit-button>
                    <span data-submit-text>Guardar preferencias</span>
                </button>
            </div>
        </form>

        <form method="POST" action="{{ route('onboarding.skip') }}" class="onboarding-skip-form">
            @csrf
            <button class="onboarding-button onboarding-button-muted" type="submit">Omitir por ahora</button>
        </form>
    </main>

    <script src="{{ asset('js/landing.js') }}"></script>
</body>
</html>
