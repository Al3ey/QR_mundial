<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mundial QR Admin')</title>
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body class="admin-page">
    @php
        $adminUser = auth()->user();
        $adminName = trim(($adminUser->nombre ?? '').' '.($adminUser->apellido_paterno ?? ''));
        $initial = strtoupper(substr($adminUser->nombre ?? 'A', 0, 1));
        $navSections = [
            'PANEL' => [
                ['label' => 'Resumen', 'route' => 'admin.dashboard', 'icon' => 'M4 5h16M4 12h10M4 19h16'],
            ],
            'SEGURIDAD' => [
                ['label' => 'Usuarios', 'route' => 'admin.usuarios.index', 'icon' => 'M16 21v-2a4 4 0 0 0-8 0v2M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8'],
                ['label' => 'Logs / Auditoria', 'route' => 'admin.logs.index', 'icon' => 'M5 4h14v16H5zM8 8h8M8 12h8M8 16h5'],
            ],
            'ACCESOS QR' => [
                ['label' => 'Codigos QR', 'route' => 'admin.codigos_qr.index', 'icon' => 'M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM15 15h2v2h-2zM18 18h2v2h-2z'],
            ],
            'TORNEO' => [
                ['label' => 'Equipos', 'route' => 'admin.equipos.index', 'icon' => 'M12 3l8 4-8 4-8-4 8-4zM4 11l8 4 8-4M4 16l8 4 8-4'],
                ['label' => 'Ligas', 'route' => 'admin.ligas.index', 'icon' => 'M5 5h14v14H5zM8 9h8M8 13h8M8 17h5'],
                ['label' => 'Partidos', 'route' => 'admin.partidos.index', 'icon' => 'M8 7V3m8 4V3M4 11h16M5 5h14v16H5z'],
            ],
            'COMPETENCIA' => [
                ['label' => 'Predicciones', 'route' => 'admin.predicciones.index', 'icon' => 'M6 17l4-4 3 3 5-7M5 21h14'],
                ['label' => 'Ranking', 'route' => 'admin.ranking.index', 'icon' => 'M8 21V10M12 21V3M16 21v-7'],
                ['label' => 'Premio', 'route' => 'admin.premios.index', 'icon' => 'M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0z'],
                ['label' => 'Notificaciones', 'route' => 'admin.notificaciones.index', 'icon' => 'M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4'],
            ],
            'SISTEMA' => [
                ['label' => 'Landing', 'route' => 'home', 'icon' => 'M3 12l9-9 9 9M5 10v10h14V10'],
            ],
        ];
    @endphp

    <div class="admin-shell">
        <aside class="admin-sidebar">
            <a class="admin-brand" href="{{ route('admin.dashboard') }}">
                <span class="admin-brand-mark">QR</span>
                <span>
                    <span class="admin-brand-title">Mundial QR Admin</span>
                    <span class="admin-brand-subtitle">Torneo, accesos y ranking</span>
                </span>
            </a>

            @foreach($navSections as $section => $items)
                <div class="admin-sidebar-section">
                    <p class="admin-sidebar-title">{{ $section }}</p>
                    @foreach($items as $item)
                        @if($item['disabled'] ?? false)
                            <span class="admin-sidebar-link disabled">
                                {{ $item['label'] }}
                                <small>Proximamente</small>
                            </span>
                        @else
                            <a class="admin-sidebar-link {{ request()->routeIs($item['route']) || request()->routeIs(str_replace('.index', '.*', $item['route'])) ? 'active' : '' }}" href="{{ route($item['route']) }}">
                                <span class="admin-sidebar-link-main">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $item['icon'] ?? 'M4 12h16' }}"/></svg>
                                    {{ $item['label'] }}
                                </span>
                            </a>
                        @endif
                    @endforeach
                </div>
            @endforeach
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <div class="admin-topbar-left">
                    <span>Acceso / Panel administrativo</span>
                    <strong>@yield('title', 'Panel administrativo')</strong>
                </div>
                <div class="admin-topbar-actions">
                    <a class="admin-button admin-button-muted" href="{{ route('home') }}">Landing</a>
                    <div class="admin-user-chip">
                        <span class="admin-user-avatar">{{ $initial }}</span>
                        <span class="admin-user-meta">
                            <strong>{{ $adminName ?: $adminUser->email }}</strong>
                            <small>Rol ADMIN</small>
                        </span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="admin-button admin-button-primary" type="submit">Cerrar sesion</button>
                    </form>
                </div>
            </header>

            <section class="admin-content">
                @if(session('success'))
                    <div class="admin-alert success">{{ session('success') }}</div>
                @endif

                @if($errors->any())
                    <div class="admin-alert error">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @yield('content')
            </section>
        </div>
    </div>

    <script src="{{ asset('js/landing.js') }}"></script>
</body>
</html>
