<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LinkedIn Mi Red</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f3f2ef;
            margin: 0;
            padding: 0;
        }
        .main-container {
            display: flex; 
            max-width: 1100px;
            margin: 25px auto;
            padding: 0 15px;
        }
        .left-sidebar {
            width: 250px;
            margin-right: 25px;
        }
        .main-content {
            flex-grow: 1;
            max-width: 825px; 
        }
        .card {
            background-color: #ffffff;
            border-radius: 8px;
            border: 1px solid #e0e0e0;
            margin-bottom: 10px;
            padding: 20px;
        }
        
        /* --- Botones Genéricos --- */
        .blue-button {
            background-color: #0073b1;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }
        .blue-button i { margin-right: 5px; }

        .ghost-button {
            background: none;
            color: #0073b1;
            border: 1px solid #0073b1;
            padding: 8px 15px;
            border-radius: 20px;
            cursor: pointer;
            font-weight: bold;
            font-size: 14px;
            transition: background-color 0.3s;
        }
        .ghost-button:hover {
             background-color: #e6f5ff;
        }
        .ellipsis-button {
            cursor: pointer;
            color: #666;
            font-size: 18px;
            padding: 5px;
        }
        .network-summary {
            padding: 15px;
        }
        .network-summary h3 {
            font-size: 16px;
            color: #333333;
            margin-top: 0;
            margin-bottom: 15px;
        }
        .network-stats {
            display: flex;
            justify-content: space-between;
            text-align: center;
        }
        .stat-item .count {
            display: block;
            font-size: 20px;
            font-weight: bold;
            color: #0073b1; 
        }
        .stat-item .label {
            display: block;
            font-size: 12px;
            color: #666666;
            line-height: 1.2;
        }
        .show-more {
            display: block;
            text-align: center;
            font-size: 14px;
            color: #666;
            text-decoration: none;
            margin-top: 15px;
            padding-top: 10px;
            border-top: 1px solid #e0e0e0; 
        }
        
        /* --- Contenedor de Anuncio (Sidebar) --- */
        .ad-container {
            padding: 0; 
            overflow: hidden;
            text-align: center;
        }
        .ad-text-section {
            padding: 10px 0;
            line-height: 1.2;
        }
        .ad-title {
            font-size: 12px;
            color: #666;
            margin: 0;
        }
        .ad-subtitle {
            font-size: 14px;
            font-weight: bold;
            color: #333;
            margin: 0;
        }
        .ad-image {
            display: block;
            width: 100%;
            height: 150px; 
            background-color: #ccc;
            background-image: url('URL_DE_LA_IMAGEN_DEL_ANUNCIO');
            background-size: cover;
            background-position: center bottom;
        }
        
        /* --- Tarjeta de Personas/Empleo (person-card / job-card) --- */
        .person-card, .job-card {
            flex: 1; 
            min-width: 200px;
            text-align: center;
            position: relative;
            padding-bottom: 15px;
            padding-top: 0; 
            overflow: hidden;
            
        }
        .people-list .person-card, 
        .modal-body-list .person-card {
            border: 1px solid #e0e0e0; 
            border-radius: 8px; 
        }

        .background-img { 
            height: 60px; 
            width: 100%; 
            background-color: #dcdcf1; 
            background-size: cover; 
            background-position: center; 
            border-top-left-radius: 8px; 
            border-top-right-radius: 8px; 
        }
        .profile-pic {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            border: 2px solid white;
            margin-top: -36px;
            object-fit: cover;
            background-color: #eee;
        }
        .profile-info { 
            padding: 0 10px;
        }
        .name { 
            font-size: 16px; 
            font-weight: bold; 
            color: #333; 
            margin: 5px 0 2px 0; 
        }
        .title, .job-description { 
            font-size: 12px; 
            color: #666; 
            margin: 0 0 5px 0; 
            height: 30px; 
            overflow: hidden; 
        }
        .followers { 
            font-size: 12px; 
            color: #666; 
            margin: 0 0 15px 0; 
        }
        .follow-button { 
            margin: 0 0 10px 0;
        }
        .close-icon {
            position: absolute; 
            top: 5px; 
            right: 10px; 
            cursor: pointer; 
            color: white;
            font-size: 20px; 
            line-height: 1;
        }
        .modal-body-list .person-card .close-icon {
            color: #666;
        }
        
        .connect-invitation h2 { font-size: 20px; margin-top: 0; }
        .connect-invitation p { font-size: 14px; color: #666; margin-bottom: 15px; }

        .pending-invitations { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            padding: 15px 20px; 
        } 
        .pending-invitations p { 
            font-size: 16px; 
            font-weight: bold; 
            margin: 0; 
        }
        
        .popular-linkedin .people-list { 
            display: flex; 
            gap: 15px; 
        }
        .section-header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            padding: 0 10px 10px 10px; 
        } 
        .section-header h2 { 
            font-size: 18px; 
            color: #333; 
            margin: 0; 
        }
        
        .activity-list { 
            padding-top: 15px; 
            border-top: 1px solid #e0e0e0; 
        }
        .activity-item { 
            display: flex; 
            align-items: flex-start; 
            margin-bottom: 15px; 
        }
        .activity-icon { 
            color: #0073b1; 
            font-size: 18px; 
            width: 30px; 
            text-align: center; 
            margin-top: 2px; 
        }
        .activity-details { 
            flex-grow: 1; 
        }
        .activity-details p { 
            margin: 0; 
            font-size: 14px; 
            color: #333; 
            line-height: 1.4; 
        }
        .activity-details .timestamp { 
            font-size: 12px; 
            color: #666; 
        }

        /* --- Footer (Sidebar) --- */
        .sidebar-footer {
            margin-top: 20px;
            padding: 10px;
            font-size: 12px;
            text-align: center;
        }
        .sidebar-footer a {
            display: inline-block;
            margin: 5px 8px;
            color: #666;
            text-decoration: none;
        }
        .sidebar-footer a:hover {
            color: #0073b1;
            text-decoration: underline;
        }
        
        .modal-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background-color: rgba(0, 0, 0, 0.75); 
            display: none; 
            justify-content: center; align-items: center;
            z-index: 1000; 
        }
        .modal-content {
            background-color: #ffffff;
            border-radius: 12px;
            width: 800px; 
            max-height: 90vh; 
            overflow-y: auto; 
            position: relative;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            padding: 0;
        }
        .modal-header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 15px 20px; border-bottom: 1px solid #e0e0e0;
            position: sticky; top: 0; background-color: white; z-index: 10;
        }
        .modal-header h2 { 
            font-size: 20px; 
            font-weight: normal; 
            margin: 0; 
        }
        .modal-close { 
            font-size: 24px; 
            cursor: pointer; 
            color: #666; 
            background: none; 
            border: none; 
            padding: 0; 
            line-height: 1; 
        }
        #popularModal .modal-body-list {
            display: grid; 
            grid-template-columns: repeat(3, 1fr); 
            gap: 20px; 
            padding: 20px;
        }
        #popularModal .modal-body-list .person-card { 
            margin: 0; 
            padding: 0; 
        }
        #invitationsModal .modal-content {
            max-width: 600px; 
        } 
        #invitationsModal .modal-header {
             border-bottom: none; 
        }
        #invitationsModal .modal-header h2 {
            font-weight: bold;
        }
        #invitationsModal .modal-header .modal-close {

            order: 3; 
        }
        #invitationsModal .modal-header .ellipsis-button {
            
            order: 2;
            margin-left: auto; 
        }

        .invitations-nav {
            border-bottom: 1px solid #e0e0e0;
            padding: 0 20px;
        }
        .invitations-nav ul {
            list-style: none;
            display: flex;
            padding: 0;
            margin: 0;
        }
        .invitations-nav li {
            padding: 10px 0;
            margin-right: 20px;
            cursor: pointer;
            color: #666;
            font-weight: bold;
            position: relative;
        }
        .invitations-nav li.active {
            color: #333;
        }
        .invitations-nav li.active::after {
            content: '';
            position: absolute;
            bottom: -1px; 
            left: 0;
            width: 100%;
            height: 2px;
            background-color: #0073b1;
        }
        .invitations-tab-content {
            padding: 10px 20px;
        }
        .invitations-filter {
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #f0f0f0;
            font-weight: bold;
            color: #0073b1;
        }
        .invitation-item {
            display: flex;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0; 
        }
        .invitation-item:last-child {
            border-bottom: none;
        }
        .invitation-item .profile-pic {
            width: 48px;
            height: 48px;
            min-width: 48px;
            margin-right: 15px;
            margin-top: 0;
            border: none;
        }
        .invitation-details {
            flex-grow: 1;
        }
        .invitation-details p {
            margin: 0;
            line-height: 1.4;
        }
        .invitation-details .name {
            font-size: 16px;
            font-weight: bold;
            color: #333;
        }
        .invitation-details .title-text {
            font-size: 14px;
            color: #666;
        }
        .invitation-details .time-sent {
            font-size: 12px;
            color: #999;
        }
        .invitation-actions {
            display: flex;
            gap: 10px;
            min-width: 150px;
            justify-content: flex-end;
        }
        .invitation-actions .action-button {
             font-size: 14px;
             font-weight: bold;
             padding: 6px 15px;
             border-radius: 20px;
             cursor: pointer;
        }
        .invitation-actions .ignore {
            background: none;
            color: #666;
            border: 1px solid #666;
        }
        .invitation-actions .accept {
            background: #0073b1;
            color: white;
            border: 1px solid #0073b1;
        }
        .invitation-actions .retire {
            background: none;
            color: #D62137;
            border: 1px solid #D62137;
        }
        .message-link-container {
            text-align: right; 
            margin-top: 10px; 
            padding-right: 175px; 
        }
        .message-link {
            color: #0073b1; 
            text-decoration: none; 
            font-size: 14px;
        }

    </style>
</head>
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