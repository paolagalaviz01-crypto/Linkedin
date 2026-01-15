<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi red - LinkedIn</title>
    <link rel="stylesheet" href="{{ asset('css/font_awesome_6_0_0.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/connections.css') }}">
</head>
<body>
<header>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-left">
                <a href="{{ route('home') }}" class="logo">in</a>
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Buscar">
                </div>
            </div>

            <div class="nav-menu">
                <a href="{{ route('home') }}" class="nav-item">
                    <i class="fas fa-home"></i>
                    <span>Inicio</span>
                </a>
                <a href="{{ route('mired') }}" class="nav-item">
                    <i class="fas fa-user-friends"></i>
                    <span>Mi red</span>
                </a>
                <a href="#" class="nav-item">
                    <i class="fas fa-briefcase"></i>
                    <span>Empleos</span>
                </a>
                <a href="{{ route('inbox') }}" class="nav-item">
                    <i class="fas fa-comment-dots"></i>
                    <span>Mensajes</span>
                </a>
                <a href="#" class="nav-item">
                    <i class="fas fa-bell"></i>
                    <span>Notificaciones</span>
                </a>

                <!-- Perfil -->
                <a href="#" class="nav-item" id="profile-btn">
                    <i class="fas fa-user-circle"></i>
                    <span>Yo</span>
                </a>

                <div class="profile-menu" id="profile-menu">
                    <div class="profile-header">
                        <div class="avatar">
                            <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Avatar">
                        </div>
                        <div class="profile-text">
                            <h4>Mario Meza Cuen</h4>
                            <p>--</p>
                            <div class="profile-buttons">
                                <a href="{{ route('perfil') }}" class="view-profile-btn">View profile</a>
                                <button class="verify-btn">Verify</button>
                            </div>
                        </div>
                    </div>

                    <div class="menu-section">
                        <p class="menu-title">Cuenta</p>
                        <a href="#">Configuración y privacidad</a>
                        <a href="#">Ayuda</a>
                        <a href="#">Idioma</a>
                    </div>

                    <div class="menu-section">
                        <p class="menu-title">Gestionar</p>
                        <a href="#">Publicaciones y actividad</a>
                        <a href="#">Cuenta de empleo</a>
                    </div>

                    <a href="{{ route('logout') }}" class="signout-link">Cerrar sesión</a>
                </div>

                <div class="nav-divider"></div>
                <a href="#" class="nav-item">
                    <i class="fas fa-th"></i>
                    <span>Para negocios</span>
                </a>
            </div>
        </div>
    </nav>
</header>

<!-- Main Content -->
<main class="container">

    <div class="connections-container">

        <!-- Header con contador -->
        <div class="connections-header">
            <div class="connections-count">
                <a href="{{ route('mired') }}">
                    {{ $connectionsCount }} contacto{{ $connectionsCount == 1 ? '' : 's' }}
                </a>
            </div>
            <div class="header-controls">
                <div class="sort-dropdown">
                    <span>Ordenar por:</span>
                    <select id="sortSelect">
                        <option value="recent">Añadidos recientemente</option>
                        <option value="name">Nombre</option>
                        <option value="lastname">Apellido</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Search y filtro -->
        <div class="search-filter-section">
            <div class="connection-search">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" placeholder="Buscar por nombre">
            </div>
            <a href="#" class="filter-link">Buscar usando filtros</a>
        </div>

        <!-- Lista de conexiones -->
        <div id="connectionsList">
            @forelse ($connections as $user)
            <div class="connection-card" data-name="{{ $user->name }} {{ $user->lastname ?? '' }}">
                <div style="position: relative;">
                    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="{{ $user->name }}" class="avatar">
                    <div class="avatar-badge"></div>
                </div>
                <div class="connection-info">
                    <div class="connection-name">{{ $user->name }} {{ $user->lastname ?? '' }}</div>
                    <div class="connection-headline">{{ $user->headline ?? 'Usuario de LinkedIn' }}</div>
                    <div class="connection-meta">
                        Conectado desde {{ optional($user->connected_at)->format('d \d\e F \d\e Y') ?? '---' }}
                    </div>
                </div>
                <div class="connection-actions">
                    <button class="message-btn">
                        <i class="fas fa-comment-dots"></i> Enviar mensaje
                    </button>
                    <button class="more-btn" onclick="toggleDropdown(event)">
                        <i class="fas fa-ellipsis-h"></i>
                        <div class="dropdown-menu">
                            <div class="dropdown-item">Ver perfil</div>
                            <div class="dropdown-item">Dejar de seguir</div>
                            <div class="dropdown-item">Eliminar conexión</div>
                        </div>
                    </button>
                </div>
            </div>
            @empty
            <p>No tienes contactos aún.</p>
            @endforelse
        </div>

    </div>

    <!-- Sidebar derecho -->
    <aside class="sidebar-right">
        <ul class="linkedin-legal-links">
            <li><a href="#">Acerca de</a></li>
            <li><a href="#">Accesibilidad</a></li>
            <li><a href="#">Centro de ayuda</a></li>
            <li><a href="#">Privacidad y condiciones<span class="dropdown-icon">▼</span></a></li>
            <li><a href="#">Opciones de publicidad</a></li>
            <li><a href="#">Publicidad</a></li>
            <li><a href="#">Servicios empresariales<span class="dropdown-icon">▼</span></a></li>
            <li><a href="#">Descargar la aplicación de LinkedIn</a></li>
            <li><a href="#">Más</a></li>
        </ul>
        <div class="linkedin-copyright">
            <span class="linkedin-logo-icon"></span>
            <strong>LinkedIn</strong> Corporation © 2025
        </div>
    </aside>

</main>

<script>
    // Menú perfil
    document.getElementById('profile-btn').addEventListener('click', function() {
        document.getElementById('profile-menu').classList.toggle('show');
    });
    document.addEventListener('click', function(event) {
        const profileBtn = document.getElementById('profile-btn');
        const profileMenu = document.getElementById('profile-menu');
        if (!profileBtn.contains(event.target) && !profileMenu.contains(event.target)) {
            profileMenu.classList.remove('show');
        }
    });

    // Dropdown individual de cada tarjeta
    function toggleDropdown(event) {
        event.stopPropagation();
        const dropdown = event.currentTarget.querySelector('.dropdown-menu');
        dropdown.classList.toggle('show');

        document.addEventListener('click', function closeDropdown(e) {
            if (!event.currentTarget.contains(e.target)) {
                dropdown.classList.remove('show');
                document.removeEventListener('click', closeDropdown);
            }
        });
    }
</script>
</body>
</html>
