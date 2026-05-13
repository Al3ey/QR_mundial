<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - Códigos QR</title>
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body class="admin-page">
    <header class="app-topbar admin-topbar">
        <a class="app-logo" href="{{ route('home') }}">Mundial QR</a>

        <nav class="app-actions" aria-label="Navegación admin">
            <a class="btn btn-outline app-action-btn" href="{{ route('home') }}">Landing</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-primary app-action-btn" type="submit">Cerrar sesión</button>
            </form>
        </nav>
    </header>

    <main class="admin-shell">
        <section class="admin-header reveal">
            <div>
                <p class="panel-kicker">Administración del torneo</p>
                <h1>Panel Admin - Códigos QR</h1>
                <p>Genera, controla y revisa los accesos únicos del torneo.</p>
            </div>
            <div class="admin-header-badge" aria-hidden="true">
                <span>QR</span>
                <strong>{{ $codigos->count() }}</strong>
                <small>códigos</small>
            </div>
        </section>

        <section class="admin-card reveal">
            <div class="admin-card-heading">
                <div>
                    <h2>Generar nuevos accesos</h2>
                    <p>Crea lotes de QRs únicos para entregar con los llaveros personalizados.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.codigos_qr.generar') }}" class="admin-generate-form">
                @csrf

                <div class="admin-field">
                    <label for="cantidad">Cantidad de QRs</label>
                    <input id="cantidad" type="number" name="cantidad" min="1" max="100" required placeholder="Ej. 10">
                    @error('cantidad')
                        <p class="admin-field-error">{{ $message }}</p>
                    @enderror
                </div>

                <button class="btn btn-primary" type="submit">Generar QRs</button>
            </form>
        </section>

        @if(session('codigos_generados'))
            <section class="admin-card reveal">
                <div class="admin-card-heading">
                    <div>
                        <h2>QRs generados</h2>
                        <p>Comparte estas URLs con cuidado. Cada código solo puede registrarse una vez.</p>
                    </div>
                </div>

                <div class="generated-qr-grid">
                    @foreach(session('codigos_generados') as $qr)
                        <article class="generated-qr-card">
                            <span class="generated-label">Código</span>
                            <strong>{{ $qr['codigo'] }}</strong>
                            <a href="{{ $qr['url'] }}" target="_blank" rel="noopener">{{ $qr['url'] }}</a>
                            <a class="btn btn-outline btn-full" href="{{ $qr['url'] }}" target="_blank" rel="noopener">Abrir URL</a>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        <section class="admin-card reveal">
            <div class="admin-card-heading">
                <div>
                    <h2>Listado de códigos</h2>
                    <p>Estado de los accesos, usuario vinculado y fecha de uso.</p>
                </div>
            </div>

            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Estado</th>
                            <th>Usuario asociado</th>
                            <th>Fecha de uso</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($codigos as $codigo)
                            @php
                                $estado = strtolower($codigo->estado);
                            @endphp
                            <tr>
                                <td>
                                    <strong class="qr-code-text">{{ $codigo->codigo }}</strong>
                                </td>
                                <td>
                                    <span class="status-badge status-{{ $estado }}">{{ $codigo->estado }}</span>
                                </td>
                                <td>
                                    @if($codigo->usuario)
                                        <span class="admin-user-name">{{ $codigo->usuario->nombre }} {{ $codigo->usuario->apellido_paterno }}</span>
                                    @else
                                        <span class="admin-muted">Sin usuario</span>
                                    @endif
                                </td>
                                <td>{{ $codigo->fecha_uso?->format('d/m/Y H:i') ?? 'No usado' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="admin-empty">Todavía no hay códigos QR generados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <script src="{{ asset('js/landing.js') }}"></script>
</body>
</html>
