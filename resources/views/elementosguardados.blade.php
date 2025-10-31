<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis cosas | LinkedIn</title>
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
            padding: 4px 12px;
            cursor: pointer;
            color: #666;
            text-decoration: none;
            transition: color 0.2s;
        }

        .nav-item:hover {
            color: #000;
        }

        .nav-item i {
            font-size: 20px;
            margin-bottom: 2px;
        }

        .nav-item span {
            font-size: 12px;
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
            transition: color 0.2s;
        }

        .nav-premium:hover {
            color: #915907;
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
        }

        .content-card {
            background: white;
            border-radius: 8px;
            border: 1px solid #e0e0e0;
            overflow: hidden;
        }

        .card-header {
            padding: 20px 24px;
            border-bottom: 1px solid #e0e0e0;
        }

        .card-header h1 {
            font-size: 20px;
            font-weight: 600;
            color: rgba(0, 0, 0, 0.9);
        }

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
            position: relative;
        }

        .illustration-img {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .illustration-person {
            width: 80px;
            height: 120px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50px 50px 0 0;
            position: relative;
        }

        .illustration-head {
            width: 40px;
            height: 40px;
            background: #f4c4a0;
            border-radius: 50%;
            position: absolute;
            top: -20px;
            left: 50%;
            transform: translateX(-50%);
        }

        .illustration-hair {
            width: 50px;
            height: 30px;
            background: #2d2d2d;
            border-radius: 50% 50% 0 0;
            position: absolute;
            top: -25px;
            left: 50%;
            transform: translateX(-50%);
        }

        .illustration-laptop {
            width: 70px;
            height: 45px;
            background: #d0d0d0;
            position: absolute;
            top: 50px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 2px;
        }

        .illustration-chair {
            width: 100px;
            height: 80px;
            background: #94b8d1;
            border-radius: 10px 10px 50px 50px;
            position: absolute;
            bottom: -80px;
            left: 50%;
            transform: translateX(-50%);
        }

        .chair-seat {
            width: 100px;
            height: 10px;
            background: #7a9eb5;
            position: absolute;
            top: 15px;
        }

        .chair-leg {
            width: 6px;
            height: 40px;
            background: #7a9eb5;
            position: absolute;
            bottom: -40px;
        }

        .chair-leg-left {
            left: 15px;
        }

        .chair-leg-right {
            right: 15px;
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

        .empty-state a {
            color: #0a66c2;
            text-decoration: none;
            font-weight: 600;
        }

        .empty-state a:hover {
            text-decoration: underline;
        }

        /* Footer */
        .footer {
            max-width: 1128px;
            margin: 24px auto 0;
            padding: 24px;
        }

        .footer-content {
            background: white;
            border-radius: 8px;
            padding: 24px;
            border: 1px solid #e0e0e0;
        }

        .footer-sections {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 32px;
            margin-bottom: 24px;
        }

        .footer-section h3 {
            font-size: 14px;
            font-weight: 600;
            color: rgba(0, 0, 0, 0.9);
            margin-bottom: 12px;
        }

        .footer-section a {
            display: block;
            font-size: 14px;
            color: rgba(0, 0, 0, 0.6);
            text-decoration: none;
            margin-bottom: 8px;
        }

        .footer-section a:hover {
            color: #0a66c2;
            text-decoration: underline;
        }

        .footer-actions {
            display: flex;
            gap: 24px;
            padding-top: 16px;
            border-top: 1px solid #e0e0e0;
        }

        .footer-action {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            cursor: pointer;
        }

        .action-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .action-content h4 {
            font-size: 14px;
            font-weight: 600;
            color: rgba(0, 0, 0, 0.9);
            margin-bottom: 2px;
        }

        .action-content p {
            font-size: 12px;
            color: rgba(0, 0, 0, 0.6);
        }

        .footer-bottom {
            margin-top: 24px;
            padding-top: 16px;
            border-top: 1px solid #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12px;
            color: rgba(0, 0, 0, 0.6);
        }

        .language-selector {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 4px 12px;
            border: 1px solid rgba(0, 0, 0, 0.6);
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            color: rgba(0, 0, 0, 0.9);
        }

        .language-selector:hover {
            background: rgba(0, 0, 0, 0.04);
        }

        @media (max-width: 1024px) {
            .footer-sections {
                grid-template-columns: repeat(2, 1fr);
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

            .footer-sections {
                grid-template-columns: 1fr;
            }

            .footer-actions {
                flex-direction: column;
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
                    <span>Probar Premium por 0 MXN</span>
                </a>
            </div>
        </div>
    </nav>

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
</body>
</html>