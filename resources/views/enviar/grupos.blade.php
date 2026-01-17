<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grupos | LinkedIn</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, system-ui, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f3f2ef;
            color: #000000e6;
        }

        /* Navbar */
        .navbar {
            background: white;
            padding: 0;
            position: fixed;
            width: 100%;
            top: 0;
            box-shadow: 0 0 0 1px rgba(0,0,0,.08), 0 2px 4px rgba(0,0,0,.08);
            z-index: 100;
        }

        .nav-container {
            max-width: 1128px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            padding: 0 24px;
            height: 52px;
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .logo {
            width: 34px;
            height: 34px;
            background: #0a66c2;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 20px;
            text-decoration: none;
        }

        .search-bar {
            position: relative;
        }

        .search-bar input {
            width: 280px;
            padding: 8px 12px 8px 36px;
            border: none;
            background: #eef3f8;
            border-radius: 4px;
            font-size: 14px;
        }

        .search-bar i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
        }

        .nav-menu {
            display: flex;
            margin-left: auto;
            gap: 4px;
        }

        .nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 6px 12px;
            cursor: pointer;
            color: #666;
            text-decoration: none;
            transition: color 0.2s;
            min-height: 52px;
        }

        .nav-item:hover {
            color: #000;
        }

        .nav-item i {
            font-size: 20px;
            margin-bottom: 4px;
        }

        .nav-item span {
            font-size: 12px;
            line-height: 1.2;
        }

        .nav-divider {
            width: 1px;
            height: 24px;
            background: #e0e0e0;
            margin: 0 4px;
        }

        .nav-premium {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            padding: 4px 12px;
            cursor: pointer;
            color: #915907;
            text-decoration: none;
        }

        .nav-premium i {
            font-size: 20px;
            margin-bottom: 2px;
        }

        .nav-premium span {
            font-size: 12px;
        }

        /* Main Content */
        .main-container {
            max-width: 1128px;
            margin: 76px auto 0;
            padding: 24px;
            display: grid;
            grid-template-columns: 1fr 300px;
            gap: 24px;
        }

        .content-card {
            background: white;
            border-radius: 8px;
            border: 1px solid #e0e0e0;
            overflow: hidden;
        }

        /* Tabs */
        .tabs-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 24px;
            border-bottom: 1px solid #e0e0e0;
        }

        .tabs {
            display: flex;
            gap: 32px;
        }

        .tab {
            padding: 8px 0;
            font-size: 16px;
            font-weight: 600;
            color: rgba(0, 0, 0, 0.6);
            cursor: pointer;
            border-bottom: 2px solid transparent;
            transition: color 0.2s, border-color 0.2s;
        }

        .tab:hover {
            color: rgba(0, 0, 0, 0.9);
        }

        .tab.active {
            color: rgba(0, 0, 0, 0.9);
            border-bottom-color: #01754f;
        }

        .btn-create-group {
            padding: 8px 20px;
            background: transparent;
            border: 1px solid #0a66c2;
            border-radius: 24px;
            color: #0a66c2;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-create-group:hover {
            background: #e8f3fc;
            border-width: 2px;
        }

        /* Tab Content */
        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        /* Empty State */
        .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 80px 40px;
            text-align: center;
        }

        .empty-illustration {
            width: 200px;
            height: 160px;
            margin-bottom: 24px;
        }

        .empty-state h2 {
            font-size: 20px;
            font-weight: 600;
            color: rgba(0, 0, 0, 0.9);
            margin-bottom: 8px;
        }

        .empty-state p {
            font-size: 14px;
            color: rgba(0, 0, 0, 0.6);
            line-height: 1.5;
            max-width: 480px;
        }

        .btn-search {
            margin-top: 16px;
            padding: 10px 24px;
            background: transparent;
            border: 1px solid #0a66c2;
            border-radius: 24px;
            color: #0a66c2;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-search:hover {
            background: #e8f3fc;
            border-width: 2px;
        }

        /* Sidebar */
        .sidebar-card {
            background: white;
            border-radius: 8px;
            border: 1px solid #e0e0e0;
            overflow: hidden;
        }

        .sidebar-header {
            padding: 16px;
            border-bottom: 1px solid #e0e0e0;
        }

        .sidebar-header h3 {
            font-size: 16px;
            font-weight: 600;
            color: rgba(0, 0, 0, 0.9);
        }

        .group-item {
            display: flex;
            gap: 12px;
            padding: 12px 16px;
            cursor: pointer;
            transition: background 0.2s;
        }

        .group-item:hover {
            background: rgba(0, 0, 0, 0.04);
        }

        .group-icon {
            width: 48px;
            height: 48px;
            border-radius: 8px;
            background: #e0e0e0;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .group-info {
            flex: 1;
            min-width: 0;
        }

        .group-name {
            font-size: 14px;
            font-weight: 600;
            color: rgba(0, 0, 0, 0.9);
            margin-bottom: 2px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .group-members {
            font-size: 12px;
            color: rgba(0, 0, 0, 0.6);
        }

        .btn-unirse {
            padding: 6px 16px;
            background: transparent;
            border: 1px solid #0a66c2;
            border-radius: 16px;
            color: #0a66c2;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            white-space: nowrap;
        }

        .btn-unirse:hover {
            background: #e8f3fc;
            border-width: 2px;
        }

        .show-more {
            padding: 12px 16px;
            text-align: center;
            color: #666;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .show-more:hover {
            background: rgba(0, 0, 0, 0.04);
        }

        /* Footer */
        .footer {
            margin-top: 24px;
            text-align: center;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 16px;
            font-size: 12px;
            color: rgba(0, 0, 0, 0.6);
            margin-bottom: 8px;
        }

        .footer-links a {
            color: rgba(0, 0, 0, 0.6);
            text-decoration: none;
        }

        .footer-links a:hover {
            color: #0a66c2;
            text-decoration: underline;
        }

        .footer-brand {
            font-size: 12px;
            color: rgba(0, 0, 0, 0.6);
        }

        @media (max-width: 1024px) {
            .main-container {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .nav-menu {
                gap: 0;
            }

            .nav-item span,
            .nav-premium span {
                display: none;
            }

            .tabs-container {
                flex-direction: column;
                gap: 16px;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-left">
                <a href="#" class="logo">in</a>
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Buscar">
                </div>
            </div>
            <div class="nav-menu">
                <a href="#" class="nav-item">
                    <i class="fas fa-home"></i>
                    <span>Inicio</span>
                </a>
                <a href="#" class="nav-item">
                    <i class="fas fa-user-friends"></i>
                    <span>Mi red</span>
                </a>
                <a href="#" class="nav-item">
                    <i class="fas fa-briefcase"></i>
                    <span>Empleos</span>
                </a>
                <a href="#" class="nav-item">
                    <i class="fas fa-comment-dots"></i>
                    <span>Mensajes</span>
                </a>
                <a href="#" class="nav-item">
                    <i class="fas fa-bell"></i>
                    <span>Notificaciones</span>
                </a>
                <a href="#" class="nav-item">
                    <i class="fas fa-user-circle"></i>
                    <span>Yo</span>
                </a>
                <div class="nav-divider"></div>
                <a href="#" class="nav-item">
                    <i class="fas fa-th"></i>
                    <span>Para negocios</span>
                </a>
                <a href="#" class="nav-premium">
                    <i class="fas fa-crown"></i>
                    <span>Probar Premium por 0<br>MXN</span>
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-container">
        <div class="content-card">
            <div class="tabs-container">
                <div class="tabs">
                    <div class="tab active" data-tab="tus-grupos">Tus grupos</div>
                    <div class="tab" data-tab="solicitados">Solicitados</div>
                </div>
                <button class="btn-create-group">Crear grupo</button>
            </div>

            <!-- Tus grupos Tab -->
            <div class="tab-content active" id="tus-grupos">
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
                            <ellipse cx="100" cy="85" rx="28" ry="35" fill="#d4a574"/>
                            
                            <!-- Laptop -->
                            <rect x="75" y="75" width="50" height="30" rx="2" fill="#34495e"/>
                            <rect x="78" y="78" width="44" height="24" rx="1" fill="#6c9bcf"/>
                            
                            <!-- Arms -->
                            <ellipse cx="72" cy="80" rx="8" ry="20" fill="#d4a574" transform="rotate(-30 72 80)"/>
                            <ellipse cx="128" cy="80" rx="8" ry="20" fill="#d4a574" transform="rotate(30 128 80)"/>
                            
                            <!-- Head -->
                            <circle cx="100" cy="45" r="18" fill="#d4a574"/>
                            
                            <!-- Hair -->
                            <path d="M 82 38 Q 100 25 118 38 Q 118 45 118 50 L 82 50 Q 82 45 82 38" fill="#3d3d3d"/>
                            
                            <!-- Decorative elements -->
                            <rect x="145" y="30" width="25" height="35" rx="3" fill="#e8c4a8"/>
                            <circle cx="157" cy="42" r="6" fill="#ff9800"/>
                            <rect x="150" y="50" width="14" height="8" rx="1" fill="#f57c00"/>
                            
                            <circle cx="35" cy="35" r="12" fill="#e8f5e9"/>
                            <circle cx="35" cy="35" r="8" fill="#81c784"/>
                        </svg>
                    </div>
                    <h2>Buscar grupos</h2>
                    <p>Encuentra otras comunidades que te ayudan a alcanzar tus objetivos.</p>
                    <button class="btn-search">Buscar</button>
                </div>
            </div>

            <!-- Solicitados Tab -->
            <div class="tab-content" id="solicitados">
                <div class="empty-state">
                    <div class="empty-illustration">
                        <svg viewBox="0 0 200 160" xmlns="http://www.w3.org/2000/svg">
                            <ellipse cx="100" cy="145" rx="45" ry="8" fill="#c8d6e5" opacity="0.3"/>
                            <rect x="65" y="110" width="70" height="40" rx="8" fill="#8ba4b8"/>
                            <rect x="65" y="115" width="70" height="5" fill="#7a93a6"/>
                            <rect x="72" y="150" width="5" height="15" fill="#7a93a6"/>
                            <rect x="123" y="150" width="5" height="15" fill="#7a93a6"/>
                            <ellipse cx="100" cy="85" rx="28" ry="35" fill="#d4a574"/>
                            <rect x="75" y="75" width="50" height="30" rx="2" fill="#34495e"/>
                            <rect x="78" y="78" width="44" height="24" rx="1" fill="#6c9bcf"/>
                            <ellipse cx="72" cy="80" rx="8" ry="20" fill="#d4a574" transform="rotate(-30 72 80)"/>
                            <ellipse cx="128" cy="80" rx="8" ry="20" fill="#d4a574" transform="rotate(30 128 80)"/>
                            <circle cx="100" cy="45" r="18" fill="#d4a574"/>
                            <path d="M 82 38 Q 100 25 118 38 Q 118 45 118 50 L 82 50 Q 82 45 82 38" fill="#3d3d3d"/>
                        </svg>
                    </div>
                    <h2>Sin solicitudes pendientes</h2>
                    <p>No tienes solicitudes de grupos en este momento.</p>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <aside>
            <div class="sidebar-card">
                <div class="sidebar-header">
                    <h3>Grupos que podrían interesarte</h3>
                </div>

                <div class="group-item">
                    <div class="group-icon">⭐</div>
                    <div class="group-info">
                        <div class="group-name">OFERTAS LABORALES, EMPLEOS y BOLSA DE TRABAJO - MEXICO, ARGENTINA, CHILE, PERU, COLOMBIA y ECUADOR</div>
                        <div class="group-members">461.540 miembros</div>
                    </div>
                </div>
                <div style="padding: 0 16px 12px;">
                    <button class="btn-unirse">Unirse</button>
                </div>

                <div class="group-item">
                    <div class="group-icon">📊</div>
                    <div class="group-info">
                        <div class="group-name">Bolsa de Trabajo para Profesionales con 40s, 50s y 60s Adultos Mayores</div>
                        <div class="group-members">2.16.054 miembros</div>
                    </div>
                </div>
                <div style="padding: 0 16px 12px;">
                    <button class="btn-unirse">Unirse</button>
                </div>

                <div class="group-item">
                    <div class="group-icon">📚</div>
                    <div class="group-info">
                        <div class="group-name">Club de Libros y Conocimiento</div>
                        <div class="group-members">763.835 miembros</div>
                    </div>
                </div>
                <div style="padding: 0 16px 12px;">
                    <button class="btn-unirse">Unirse</button>
                </div>

                <div class="group-item">
                    <div class="group-icon">📋</div>
                    <div class="group-info">
                        <div class="group-name">Normas Oficiales Mexicanas y Estándares Mexicanos</div>
                        <div class="group-members">57.502 miembros</div>
                    </div>
                </div>
                <div style="padding: 0 16px 12px;">
                    <button class="btn-unirse">Unirse</button>
                </div>

                <div class="group-item">
                    <div class="group-icon">💻</div>
                    <div class="group-info">
                        <div class="group-name">Trabajo Remoto / Home Office / Tele Trabajo / trabajofeliz / Nómade Digital</div>
                        <div class="group-members">656.588 miembros</div>
                    </div>
                </div>
                <div style="padding: 0 16px 12px;">
                    <button class="btn-unirse">Unirse</button>
                </div>

                <div class="show-more">
                    Mostrar todo →
                </div>
            </div>

            <div class="footer">
                <div class="footer-links">
                    <a href="#">Acerca de</a>
                    <a href="#">Accesibilidad</a>
                    <a href="#">Centro de ayuda</a>
                    <a href="#">Privacidad y condiciones</a>
                    <a href="#">Opciones de publicidad</a>
                    <a href="#">Publicidad</a>
                    <a href="#">Servicios empresariales</a>
                    <a href="#">Descargar la aplicación de LinkedIn</a>
                    <a href="#">Más</a>
                </div>
                <div class="footer-brand">
                    <strong>Linked</strong><span style="background: #0a66c2; color: white; padding: 0 3px; border-radius: 2px;">in</span> LinkedIn Corporation © 2025
                </div>
            </div>
        </aside>
    </div>

    <script>
        // Tab switching functionality
        document.querySelectorAll('.tab').forEach(tab => {
            tab.addEventListener('click', function() {
                // Remove active class from all tabs
                document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
                
                // Add active class to clicked tab
                this.classList.add('active');
                
                // Show corresponding content
                const tabName = this.getAttribute('data-tab');
                document.getElementById(tabName).classList.add('active');
            });
        });
    </script>
</body>
</html>