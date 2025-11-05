<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LinkedIn Mi Red</title>
    <link rel="stylesheet" href="{{ asset('css/font_awesome_6_0_0.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/mired.css') }}">

    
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
    



    <div class="main-container">
        <aside class="left-sidebar">
            <div class="network-summary card">
                <h3>Resumen de la red</h3>
                <div class="network-stats">
                    <div class="stat-item">
                        <span class="count">0</span>
                        <span class="label">Invitaciones enviadas</span>
                    </div>
                    <div class="stat-item">
                        <span class="count">0</span>
                        <span class="label">Contactos</span>
                    </div>
                    <div class="stat-item">
                        <span class="count">0</span>
                        <span class="label">Siguiendo</span>
                    </div>
                </div>
                <a href="#" class="show-more">Mostrar más <i class="fas fa-chevron-down"></i></a>
            </div>

            <div class="ad-container card">
                <div class="ad-text-section">
                    <p class="ad-title">See who's hiring</p>
                    <p class="ad-subtitle">on **LinkedIn**.</p>
                </div>
                <div class="ad-image"></div>
            </div>
            
            <footer class="sidebar-footer">
                <a href="#">Acerca de</a><a href="#">Accesibilidad</a><a href="#">Centro de ayuda</a>
                <a href="#">Privacidad y condiciones</a><a href="#">Opciones de publicidad</a>
                <a href="#">Publicidad</a><a href="#">Servicios empresariales</a>
            </footer>
        </aside>

        <main class="main-content">
            
            <section class="connect-invitation card">
                <h2>Invita a cinco compañeros a conectar hoy mismo</h2>
                <p>Más contactos es sinónimo de más oportunidades. Empieza por amigos, compañeros de equipo y gerentes.</p>
                <button class="blue-button"><i class="fas fa-search"></i> Buscar a personas que conoces</button>
            </section>

            <section class="pending-invitations card">
                <p>No hay invitaciones pendientes</p>
                <button class="ghost-button" onclick="document.getElementById('invitationsModal').style.display='flex';">Gestionar</button>
            </section>

            <section class="popular-linkedin card">
                <header class="section-header">
                    <h2>Popular en LinkedIn</h2>
                    <a href="#" class="ghost-button" onclick="document.getElementById('popularModal').style.display='flex'; return false;">Mostrar todo</a>
                </header>
                
                <div class="people-list">
                    <div class="person-card">
                        <div class="background-img" style="background-color: #D62137;"></div>
                        <span class="close-icon">&times;</span>
                        <div class="profile-info">
                            <img src="placeholder-profile1.png" alt="Mayela Moreno" class="profile-pic">
                            <p class="name">Mayela Moreno</p>
                            <p class="title">BMW Recruiter | Talent Acquisition | HR Specialist</p>
                            <p class="followers">101.631 seguidores</p>
                        </div>
                        <button class="ghost-button follow-button"><i class="fas fa-plus"></i> Seguir</button>
                    </div>

                    <div class="person-card">
                        <div class="background-img" style="background-color: #6a1b9a;"></div>
                        <span class="close-icon">&times;</span>
                        <div class="profile-info">
                            <img src="placeholder-profile2.png" alt="NADIA ALEJANDRA" class="profile-pic">
                            <p class="name">NADIA ALEJANDRA SANCHEZ GUERRERO</p>
                            <p class="title">Gerente de Reclutamiento y Selección</p>
                            <p class="followers">33.329 seguidores</p>
                        </div>
                        <button class="ghost-button follow-button"><i class="fas fa-plus"></i> Seguir</button>
                    </div>

                    <div class="job-card">
                        <div class="background-img" style="background-color: #5d3d8e;"></div>
                        <span class="close-icon">&times;</span>
                        <div class="profile-info"> <img src="placeholder-job-logo.png" alt="Logo" class="profile-pic">
                            <p class="name">Vacantes NoEstásSoloMx</p>
                            <p class="job-description">Compartimos vacantes de empleo del sector público y social...</p>
                            <p class="followers">53.556 seguidores</p>
                        </div>
                        <button class="ghost-button follow-button"><i class="fas fa-plus"></i> Seguir</button>
                    </div>
                </div>
            </section>

            <section class="recent-activity card">
                <header class="section-header">
                    <h2>Actividad reciente</h2>
                    <i class="fas fa-ellipsis-h ellipsis-button" title="Configuración de Actividad"></i>
                </header>
                
                <div class="activity-list">
                    <div class="activity-item">
                        <div class="activity-icon"><i class="fas fa-user-plus"></i></div>
                        <div class="activity-details">
                            <p>Has seguido a la **Empresa de prueba**.</p>
                            <p class="timestamp">Hace 2 días</p>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <div id="popularModal" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Popular en LinkedIn</h2>
                <button class="modal-close" onclick="document.getElementById('popularModal').style.display='none';">&times;</button>
            </div>
            <div class="modal-body-list">
                <div class="person-card">
                    <div class="background-img" style="background-color: #f0f0f0;"></div>
                    <span class="close-icon">&times;</span>
                    <div class="profile-info">
                        <img src="placeholder-carlos.png" alt="Carlos Mota" class="profile-pic">
                        <p class="name">Carlos Mota <i class="fas fa-check-circle" style="color: #0073b1; font-size: 14px;"></i></p>
                        <p class="title">Periodista de economía y negocios</p>
                        <p class="followers">46.065 seguidores</p>
                    </div>
                    <button class="ghost-button follow-button"><i class="fas fa-plus"></i> Seguir</button>
                </div>
                <div class="person-card">
                    <div class="background-img" style="background-color: #f0f0f0;"></div>
                    <span class="close-icon">&times;</span>
                    <div class="profile-info">
                        <img src="placeholder-liliana.png" alt="Liliana Macias" class="profile-pic">
                        <p class="name">Liliana Macias <i class="fas fa-check-circle" style="color: #0073b1; font-size: 14px;"></i></p>
                        <p class="title">HR Consultant | Talent Developer | Change Agent |...</p>
                        <p class="followers">114.080 seguidores</p>
                    </div>
                    <button class="ghost-button follow-button"><i class="fas fa-plus"></i> Seguir</button>
                </div>
                <div class="person-card">
                    <div class="background-img" style="background-color: #f0f0f0;"></div>
                    <span class="close-icon">&times;</span>
                    <div class="profile-info">
                        <img src="placeholder-alejandro.png" alt="Alejandro Svarch" class="profile-pic">
                        <p class="name">Alejandro Svarch <i class="fas fa-check-circle" style="color: #0073b1; font-size: 14px;"></i></p>
                        <p class="title">Director General, IMSS Bienestar</p>
                        <p class="followers">32.184 seguidores</p>
                    </div>
                    <button class="ghost-button follow-button"><i class="fas fa-plus"></i> Seguir</button>
                </div>
                <div class="person-card">
                    <div class="background-img" style="background-color: #2779ff;"></div>
                    <span class="close-icon">&times;</span>
                    <div class="profile-info">
                        <img src="placeholder-fabricio.png" alt="Fabricio González" class="profile-pic">
                        <p class="name">Fabricio González <i class="fas fa-check-circle" style="color: #0073b1; font-size: 14px;"></i></p>
                        <p class="title">Líder de Atracción de Talento en Laboratorios Liomont</p>
                        <p class="followers">55.834 seguidores</p>
                    </div>
                    <button class="ghost-button follow-button"><i class="fas fa-plus"></i> Seguir</button>
                </div>
                <div class="person-card">
                    <div class="background-img" style="background-color: #f0f0f0;"></div>
                    <span class="close-icon">&times;</span>
                    <div class="profile-info">
                        <img src="placeholder-sara.png" alt="Sara Silva" class="profile-pic">
                        <p class="name">Sara Silva <i class="fas fa-check-circle" style="color: #0073b1; font-size: 14px;"></i></p>
                        <p class="title">Directora de Mercadotecnia y Comunicación JAC México</p>
                        <p class="followers">27.065 seguidores</p>
                    </div>
                    <button class="ghost-button follow-button"><i class="fas fa-plus"></i> Seguir</button>
                </div>
                <div class="person-card">
                    <div class="background-img" style="background-color: #f0f0f0;"></div>
                    <span class="close-icon">&times;</span>
                    <div class="profile-info">
                        <img src="placeholder-daniel.png" alt="Daniel Becker" class="profile-pic">
                        <p class="name">Daniel Becker <i class="fas fa-check-circle" style="color: #0073b1; font-size: 14px;"></i></p>
                        <p class="title">CEO en Grupo Financiero Mifel, S.A. de C.V. Massachusetts Insti...</p>
                        <p class="followers">27.428 seguidores</p>
                    </div>
                    <button class="ghost-button follow-button"><i class="fas fa-plus"></i> Seguir</button>
                </div>
                <div class="person-card">
                    <div class="background-img" style="background-color: #D62137;"></div>
                    <span class="close-icon">&times;</span>
                    <div class="profile-info">
                        <img src="placeholder-barbara.png" alt="Bárbara Anderson" class="profile-pic">
                        <p class="name">Bárbara Anderson</p>
                        <p class="title">Escritora. Periodista, editora y fundadora compulsiva de medios...</p>
                        <p class="followers">17.402 seguidores</p>
                    </div>
                    <button class="ghost-button follow-button"><i class="fas fa-plus"></i> Seguir</button>
                </div>
                <div class="person-card">
                    <div class="background-img" style="background-color: #3f51b5;"></div>
                    <span class="close-icon">&times;</span>
                    <div class="profile-info">
                        <img src="placeholder-ricardo.png" alt="Ricardo Naya" class="profile-pic">
                        <p class="name">Ricardo Naya</p>
                        <p class="title">Executive VP of Sustainability, Operations and R&D | MIT Sloan...</p>
                        <p class="followers">77.831 seguidores</p>
                    </div>
                    <button class="ghost-button follow-button"><i class="fas fa-plus"></i> Seguir</button>
                </div>
                <div class="person-card">
                    <div class="background-img" style="background-color: #9c27b0;"></div>
                    <span class="close-icon">&times;</span>
                    <div class="profile-info">
                        <img src="placeholder-diego.png" alt="Diego Ivan Ramirez Pineda" class="profile-pic">
                        <p class="name">Diego Ivan Ramirez Pineda</p>
                        <p class="title">Talent Acquisition Specialist | Headhunter | Connecting Top Tale...</p>
                        <p class="followers">23.277 seguidores</p>
                    </div>
                    <button class="ghost-button follow-button"><i class="fas fa-plus"></i> Seguir</button>
                </div>
                <div class="person-card">
                    <div class="background-img" style="background-color: #4CAF50;"></div>
                    <span class="close-icon">&times;</span>
                    <div class="profile-info">
                        <img src="placeholder-jose-ramon.png" alt="José Ramón Cossío Díaz" class="profile-pic">
                        <p class="name">José Ramón Cossío Díaz</p>
                        <p class="title">Ministro en retiro de la SCJN en Suprema Corte de Justicia de la...</p>
                        <p class="followers">40.767 seguidores</p>
                    </div>
                    <button class="ghost-button follow-button"><i class="fas fa-plus"></i> Seguir</button>
                </div>
                <div class="person-card">
                    <div class="background-img" style="background-color: #FF9800;"></div>
                    <span class="close-icon">&times;</span>
                    <div class="profile-info">
                        <img src="placeholder-jose-antonio.png" alt="José Antonio Fernández Carbajal" class="profile-pic">
                        <p class="name">José Antonio Fernández Carbajal</p>
                        <p class="title">Executive Chairman and CEO at FEMSA</p>
                        <p class="followers">98.645 seguidores</p>
                    </div>
                    <button class="ghost-button follow-button"><i class="fas fa-plus"></i> Seguir</button>
                </div>
                <div class="person-card">
                    <div class="background-img" style="background-color: #2196F3;"></div>
                    <span class="close-icon">&times;</span>
                    <div class="profile-info">
                        <img src="placeholder-andres.png" alt="Andres Conesa" class="profile-pic">
                        <p class="name">Andres Conesa</p>
                        <p class="title">Chief Executive Officer at Aeromexico</p>
                        <p class="followers">78.820 seguidores</p>
                    </div>
                    <button class="ghost-button follow-button"><i class="fas fa-plus"></i> Seguir</button>
                </div>

            </div>
        </div>
    </div>
    
    <div id="invitationsModal" class="modal-overlay">
        <div class="modal-content">
            
            <div class="modal-header">
                <h2>Gestionar invitaciones</h2>
                <i class="fas fa-cog ellipsis-button" title="Configuración" style="font-size: 20px;"></i>
                <button class="modal-close" onclick="document.getElementById('invitationsModal').style.display='none';">&times;</button>
            </div>

            <nav class="invitations-nav">
                <ul>
                    <li id="tab-received" class="active" onclick="showTab('received')">Recibidas</li>
                    <li id="tab-sent" onclick="showTab('sent')">Enviadas</li>
                </ul>
            </nav>

            <div id="received-content" class="invitations-tab-content" style="display: block;">
                
                <div class="invitations-filter">Todo (1) | Tu institución educativa (1)</div>

                <div class="invitation-item">
                    <img src="placeholder-profile-irving.png" alt="Irving Ariel Ruelas" class="profile-pic">
                    <div class="invitation-details">
                        <p class="name">Irving Ariel Ruelas</p>
                        <p class="title-text">Comunicólogo | Fotógrafo especializado en retratos y proyectos urbanos |</p>
                        <p class="time-sent">Enviada hoy</p>
                    </div>
                    <div class="invitation-actions">
                        <button class="action-button ignore">Ignorar</button>
                        <button class="action-button accept">Aceptar</button>
                    </div>
                </div>
                
                <div class="message-link-container">
                    <a href="#" class="message-link">Enviar mensaje</a>
                </div>
            </div>

            <div id="sent-content" class="invitations-tab-content" style="display: none;">
                
                <div class="invitations-filter">Personas (4)</div>
                <div class="invitation-item">
                    <img src="placeholder-profile-edgar.png" alt="Edgar Daniel Garcia Lopez" class="profile-pic">
                    <div class="invitation-details">
                        <p class="name">Edgar Daniel Garcia Lopez</p>
                        <p class="title-text">Estudiante en Universidad Autónoma de Sinaloa</p>
                        <p class="time-sent">Enviada hoy</p>
                    </div>
                    <div class="invitation-actions">
                        <button class="action-button retire">Retirar</button>
                    </div>
                </div>

                <div class="invitation-item">
                    <img src="placeholder-profile-fidel.png" alt="Fidel Isaac Fragoza Gaxiola" class="profile-pic">
                    <div class="invitation-details">
                        <p class="name">Fidel Isaac Fragoza Gaxiola</p>
                        <p class="title-text">Estudiante en Universidad Autónoma de Sinaloa</p>
                        <p class="time-sent">Enviada hoy</p>
                    </div>
                    <div class="invitation-actions">
                        <button class="action-button retire">Retirar</button>
                    </div>
                </div>

                <div class="invitation-item">
                    <img src="placeholder-profile-brenda.png" alt="Brenda Nayeli Gonzalez Valenzuela" class="profile-pic">
                    <div class="invitation-details">
                        <p class="name">Brenda Nayeli Gonzalez Valenzuela</p>
                        <p class="title-text">Estudiante en Universidad Autónoma de Sinaloa | Desarrollo de software</p>
                        <p class="time-sent">Enviada hoy</p>
                    </div>
                    <div class="invitation-actions">
                        <button class="action-button retire">Retirar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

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

        // Función de JavaScript para manejar el cambio de pestañas en el modal de invitaciones
        function showTab(tabId) {
            // Oculta todos los contenidos de las pestañas
            document.getElementById('received-content').style.display = 'none';
            document.getElementById('sent-content').style.display = 'none';

            // Desactiva todas las pestañas de navegación
            document.getElementById('tab-received').classList.remove('active');
            document.getElementById('tab-sent').classList.remove('active');

            // Muestra el contenido de la pestaña seleccionada
            document.getElementById(tabId + '-content').style.display = 'block';

            // Activa la pestaña de navegación seleccionada
            document.getElementById('tab-' + tabId).classList.add('active');
        }
    </script>
</body>
</html>