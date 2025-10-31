<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LinkedIn</title>
    <link rel="stylesheet" href="{{ asset('css/inicio.css') }}">
</head>
<body>

    <header class="linkedin-header">
        <div class="header-left">
            <div class="linkedin-logo">Linkedin</div>
            <div class="search-bar">
                <span class="search-icon">🔍</span>
                <input type="text" placeholder="Buscar">
            </div>
        </div>

        <nav class="header-center">
            <div class="nav-item active"><span class="nav-icon">🏠</span><span class="nav-text">Inicio</span></div>
            <div class="nav-item"><span class="nav-icon">👥</span><span class="nav-text">Mi red</span></div>
            <div class="nav-item"><span class="nav-icon">💼</span><span class="nav-text">Empleos</span></div>
            <div class="nav-item"><span class="nav-icon">💬</span><span class="nav-text">Mensajes</span></div>
            <div class="nav-item"><span class="nav-icon">🔔</span><span class="nav-text">Notificaciones</span></div>
            <div class="nav-item"><span class="nav-icon">👤</span><span class="nav-text">Yo</span></div>
        </nav>

        <div class="header-right">
            <div class="nav-item vertical-separator"><span class="nav-icon">🌐</span><span class="nav-text">Para negocios</span></div>
            <div class="nav-item premium-btn"><span class="nav-text">Probar Premium</span><span class="nav-amount">por 0 MXN</span></div>
        </div> </div>

    </header>

    <!-- CONTENIDO PRINCIPAL -->
    <main class="linkedin-main">
        <!-- Columna izquierda -->
        <aside class="left-sidebar">
            <div class="profile-card">
                <div class="profile-photo">M</div>
                <h2>Demeza Cruz...</h2>
                <p>Culiacán Rosales, Sinaloa</p>
                <button class="experience-btn">+ Experiencia</button>
                <a href="{{ route('logout') }}">Cerrar sesión</a>
            </div>

            <div class="sidebar-section">
                <p><strong>Contactos</strong></p>
                <p>Ampliar tu red</p>
                <button>Probar Premium por 0 MXN</button>
            </div>

            <div class="sidebar-section">
                <p><strong>Grupos</strong></p>
                <p><strong>Eventos</strong></p>
                <p><strong> Newsletters</strong></p>
            </div>
        </aside>

        <!-- Columna central -->
        <section class="main-feed">
            <div class="create-post">
                <input type="text" placeholder="Crear publicación...">
                <div class="post-options">
                    <button>📷 Foto</button>
                    <button>🎥 Video</button>
                    <button>📝 Escribir artículo</button>
                </div>
            </div>

            <div class="recommendations">
                <h3>Recomendaciones</h3>
                <div class="user-card">
                    <p><strong>Andres Lopez</strong> — Transport Coordinator @ WOW Logistics</p>
                    <button>+ Seguir</button>
                </div>
                <div class="user-card">
                    <p><strong>Ricardo Díaz</strong> — Reclutadora en Palacio de Hierro</p>
                    <button>+ Seguir</button>
                </div>
                <div class="user-card">
                    <p><strong>Santiago Cepeda</strong> — Reclutamiento y selección de personal</p>
                    <button>+ Seguir</button>
                </div>
            </div>
        </section>

        <!-- Columna derecha -->
        <aside class="right-sidebar">
            <div class="games">
                <h3>Juegos de hoy</h3>
                <ul>
                    <li>🧩 Mini Sudoku</li>
                    <li>🧠 Zip</li>
                    <li>💃 Tango</li>
                    <li>♟️ Queens</li>
                </ul>
            </div>

            <div class="add-feed">
                <h3>Añadir a tu feed</h3>
                <p>Daniel Ordaz — 💼 CEO Talent Acquisition</p>
                <button>+ Seguir</button>
                <p>Volaris — ✈️ Aeronáutica y aviación</p>
                <button>+ Seguir</button>
            </div>
        </aside>
    </main>

</body>
</html>
