<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LinkedIn - Iniciar sesión o registrarse</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, system-ui, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: white;
            color: rgba(0, 0, 0, 0.9);
        }

        /* Navbar */
        .navbar {
            padding: 0 24px;
            height: 54px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: 1128px;
            margin: 0 auto;
        }

        .logo {
            font-size: 32px;
            color: #0a66c2;
            font-weight: 700;
            letter-spacing: -2px;
        }

        .nav-links {
            display: flex;
            gap: 24px;
            align-items: center;
        }

        .nav-link {
            color: rgba(0, 0, 0, 0.6);
            text-decoration: none;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 4px;
            transition: color 0.2s;
        }

        .nav-link:hover {
            color: rgba(0, 0, 0, 0.9);
        }

        .nav-link i {
            font-size: 14px;
        }

        .btn-join {
            padding: 10px 24px;
            border: none;
            background: transparent;
            color: rgba(0, 0, 0, 0.6);
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            border-radius: 24px;
            transition: all 0.2s;
        }

        .btn-join:hover {
            background: rgba(0, 0, 0, 0.08);
            color: rgba(0, 0, 0, 0.9);
        }

        .btn-signin {
            padding: 10px 24px;
            border: 1px solid #0a66c2;
            background: transparent;
            color: #0a66c2;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            border-radius: 24px;
            transition: all 0.2s;
        }

        .btn-signin:hover {
            background: #e8f3fc;
            border-width: 2px;
        }

        /* Hero Section */
        .hero {
            max-width: 1128px;
            margin: 0 auto;
            padding: 40px 24px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 48px;
            align-items: center;
        }

        .hero-content h1 {
            font-size: 56px;
            color: #8f5849;
            line-height: 1.2;
            margin-bottom: 24px;
            font-weight: 300;
        }

        .login-form {
            background: white;
            max-width: 400px;
        }

        .google-btn {
            width: 100%;
            padding: 12px 24px;
            border: 1px solid rgba(0, 0, 0, 0.6);
            background: white;
            border-radius: 24px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 16px;
            transition: all 0.2s;
        }

        .google-btn:hover {
            background: rgba(0, 0, 0, 0.08);
            border-color: rgba(0, 0, 0, 0.9);
        }

        .google-icon {
            width: 20px;
            height: 20px;
        }

        .microsoft-btn {
            width: 100%;
            padding: 12px 24px;
            border: 1px solid rgba(0, 0, 0, 0.6);
            background: white;
            border-radius: 24px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 16px;
            transition: all 0.2s;
        }

        .microsoft-btn:hover {
            background: rgba(0, 0, 0, 0.08);
            border-color: rgba(0, 0, 0, 0.9);
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 16px 0;
            color: rgba(0, 0, 0, 0.6);
            font-size: 14px;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(0, 0, 0, 0.15);
        }

        .divider::before {
            margin-right: 16px;
        }

        .divider::after {
            margin-left: 16px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            margin-bottom: 4px;
            font-size: 14px;
            color: rgba(0, 0, 0, 0.6);
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid rgba(0, 0, 0, 0.6);
            border-radius: 4px;
            font-size: 16px;
            transition: border-color 0.2s;
        }

        .form-group input:focus {
            outline: none;
            border-color: #0a66c2;
            border-width: 2px;
        }

        .forgot-password {
            color: #0a66c2;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            display: block;
            margin-bottom: 16px;
        }

        .forgot-password:hover {
            text-decoration: underline;
        }

        .btn-submit {
            width: 100%;
            padding: 12px 24px;
            border: none;
            background: #0a66c2;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            border-radius: 24px;
            transition: background 0.2s;
        }

        .btn-submit:hover {
            background: #004182;
        }

        .terms {
            margin-top: 16px;
            font-size: 12px;
            color: rgba(0, 0, 0, 0.6);
            text-align: center;
            line-height: 1.5;
        }

        .terms a {
            color: #0a66c2;
            text-decoration: none;
        }

        .terms a:hover {
            text-decoration: underline;
        }

        .signup-link {
            margin-top: 24px;
            text-align: center;
            font-size: 16px;
        }

        .signup-link a {
            color: #0a66c2;
            text-decoration: none;
            font-weight: 600;
        }

        .signup-link a:hover {
            text-decoration: underline;
        }

        .hero-image {
            width: 100%;
            height: auto;
            max-width: 700px;
        }

        .illustration {
            width: 100%;
            height: 560px;
            background: linear-gradient(135deg, #f5f5f5 0%, #e8e8e8 100%);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .illustration-person {
            width: 200px;
            height: 300px;
            background: #2d5f5d;
            border-radius: 20px 20px 0 0;
            position: relative;
            bottom: -100px;
        }

        .illustration-head {
            width: 80px;
            height: 80px;
            background: #8b6f47;
            border-radius: 50%;
            position: absolute;
            top: -40px;
            left: 50%;
            transform: translateX(-50%);
        }

        .illustration-laptop {
            width: 120px;
            height: 80px;
            background: #1a1a1a;
            border-radius: 4px;
            position: absolute;
            top: 80px;
            left: 50%;
            transform: translateX(-50%);
        }

        .illustration-chair {
            width: 140px;
            height: 100px;
            background: #c8d5d0;
            border-radius: 10px;
            position: absolute;
            bottom: 20px;
        }

        .decoration {
            position: absolute;
            background: #c8d5d0;
            border-radius: 8px;
        }

        .decoration-1 {
            width: 100px;
            height: 100px;
            top: 40px;
            left: 40px;
            background: linear-gradient(135deg, #7cb8a8 0%, #5a9b8b 100%);
        }

        .decoration-2 {
            width: 80px;
            height: 120px;
            top: 60px;
            right: 60px;
            background: linear-gradient(135deg, #e8c4a8 0%, #d4a888 100%);
        }

        .decoration-3 {
            width: 60px;
            height: 60px;
            bottom: 100px;
            left: 80px;
            background: linear-gradient(135deg, #d89b9b 0%, #c87b7b 100%);
            border-radius: 50%;
        }

        .decoration-guitar {
            width: 50px;
            height: 120px;
            bottom: 80px;
            right: 40px;
            background: #d4864f;
            border-radius: 30px;
        }

        /* Articles Section */
        .articles-section {
            background: #f3f2ef;p
            padding: 72px 24px;p
        }p
p
        .articles-container {p
            max-width: 1128px;p
            margin: 0 auto;p
        }

        .articles-content {
            margin-bottom: 32px;
        }

        .articles-content h2 {
            font-size: 36px;
            color: rgba(0, 0, 0, 0.9);
            margin-bottom: 16px;
            font-weight: 400;
        }

        .articles-content p {
            font-size: 16px;
            color: rgba(0, 0, 0, 0.6);
            line-height: 1.5;
            max-width: 600px;
        }

        .topics-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .topic-pill {
            padding: 12px 24px;
            background: white;
            border: 1px solid rgba(0, 0, 0, 0.6);
            border-radius: 24px;
            font-size: 16px;
            color: rgba(0, 0, 0, 0.9);
            cursor: pointer;
            transition: all 0.2s;
            font-weight: 500;
        }

        .topic-pill:hover {
            background: rgba(0, 0, 0, 0.08);
            border-color: rgba(0, 0, 0, 0.9);
        }

        @media (max-width: 768px) {
            .hero {
                grid-template-columns: 1fr;
                padding: 24px;
            }

            .hero-content h1 {
                font-size: 36px;
            }

            .illustration {
                height: 400px;
            }

            .nav-links {
                display: none;
            }

            .articles-content h2 {
                font-size: 28px;
            }

            .topic-pill {
                font-size: 14px;
                padding: 10px 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="logo">Linked<span style="background: #0a66c2; color: white; padding: 0 4px; border-radius: 2px;">in</span></div>
        <div class="nav-links">
            <a href="#" class="nav-link">
                <i class="fas fa-align-justify"></i>
                Artículos
            </a>
            <a href="#" class="nav-link">
                <i class="fas fa-users"></i>
                Personas
            </a>
            <a href="#" class="nav-link">
                <i class="fas fa-play-circle"></i>
                Learning
            </a>
            <a href="#" class="nav-link">
                <i class="fas fa-briefcase"></i>
                Empleos
            </a>
            <a href="#" class="nav-link">
                <i class="fas fa-th"></i>
                Juegos
            </a>
            <a href="#" class="nav-link">
                <i class="fas fa-download"></i>
                Descargar la aplicación
            </a>
            <button class="btn-join">Unirse ahora</button>
            <button class="btn-signin">Iniciar sesión</button>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>¡Te damos la bienvenida a tu comunidad profesional!</h1>
            
            <div class="login-form">
                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    
                    <button type="button" class="google-btn">
                        <svg class="google-icon" viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                        </svg>
                        Continuar con Google
                    </button>

                    <button type="button" class="microsoft-btn">
                        <svg class="google-icon" viewBox="0 0 23 23">
                            <path fill="#f25022" d="M0 0h10.931v10.931H0z"/>
                            <path fill="#7fba00" d="M12.069 0H23v10.931H12.069z"/>
                            <path fill="#00a4ef" d="M0 12.069h10.931V23H0z"/>
                            <path fill="#ffb900" d="M12.069 12.069H23V23H12.069z"/>
                        </svg>
                        Continuar con Microsoft
                    </button>

                    <div class="divider">o</div>

                    <div class="form-group">
                        <label for="email">Correo electrónico o teléfono</label>
                        <input type="email" id="email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Contraseña</label>
                        <input type="password" id="password" name="password" required>
                    </div>

                    <a href="#" class="forgot-password">¿Olvidaste tu contraseña?</a>

                    <button type="submit" class="btn-submit">Iniciar sesión</button>
                </form>

                <p class="terms">
                    Al hacer clic en «Continuar» para unirte o iniciar sesión, aceptas las 
                    <a href="#">Condiciones de uso</a>, la 
                    <a href="#">Política de privacidad</a> y la 
                    <a href="#">Política de cookies</a> de LinkedIn.
                </p>

                <p class="signup-link">
                    ¿Estás empezando a usar LinkedIn? <a href="#">Únete ahora</a>
                </p>
            </div>
        </div>

        <div class="hero-image">
            <div class="illustration">
                <div class="decoration decoration-1"></div>
                <div class="decoration decoration-2"></div>
                <div class="decoration decoration-3"></div>
                <div class="decoration decoration-guitar"></div>
                
                <div class="illustration-person">
                    <div class="illustration-head"></div>
                    <div class="illustration-laptop"></div>
                </div>
                <div class="illustration-chair"></div>
            </div>
        </div>
    </section>

    <!-- Articles Section -->
    <section class="articles-section">
        <div class="articles-container">
            <div class="articles-content">
                <h2>Echa un vistazo a los artículos colaborativos</h2>
                <p>Queremos impulsar los conocimientos de la comunidad de una forma nueva. Los expertos añaden información directamente a cada artículo, que comenzó con la ayuda de IA.</p>
            </div>
            
            <div class="topics-grid">
                <button class="topic-pill">Marketing</button>
                <button class="topic-pill">Administración pública</button>
                <button class="topic-pill">Asistencia sanitaria</button>
                <button class="topic-pill">Ingeniería</button>
                <button class="topic-pill">Servicios de TI</button>
                <button class="topic-pill">Sostenibilidad</button>
                <button class="topic-pill">Administración de empresas</button>
                <button class="topic-pill">Telecomunicaciones</button>
            </div>
        </div>
    </section>
</body>
</html>