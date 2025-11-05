<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis cosas | LinkedIn</title>
    <link rel="stylesheet" href="{{ asset('css/font_awesome_6_0_0.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/elementosguardados.css') }}">
</head>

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
                <a href="{{ route('mi red') }}" class="nav-item">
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
                <a href="#" class="nav-item" id="profile-btn">
    <i class="fas fa-user-circle"></i>
    <span>Yo</span>
</a>
                    <!-- Menú desplegable del perfil -->
<div class="profile-menu" id="profile-menu">
    <div class="profile-header">
  <div class="avatar">
    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Avatar">
  </div>
  <div class="profile-text">
    <h4>Mario Meza Cuen</h4>
    <p>--</p>

    <!-- Contenedor de los botones -->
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

<body>

    <!-- Main Content -->
    <div class="main-container">
        <div class="content-card">
            <div class="card-header">
                <h1>Mis cosas</h1>
            </div>
            <div class="empty-state">
                <div class="empty-illustration">
                    <svg viewBox="0 0 200 160" xmlns="http://www.w3.org/2000/svg">
                        <!-- Chair base -->
                        <ellipse cx="100" cy="145" rx="45" ry="8" fill="#c8d6e5" opacity="0.3"/>
                        
                        <!-- Chair -->
                        <rect x="65" y="110" width="70" height="40" rx="8" fill="#8ba4b8"/>
                        <rect x="65" y="115" width="70" height="5" fill="#7a93a6"/>
                        
                        <!-- Chair legs -->
                        <rect x="72" y="150" width="5" height="15" fill="#7a93a6"/>
                        <rect x="123" y="150" width="5" height="15" fill="#7a93a6"/>
                        
                        <!-- Person body -->
                        <ellipse cx="100" cy="85" rx="28" ry="35" fill="#5f8fb4"/>
                        
                        <!-- Laptop -->
                        <rect x="75" y="75" width="50" height="30" rx="2" fill="#34495e"/>
                        <rect x="78" y="78" width="44" height="24" rx="1" fill="#6c9bcf"/>
                        
                        <!-- Arms -->
                        <ellipse cx="72" cy="80" rx="8" ry="20" fill="#5f8fb4" transform="rotate(-30 72 80)"/>
                        <ellipse cx="128" cy="80" rx="8" ry="20" fill="#5f8fb4" transform="rotate(30 128 80)"/>
                        
                        <!-- Head -->
                        <circle cx="100" cy="45" r="18" fill="#d4a574"/>
                        
                        <!-- Hair -->
                        <path d="M 82 38 Q 100 25 118 38 Q 118 45 118 50 L 82 50 Q 82 45 82 38" fill="#3d3d3d"/>
                        
                        <!-- Decorative elements (wall art) -->
                        <circle cx="40" cy="30" r="15" fill="#e8f5e9" opacity="0.6"/>
                        <path d="M 35 30 Q 40 25 45 30 Q 45 35 40 40 Q 35 35 35 30" fill="#81c784" opacity="0.7"/>
                        
                        <rect x="150" y="25" width="30" height="40" rx="3" fill="#ffe0b2" opacity="0.6"/>
                        <rect x="155" y="30" width="8" height="30" rx="2" fill="#ff9800" opacity="0.7"/>
                        <rect x="167" y="35" width="8" height="25" rx="2" fill="#f57c00" opacity="0.7"/>
                    </svg>
                </div>
                <h2>Aún no tienes nada guardado</h2>
                <p>Los empleos, publicaciones y contenido formativo que hayas guardado se mostrarán aquí. <a href="#">Ir al feed de LinkedIn</a></p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-sections">
                <div class="footer-section">
                    <h3>Acerca de</h3>
                    <a href="#">Políticas para la comunidad profesional</a>
                    <a href="#">Privacidad y condiciones</a>
                    <a href="#">Sales Solutions</a>
                    <a href="#">Centro de seguridad</a>
                </div>
                <div class="footer-section">
                    <h3>Accesibilidad</h3>
                    <a href="#">Empleo</a>
                    <a href="#">Opciones de publicidad</a>
                    <a href="#">Móvil</a>
                </div>
                <div class="footer-section">
                    <h3>Talent Solutions</h3>
                    <a href="#">Marketing Solutions</a>
                    <a href="#">Publicidad</a>
                    <a href="#">Small Business</a>
                </div>
                <div class="footer-section">
                    <button class="language-selector">
                        <i class="fas fa-globe"></i>
                        Español (Spanish)
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>
            </div>

            <div class="footer-actions">
                <div class="footer-action">
                    <div class="action-icon">
                        <i class="fas fa-question-circle"></i>
                    </div>
                    <div class="action-content">
                        <h4>¿Tienes preguntas?</h4>
                        <p>Visita nuestro Centro de ayuda.</p>
                    </div>
                </div>
                <div class="footer-action">
                    <div class="action-icon">
                        <i class="fas fa-cog"></i>
                    </div>
                    <div class="action-content">
                        <h4>Gestiona tu cuenta y la privacidad</h4>
                        <p>Ve a los ajustes.</p>
                    </div>
                </div>
                <div class="footer-action">
                    <div class="action-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div class="action-content">
                        <h4>Transparencia de las recomendaciones</h4>
                        <p>Más información sobre el contenido recomendado.</p>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <span>LinkedIn Corporation © 2025</span>
            </div>
        </div>
    </footer>

    <script>
                   const profileBtn = document.getElementById('profile-btn');
    const profileMenu = document.getElementById('profile-menu');

    profileBtn.addEventListener('click', (e) => {
        e.preventDefault();
        profileMenu.classList.toggle('show');
    });

    // Cerrar el menú si haces clic fuera de él
    document.addEventListener('click', (e) => {
        if (!profileMenu.contains(e.target) && !profileBtn.contains(e.target)) {
            profileMenu.classList.remove('show');
        }
    });
    </script>
</body>
</html>