@extends('layouts.admin')

@section('title', 'Resumen administrativo')

@section('content')
    <header class="admin-page-header">
        <p class="admin-page-kicker">Panel</p>
        <h1 class="admin-page-title">Resumen administrativo</h1>
        <p class="admin-page-subtitle">Indicadores clave del torneo, accesos QR, usuarios y actividad reciente.</p>
    </header>

    <section class="admin-kpi-grid">
        @foreach([
            ['Total usuarios', $stats['total_usuarios']],
            ['Usuarios activos', $stats['usuarios_activos']],
            ['Usuarios bloqueados', $stats['usuarios_bloqueados']],
            ['Admins activos', $stats['admins_activos']],
            ['Total QRs', $stats['total_qrs']],
            ['QRs disponibles', $stats['qrs_disponibles']],
            ['QRs usados', $stats['qrs_usados']],
            ['QRs bloqueados', $stats['qrs_bloqueados']],
            ['QRs deshabilitados', $stats['qrs_deshabilitados']],
            ['Equipos activos', $stats['equipos_activos']],
            ['Ligas activas', $stats['ligas_activas']],
            ['Partidos programados', $stats['partidos_programados']],
            ['Predicciones registradas', $stats['predicciones_registradas']],
            ['Notificaciones pendientes', $stats['notificaciones_pendientes']],
        ] as [$label, $value])
            <article class="admin-kpi-card">
                <strong class="admin-kpi-value">{{ $value }}</strong>
                <span class="admin-kpi-label">{{ $label }}</span>
            </article>
        @endforeach
    </section>

    <section class="admin-grid two-columns">
        @foreach($chartData as $chartTitle => $rows)
            <article class="admin-card admin-chart-card">
                <div class="admin-card-header">
                    <div>
                        <h2>{{ $chartTitle }}</h2>
                        <p>Distribucion visual por estado.</p>
                    </div>
                </div>
                @php($total = max(array_sum($rows), 1))
                <div class="admin-chart-bars">
                    @foreach($rows as $label => $value)
                        @php($percent = round(($value / $total) * 100))
                        <div class="admin-chart-bar">
                            <span>{{ $label }}</span>
                            <div><i style="width: {{ $percent }}%"></i></div>
                            <strong>{{ $value }}</strong>
                        </div>
                    @endforeach
                </div>
            </article>
        @endforeach
    </section>

    <section class="admin-grid two-columns">
        <article class="admin-card">
            <div class="admin-card-header">
                <div>
                    <h2>Estado de codigos QR</h2>
                    <p>Lectura rapida del inventario de accesos.</p>
                </div>
            </div>
            <div class="admin-status-board">
                <span><b>{{ $stats['qrs_disponibles'] }}</b><small>Disponibles</small></span>
                <span><b>{{ $stats['qrs_usados'] }}</b><small>Usados</small></span>
                <span><b>{{ $stats['qrs_bloqueados'] }}</b><small>Bloqueados</small></span>
                <span><b>{{ $stats['qrs_deshabilitados'] }}</b><small>Deshabilitados</small></span>
            </div>
        </article>

        <article class="admin-card">
            <div class="admin-card-header">
                <div>
                    <h2>Ranking actual</h2>
                    <p>Top 5 de participantes por puntos.</p>
                </div>
            </div>
            @forelse($ranking as $item)
                <div class="admin-list-row">
                    <strong>#{{ $item->posicion_actual ?? $loop->iteration }} {{ $item->usuario?->nombre ?? 'Usuario' }}</strong>
                    <span>{{ $item->puntos_totales }} pts</span>
                </div>
            @empty
                <div class="admin-empty-state">Aun no hay ranking disponible.</div>
            @endforelse
        </article>
    </section>

    <section class="admin-grid two-columns">
        <article class="admin-card">
            <div class="admin-card-header">
                <div>
                    <h2>Ultimos usuarios registrados</h2>
                    <p>Cuentas creadas mediante acceso QR.</p>
                </div>
            </div>
            <div class="admin-table-wrapper">
                <table class="admin-table compact">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Rol</th>
                            <th>Estado</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ultimosUsuarios as $usuario)
                            <tr>
                                <td>{{ $usuario->nombre }} {{ $usuario->apellido_paterno }}</td>
                                <td>{{ $usuario->email }}</td>
                                <td><span class="role-badge {{ $usuario->rol }}">{{ $usuario->rol }}</span></td>
                                <td><span class="status-badge {{ $usuario->estado }}">{{ $usuario->estado }}</span></td>
                                <td>{{ $usuario->fecha_registro?->format('d/m/Y H:i') ?? $usuario->created_at?->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="admin-empty-state">Sin usuarios registrados.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>

        <article class="admin-card">
            <div class="admin-card-header">
                <div>
                    <h2>Ultimos QRs generados</h2>
                    <p>Accesos creados recientemente.</p>
                </div>
            </div>
            <div class="admin-table-wrapper">
                <table class="admin-table compact">
                    <thead>
                        <tr>
                            <th>Codigo</th>
                            <th>Estado</th>
                            <th>Generado por</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ultimosQrs as $qr)
                            <tr>
                                <td>{{ $qr->codigo }}</td>
                                <td><span class="status-badge {{ $qr->estado }}">{{ $qr->estado }}</span></td>
                                <td>{{ $qr->generadoPor?->nombre ?? 'No registrado' }}</td>
                                <td>{{ $qr->fecha_generacion?->format('d/m/Y H:i') ?? 'No registrada' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="admin-empty-state">Sin QRs generados.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </article>
    </section>

    <section class="admin-grid two-columns">
        <article class="admin-card">
            <div class="admin-card-header">
                <div>
                    <h2>Ultimas predicciones</h2>
                    <p>Actividad reciente de usuarios participantes.</p>
                </div>
            </div>
            @forelse($ultimasPredicciones as $prediccion)
                <div class="admin-list-row">
                    <strong>{{ $prediccion->usuario?->email ?? 'Usuario' }}</strong>
                    <span>{{ $prediccion->resultado_predicho }} / {{ $prediccion->estado }}</span>
                </div>
            @empty
                <div class="admin-empty-state">No hay predicciones recientes.</div>
            @endforelse
        </article>

        <article class="admin-card">
            <div class="admin-card-header">
                <div>
                    <h2>Ultimas notificaciones</h2>
                    <p>Comunicaciones creadas o programadas.</p>
                </div>
            </div>
            @forelse($ultimasNotificaciones as $notificacion)
                <div class="admin-list-row">
                    <strong>{{ $notificacion->titulo }}</strong>
                    <span>{{ $notificacion->estado }}</span>
                </div>
            @empty
                <div class="admin-empty-state">No hay notificaciones recientes.</div>
            @endforelse
        </article>
    </section>

    <section class="admin-card">
        <div class="admin-card-header">
            <div>
                <h2>Proximos partidos</h2>
                <p>Agenda programada mas cercana.</p>
            </div>
        </div>
        <div class="admin-table-wrapper">
            <table class="admin-table compact">
                <thead>
                    <tr>
                        <th>Partido</th>
                        <th>Liga</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($proximosPartidos as $partido)
                        <tr>
                            <td>{{ $partido->equipoLocal?->nombre }} vs {{ $partido->equipoVisitante?->nombre }}</td>
                            <td>{{ $partido->liga?->nombre ?? 'Sin liga' }}</td>
                            <td>{{ $partido->fecha_partido?->format('d/m/Y H:i') }}</td>
                            <td><span class="status-badge {{ $partido->estado }}">{{ $partido->estado }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="admin-empty-state">No hay partidos programados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="admin-card">
        <div class="admin-card-header">
            <div>
                <h2>Accesos rapidos</h2>
                <p>Operaciones frecuentes del panel.</p>
            </div>
        </div>
        <div class="admin-quick-grid">
            <a class="admin-quick-card" href="{{ route('admin.codigos_qr.index') }}">Generar QRs</a>
            <a class="admin-quick-card" href="{{ route('admin.usuarios.index') }}">Administrar usuarios</a>
            <a class="admin-quick-card" href="{{ route('admin.equipos.index') }}">Gestionar equipos</a>
            <a class="admin-quick-card" href="{{ route('admin.ligas.index') }}">Gestionar ligas</a>
            <a class="admin-quick-card" href="{{ route('admin.partidos.index') }}">Gestionar partidos</a>
            <a class="admin-quick-card" href="{{ route('admin.predicciones.index') }}">Ver predicciones</a>
            <a class="admin-quick-card" href="{{ route('admin.ranking.index') }}">Ver ranking</a>
            <a class="admin-quick-card" href="{{ route('admin.premios.index') }}">Gestionar premios</a>
            <a class="admin-quick-card" href="{{ route('admin.notificaciones.index') }}">Notificaciones</a>
            <a class="admin-quick-card" href="{{ route('home') }}">Ver landing</a>
        </div>
    </section>
@endsection
