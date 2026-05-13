<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mundial QR | Predicciones del Mundial</title>

    <meta name="description" content="Sistema de predicciones deportivas mediante llaveros con QR único. Predice partidos, suma puntos y compite por un cupón de cafetería.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800;900&family=Oswald:wght@600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body>

    <nav class="navigation-wrapper">
        <div class="navigation-container">
            <a href="{{ url('/') }}" class="navigation-logo">
                Mundial QR
            </a>

            <div class="navigation-desktop-menu">
                <a href="{{ url('/') }}" class="navigation-link">Inicio</a>
                <a href="#como-funciona" class="navigation-link">Cómo funciona</a>
                <a href="#reglas" class="navigation-link">Reglas</a>
                <a href="#ranking" class="navigation-link">Ranking</a>
                <a href="#premio" class="navigation-link">Premio</a>

                @auth
                    @if(auth()->user()->rol === 'admin')
                        <a href="{{ url('/admin/codigos-qr') }}" class="navigation-login-btn btn btn-primary">
                            Panel Admin
                        </a>
                    @else
                        <a href="{{ url('/dashboard') }}" class="navigation-login-btn btn btn-primary">
                            Mi Panel
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="navigation-login-btn btn btn-primary">
                        Iniciar sesión
                    </a>
                @endauth
            </div>

            <button id="mobileToggle" aria-expanded="false" aria-label="Abrir menú" class="navigation-mobile-toggle">
                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <path d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
    </nav>

    <div id="mobileOverlay" class="navigation-mobile-overlay">
        <div class="navigation-mobile-header">
            <a href="{{ url('/') }}" class="navigation-logo">Mundial QR</a>

            <button id="mobileClose" aria-label="Cerrar menú" class="navigation-mobile-close">
                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <path d="M18 6L6 18M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <div class="navigation-mobile-content">
            <div class="navigation-mobile-links">
                <a href="{{ url('/') }}" class="navigation-mobile-link">Inicio</a>
                <a href="#como-funciona" class="navigation-mobile-link">Cómo funciona</a>
                <a href="#reglas" class="navigation-mobile-link">Reglas</a>
                <a href="#ranking" class="navigation-mobile-link">Ranking</a>
                <a href="#premio" class="navigation-mobile-link">Premio</a>

                @auth
                    @if(auth()->user()->rol === 'admin')
                        <a href="{{ url('/admin/codigos-qr') }}" class="navigation-mobile-link">Panel Admin</a>
                    @else
                        <a href="{{ url('/dashboard') }}" class="navigation-mobile-link">Mi Panel</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="navigation-mobile-link">Iniciar sesión</a>
                @endauth
            </div>
        </div>
    </div>

    <main>
        <section class="hero-section">
            <video
                autoplay
                muted
                loop
                playsinline
                poster="https://images.pexels.com/videos/31511489/pictures/preview-0.jpg"
                src="https://videos.pexels.com/video-files/31511489/13433787_640_360_30fps.mp4"
                class="hero-bg-video">
            </video>

            <div class="hero-overlay"></div>

            <div class="hero-container">
                <div class="hero-content">
                    <div class="hero-badge">
                        <span>Mundial QR 2026</span>
                    </div>

                    <h1 class="hero-title">
                        Escanea tu QR, predice los partidos y sube en el ranking
                    </h1>

                    <p class="hero-subtitle">
                        Cada llavero tiene un QR único. Regístrate una sola vez, realiza tus predicciones,
                        suma puntos por tus aciertos y compite por un cupón para cafetería.
                    </p>

                    <div class="hero-actions">
                        @auth
                            @if(auth()->user()->rol === 'admin')
                                <a href="{{ url('/admin/codigos-qr') }}" class="btn btn-primary btn-lg">Ir al panel admin</a>
                            @else
                                <a href="{{ url('/dashboard') }}" class="btn btn-primary btn-lg">Ir a mi panel</a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Iniciar sesión</a>
                        @endauth

                        <a href="#como-funciona" class="btn btn-outline btn-lg">Ver cómo funciona</a>
                    </div>
                </div>

                <div class="hero-visual">
                    <div class="keyring-mockup">
                        <div class="keyring-ring"></div>

                        <div class="keyring-card">
                            <div class="qr-container">
                                <svg xmlns="http://www.w3.org/2000/svg" width="90" height="90" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <rect width="5" height="5" x="3" y="3" rx="1"></rect>
                                    <rect width="5" height="5" x="16" y="3" rx="1"></rect>
                                    <rect width="5" height="5" x="3" y="16" rx="1"></rect>
                                    <path d="M21 16h-3a2 2 0 0 0-2 2v3m5 0v.01M12 7v3a2 2 0 0 1-2 2H7m-4 0h.01M12 3h.01M12 16v.01M16 12h1m4 0v.01M12 21v-1"></path>
                                </svg>
                            </div>

                            <div class="keyring-label">
                                TU ACCESO ÚNICO
                            </div>
                        </div>
                    </div>

                    <div class="scoreboard-widget">
                        <div class="scoreboard-header">
                            PREDICCIONES 2026
                        </div>

                        <div class="scoreboard-main">
                            <div class="team">ARG</div>
                            <div class="score">2 - 1</div>
                            <div class="team">BRA</div>
                        </div>

                        <div class="scoreboard-status">
                            EN VIVO
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="como-funciona" class="how-it-works">
            <div class="section-container">
                <div class="section-header">
                    <h2 class="section-title">¿Cómo funciona?</h2>
                    <p class="section-subtitle">
                        Sigue estos 4 pasos para entrar al torneo de predicciones.
                    </p>
                </div>

                <div class="steps-grid">
                    <div class="step-card">
                        <div class="step-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12.4 2.7a2.5 2.5 0 0 1 3.4 0l5.5 5.5a2.5 2.5 0 0 1 0 3.4l-3.7 3.7a2.5 2.5 0 0 1-3.4 0L8.7 9.8a2.5 2.5 0 0 1 0-3.4z"></path>
                                <path d="M14 7l3 3m-7.6.6l-6.8 6.8A2 2 0 0 0 2 18.8V21a1 1 0 0 0 1 1h3"></path>
                            </svg>
                        </div>
                        <h3 class="step-title">1. Recibe tu llavero</h3>
                        <p class="section-content">
                            Cada participante recibe un llavero personalizado con un código QR único.
                        </p>
                    </div>

                    <div class="step-card">
                        <div class="step-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect width="5" height="5" x="7" y="7" rx="1"></rect>
                                <path d="M17 12v4a1 1 0 0 1-1 1h-4m5-14h2a2 2 0 0 1 2 2v2m-4 1V7m4 10v2a2 2 0 0 1-2 2h-2M3 7V5a2 2 0 0 1 2-2h2m0 14h.01M7 21H5a2 2 0 0 1-2-2v-2"></path>
                            </svg>
                        </div>
                        <h3 class="step-title">2. Escanea el QR</h3>
                        <p class="section-content">
                            El QR te lleva al registro exclusivo. Solo puede utilizarse una vez.
                        </p>
                    </div>

                    <div class="step-card">
                        <div class="step-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect width="14" height="14" x="5" y="5" rx="2"></rect>
                                <path d="M9 12h6M12 9v6"></path>
                            </svg>
                        </div>
                        <h3 class="step-title">3. Predice partidos</h3>
                        <p class="section-content">
                            Elige tus marcadores antes de que inicie cada partido del torneo.
                        </p>
                    </div>

                    <div class="step-card">
                        <div class="step-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 17v4M4 22h16"></path>
                                <path d="M6 9a6 6 0 0 0 12 0V3H6z"></path>
                                <path d="M6 5H4.5a2.5 2.5 0 0 0 0 5H6M18 5h1.5a2.5 2.5 0 0 1 0 5H18"></path>
                            </svg>
                        </div>
                        <h3 class="step-title">4. Sube en el ranking</h3>
                        <p class="section-content">
                            Gana puntos por tus aciertos y compite por el primer lugar.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section id="reglas" class="game-rules">
            <div class="section-container">
                <div class="section-header">
                    <h2 class="section-title">Reglas del juego</h2>
                    <p class="section-subtitle">
                        Todo funciona con un QR único, una cuenta y predicciones limpias.
                    </p>
                </div>

                <div class="rules-grid">
                    <div class="rule-item">
                        <div class="rule-dot"></div>
                        <p class="section-content">Solo puedes registrarte mediante un QR válido.</p>
                    </div>

                    <div class="rule-item">
                        <div class="rule-dot"></div>
                        <p class="section-content">Cada QR se usa una sola vez.</p>
                    </div>

                    <div class="rule-item">
                        <div class="rule-dot"></div>
                        <p class="section-content">Cada usuario puede hacer una predicción por partido.</p>
                    </div>

                    <div class="rule-item">
                        <div class="rule-dot"></div>
                        <p class="section-content">Las predicciones se bloquean cuando inicia el partido.</p>
                    </div>

                    <div class="rule-item">
                        <div class="rule-dot"></div>
                        <p class="section-content">Los puntos se asignan según la precisión del resultado.</p>
                    </div>

                    <div class="rule-item">
                        <div class="rule-dot"></div>
                        <p class="section-content">El primer lugar del ranking gana un cupón para cafetería.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="puntos" class="points-system">
            <div class="section-container">
                <div class="section-header">
                    <h2 class="section-title">Sistema de puntos</h2>
                    <p class="section-subtitle">
                        Mientras más precisa sea tu predicción, más puntos sumas.
                    </p>
                </div>

                <div class="points-grid">
                    <div class="point-card highlight">
                        <div class="point-value">+5</div>
                        <h3 class="step-title">Resultado exacto</h3>
                        <p class="section-content">Adivina el marcador final perfecto.</p>
                    </div>

                    <div class="point-card">
                        <div class="point-value">+3</div>
                        <h3 class="step-title">Ganador correcto</h3>
                        <p class="section-content">Acierta qué equipo gana el partido.</p>
                    </div>

                    <div class="point-card">
                        <div class="point-value">+3</div>
                        <h3 class="step-title">Empate correcto</h3>
                        <p class="section-content">Predice correctamente un empate.</p>
                    </div>

                    <div class="point-card">
                        <div class="point-value">+1</div>
                        <h3 class="step-title">Diferencia de goles</h3>
                        <p class="section-content">Acierta la ventaja del ganador.</p>
                    </div>

                    <div class="point-card error">
                        <div class="point-value">0</div>
                        <h3 class="step-title">Incorrecta</h3>
                        <p class="section-content">Sin puntos por predicción fallida.</p>
                    </div>

                    <div class="point-card">
                        <div class="point-value">🔥</div>
                        <h3 class="step-title">Cada partido cuenta</h3>
                        <p class="section-content">El ranking puede cambiar en cualquier fecha.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="ranking" class="live-ranking">
            <div class="ranking-wrapper">
                <div class="ranking-featured">
                    <div class="trophy-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="72" height="72" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6M18 9h1.5a2.5 2.5 0 0 0 0-5H18M4 22h16M10 14.66V17c0 .55.45 1 1 1h2c.55 0 1-.45 1-1v-2.34c3.27-.64 5.5-3.55 5.5-6.66V3H4v5c0 3.11 2.23 6.02 5.5 6.66Z"></path>
                        </svg>
                    </div>

                    <h2 class="section-title">Ranking en vivo</h2>
                    <p class="section-subtitle">
                        Consulta tu posición, revisa tus puntos y compite hasta el último partido del torneo.
                    </p>
                </div>

                <div class="leaderboard">
                    <div class="leaderboard-item gold">
                        <div class="rank">1</div>
                        <div class="user-info">
                            <span class="user-name">Usuario Estrella</span>
                            <span class="badge">LÍDER</span>
                        </div>
                        <div class="user-points">45 pts</div>
                    </div>

                    <div class="leaderboard-item silver">
                        <div class="rank">2</div>
                        <div class="user-info">
                            <span class="user-name">Hincha Dorado</span>
                        </div>
                        <div class="user-points">39 pts</div>
                    </div>

                    <div class="leaderboard-item bronze">
                        <div class="rank">3</div>
                        <div class="user-info">
                            <span class="user-name">QR Campeón</span>
                        </div>
                        <div class="user-points">32 pts</div>
                    </div>
                </div>
            </div>
        </section>

        <section id="notificaciones" class="notifications-section">
            <div class="section-container">
                <div class="section-header">
                    <h2 class="section-title">Sigue equipos y recibe avisos</h2>
                    <p class="section-subtitle">
                        No te pierdas partidos importantes ni predicciones pendientes.
                    </p>
                </div>

                <div class="notif-grid">
                    <div class="notif-card">
                        <div class="notif-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M10.268 21a2 2 0 0 0 3.464 0M11.68 2.009A6 6 0 0 0 6 8c0 4.499-1.411 5.956-2.738 7.326A1 1 0 0 0 4 17h16a1 1 0 0 0 .74-1.673c-.824-.85-1.678-1.731-2.21-3.348"></path>
                                <circle cx="18" cy="5" r="3"></circle>
                            </svg>
                        </div>
                        <div>
                            <h3 class="step-title">Partido cercano</h3>
                            <p class="section-content">Recibe avisos antes de que jueguen tus equipos favoritos.</p>
                        </div>
                    </div>

                    <div class="notif-card">
                        <div class="notif-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <circle cx="12" cy="12" r="1"></circle>
                            </svg>
                        </div>
                        <div>
                            <h3 class="step-title">Partido en vivo</h3>
                            <p class="section-content">Consulta el estado del partido y los resultados actualizados.</p>
                        </div>
                    </div>

                    <div class="notif-card">
                        <div class="notif-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 3v7M12 14v1"></path>
                                <path d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="step-title">Recordatorio</h3>
                            <p class="section-content">Te avisará cuando tengas predicciones pendientes.</p>
                        </div>
                    </div>

                    <div class="notif-card">
                        <div class="notif-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 12a9 9 0 0 0-9-9a9.75 9.75 0 0 0-6.74 2.74L3 8"></path>
                                <path d="M3 3v5h5m-5 4a9 9 0 0 0 9 9a9.75 9.75 0 0 0 6.74-2.74L21 16"></path>
                                <path d="M16 16h5v5"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="step-title">Ranking actualizado</h3>
                            <p class="section-content">Recibe avisos cuando el ranking cambie por nuevos resultados.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="premio" class="final-prize">
            <div class="prize-spotlight">
                <div class="prize-content">
                    <div class="prize-tag">El gran premio</div>

                    <h2 class="section-title">Premio final</h2>

                    <p class="section-content">
                        El primer lugar del ranking recibirá un cupón especial para cafetería.
                    </p>

                    <div class="prize-card">
                        <div class="prize-visual">
                            <svg xmlns="http://www.w3.org/2000/svg" width="86" height="86" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                <path d="M17 8h1a4 4 0 1 1 0 8h-1"></path>
                                <path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z"></path>
                                <path d="M6 2v2M10 2v2M14 2v2"></path>
                            </svg>
                        </div>

                        <div class="prize-info">
                            <span class="prize-title">Cupón cafetería</span>
                            <span class="prize-desc">Premio único para el campeón del ranking.</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="cta-final">
            <div class="section-container">
                <div class="cta-card">
                    <div class="cta-content">
                        <h2 class="section-title">¿Ya tienes tu llavero con QR?</h2>

                        <p class="section-content">
                            Escanéalo para registrarte o inicia sesión si ya formas parte del juego.
                        </p>

                        <div class="cta-form-wrapper">
                            <div class="login-card">
                                <h3 class="step-title">Entrar al juego</h3>

                                <p class="section-content">
                                    Continúa con tus predicciones y revisa tu posición en el ranking.
                                </p>

                                @auth
                                    @if(auth()->user()->rol === 'admin')
                                        <a href="{{ url('/admin/codigos-qr') }}" class="btn btn-primary btn-lg btn-full">
                                            Ir al panel admin
                                        </a>
                                    @else
                                        <a href="{{ url('/dashboard') }}" class="btn btn-primary btn-lg btn-full">
                                            Ir a mi panel
                                        </a>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg btn-full">
                                        Iniciar sesión
                                    </a>
                                @endauth

                                <div class="login-footer">
                                    <p class="section-content">
                                        El registro solo está disponible mediante QR.
                                    </p>

                                    <a href="#" class="btn-link">Volver al inicio</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <footer class="footer-root">
        <div class="footer-container">
            <div class="footer-grid">
                <div class="footer-column">
                    <div class="footer-logo-wrapper">
                        <div class="footer-logo-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24">
                                <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                    <path d="M3 12a9 9 0 1 0 18 0a9 9 0 1 0-18 0"></path>
                                    <path d="m12 7l4.76 3.45L15 16H9l-1.76-5.55zm0 0V3m3 13l2.5 3m-.74-8.55L20.5 9M9.06 16.05L6.5 19m.74-8.55L3.5 9"></path>
                                </g>
                            </svg>
                        </div>

                        <span class="footer-logo-text">Mundial QR</span>
                    </div>

                    <p class="footer-description section-content">
                        Tu entrada exclusiva al torneo de predicciones. Escanea tu llavero, pronostica resultados y compite por el gran premio final.
                    </p>

                    <div class="footer-social-links">
                        <a href="#" class="footer-social-btn" aria-label="Instagram">IG</a>
                        <a href="#" class="footer-social-btn" aria-label="Facebook">FB</a>
                        <a href="#" class="footer-social-btn" aria-label="TikTok">TK</a>
                    </div>
                </div>

                <div class="footer-column">
                    <h2 class="footer-title">Navegación</h2>

                    <nav class="footer-nav-list">
                        <a href="#" class="footer-link section-content">Inicio</a>
                        <a href="#como-funciona" class="footer-link section-content">¿Cómo funciona?</a>
                        <a href="#reglas" class="footer-link section-content">Reglas del juego</a>
                        <a href="#ranking" class="footer-link section-content">Ranking en vivo</a>
                        <a href="#premio" class="footer-link section-content">Premio final</a>
                    </nav>
                </div>

                <div class="footer-column">
                    <h2 class="footer-title">Soporte</h2>

                    <div class="footer-support-info">
                        <p class="section-content">¿Tienes dudas sobre tu QR?</p>

                        <a href="mailto:soporte@mundialqr.com" class="footer-link section-content">
                            soporte@mundialqr.com
                        </a>

                        <div class="footer-award-badge">
                            <div class="footer-award-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 24 24">
                                    <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2">
                                        <path d="M10 14.66v1.626a2 2 0 0 1-.976 1.696A5 5 0 0 0 7 21.978m7-7.318v1.626a2 2 0 0 0 .976 1.696A5 5 0 0 1 17 21.978M18 9h1.5a1 1 0 0 0 0-5H18M4 22h16"></path>
                                        <path d="M6 9a6 6 0 0 0 12 0V3a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1zm0 0H4.5a1 1 0 0 1 0-5H6"></path>
                                    </g>
                                </svg>
                            </div>

                            <div class="footer-award-text">
                                <span class="footer-award-label">Premio mayor</span>
                                <span class="footer-award-value">Cupón Cafetería</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="footer-copyright section-content">
                    © 2026 Mundial QR. Todos los derechos reservados. No afiliado con FIFA.
                </div>

                <div class="footer-legal-links">
                    <a href="#" class="footer-legal-link section-content">Términos</a>
                    <a href="#" class="footer-legal-link section-content">Privacidad</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/landing.js') }}"></script>
</body>
</html>
