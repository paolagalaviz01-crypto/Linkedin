<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notificaciones | LinkedIn Clone</title>

    <link rel="stylesheet" href="{{ asset('css/font_awesome_6_0_0.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/notificaciones.css') }}">
</head>

<body>

<!-- ================= NAVBAR (MISMO DEL HOME) ================= -->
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

                <!-- ACTIVO -->
                <a href="{{ route('notificaciones') }}" class="nav-item active">
                    <i class="fas fa-bell"></i>
                    <span>Notificaciones</span>
                </a>

                <a href="#" class="nav-item" id="profile-btn">
                    <i class="fas fa-user-circle"></i>
                    <span>Yo</span>
                </a>

                <div class="profile-menu" id="profile-menu">
                    <div class="profile-header">
                        <div class="avatar">
                            @if(auth()->user()->avatar_path)
                                <img src="{{ asset(auth()->user()->avatar_path) }}">
                            @else
                                {{ strtoupper(substr(auth()->user()->name,0,1)) }}
                            @endif
                        </div>

                        <div class="profile-text">
                            <h4>{{ auth()->user()->name }}</h4>
                            <div class="profile-buttons">
                                <a href="{{ route('perfil') }}" class="view-profile-btn">
                                    View profile
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="menu-section">
                        <p class="menu-title">Cuenta</p>
                        <a href="{{ route('configuracion') }}">Configuración y privacidad</a>
                        <a href="#">Ayuda</a>
                        <a href="#">Idioma</a>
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
<!-- ================= FIN NAVBAR ================= -->


<!-- ================= CONTENIDO ================= -->
<div class="main-content-area">

    <!-- LEFT -->
    <aside class="left-sidebar">
        <div class="profile-card">
            <div class="profile-banner"></div>

            <div class="avatar-large">
                @if(auth()->user()->avatar_path)
                    <img src="{{ asset(auth()->user()->avatar_path) }}">
                @else
                    {{ strtoupper(substr(auth()->user()->name,0,1)) }}
                @endif
            </div>

            <h3>{{ auth()->user()->name }}</h3>
            <p class="subtitle">
                {{ auth()->user()->profile?->address ?? 'Añade tu ubicación' }}
            </p>
        </div>

        <div class="management-card">
            <h4>Gestiona tus notificaciones</h4>
            <a href="{{ route('configuracion') }}" class="btn-link">
                Ver configuración
            </a>
        </div>
    </aside>

    <!-- CENTER -->
    <main class="notifications-center-column">

        <div class="tabs-container">
            <a href="#" class="tab-button active">Todo</a>
            <a href="#" class="tab-button">Empleos</a>
            <a href="#" class="tab-button">Publicaciones</a>
            <a href="#" class="tab-button">Menciones</a>
        </div>

        <div class="notifications-list">

            <div class="notification-item">
                <div class="color-bar" style="background:#0a66c2"></div>

                <div class="icon-section">
                    <div class="avatar-small" style="background:#0a66c2">M</div>
                </div>

                <div class="content-section">
                    <p class="notification-text">
                        <strong>Maestro/a Particular</strong> y 9 recomendaciones más para ti.
                    </p>
                    <div class="action-row">
                        <button class="btn-primary">Ver empleos</button>
                    </div>
                </div>

                <div class="meta-section">
                    <small class="time-stamp">1 h</small>
                    <button class="menu-dots">...</button>
                </div>
            </div>

            <div class="notification-item">
                <div class="color-bar" style="background:#00b551"></div>

                <div class="icon-section">
                    <div class="avatar-small" style="background:#00b551">J</div>
                </div>

                <div class="content-section">
                    <p class="notification-text">
                        Podrías conocer a <strong>Juan Alejandro</strong>. Añádelo a tu red.
                    </p>
                    <div class="action-row">
                        <button class="btn-primary">Añadir</button>
                    </div>
                </div>

                <div class="meta-section">
                    <small class="time-stamp">1 día</small>
                    <button class="menu-dots">...</button>
                </div>
            </div>

        </div>
    </main>

    <!-- RIGHT -->
    <aside class="right-sidebar">
        <div class="ad-card">
            <h4>See who's hiring</h4>
            <div class="ad-image-container">
                <img src="https://media.licdn.com/media/AAYABATPAAgAAQAAAAAAAKwYrfHUPkoBQGmwnaG71Ps_5Q.png">
            </div>
            <p class="ad-links">
                Acerca de · Accesibilidad · Centro de ayuda
            </p>
        </div>
    </aside>

</div>
<!-- ================= FIN CONTENIDO ================= -->

<script>
/* MENU PERFIL */
const profileBtn = document.getElementById('profile-btn');
const profileMenu = document.getElementById('profile-menu');

profileBtn.addEventListener('click', e => {
    e.preventDefault();
    profileMenu.classList.toggle('show');
});

document.addEventListener('click', e => {
    if (!profileMenu.contains(e.target) && !profileBtn.contains(e.target)) {
        profileMenu.classList.remove('show');
    }
});
</script>

</body>
</html>
