<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LinkedIn - Iniciar sesión</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, system-ui, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', 'Fira Sans', Ubuntu, Oxygen, 'Oxygen Sans', Cantarell, 'Droid Sans', 'Apple Color Emoji', 'Segoe UI Emoji', 'Segoe UI Symbol', 'Lucida Grande', Helvetica, Arial, sans-serif;
            background-color: #ffffff;
            color: #000000;
        }

        .container {
            max-width: 1128px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* Header */
        .header {
            padding: 24px 0;
        }

        .logo {
            color: #0a66c2;
            font-size: 32px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        /* Main Content */
        .main-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 40px 0;
            min-height: calc(100vh - 200px);
        }

        .welcome-box {
            text-align: center;
            margin-bottom: 24px;
        }

        .welcome-title {
            font-size: 32px;
            font-weight: 400;
            color: rgba(0, 0, 0, 0.9);
            margin-bottom: 8px;
        }

        .welcome-subtitle {
            font-size: 14px;
            color: rgba(0, 0, 0, 0.6);
            line-height: 1.5;
        }

        /* Account Card */
        .account-card {
            background: #ffffff;
            border: 1px solid rgba(0, 0, 0, 0.15);
            border-radius: 8px;
            padding: 24px;
            width: 100%;
            max-width: 400px;
            margin-bottom: 16px;
        }

        .account-item {
            display: flex;
            align-items: center;
            padding: 12px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.2s;
            position: relative;
        }

        .account-item:hover {
            background-color: rgba(0, 0, 0, 0.04);
        }

        .account-avatar {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background-color: #ddd;
            margin-right: 12px;
            flex-shrink: 0;
        }

        .account-info {
            flex: 1;
        }

        .account-name {
            font-size: 16px;
            font-weight: 600;
            color: rgba(0, 0, 0, 0.9);
            margin-bottom: 2px;
        }

        .account-email {
            font-size: 14px;
            color: rgba(0, 0, 0, 0.6);
        }

        .account-menu {
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(0, 0, 0, 0.6);
            font-size: 20px;
        }

        .divider {
            height: 1px;
            background-color: rgba(0, 0, 0, 0.15);
            margin: 16px 0;
        }

        .other-account {
            display: flex;
            align-items: center;
            padding: 12px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .other-account:hover {
            background-color: rgba(0, 0, 0, 0.04);
        }

        .other-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background-color: #e0e0e0;
            margin-right: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .plus-icon {
            font-size: 24px;
            color: rgba(0, 0, 0, 0.4);
        }

        .other-text {
            font-size: 14px;
            color: rgba(0, 0, 0, 0.9);
        }

        /* Join Now */
        .join-text {
            text-align: center;
            font-size: 14px;
            color: rgba(0, 0, 0, 0.6);
            max-width: 400px;
        }

        .join-link {
            color: #0a66c2;
            text-decoration: none;
            font-weight: 600;
        }

        .join-link:hover {
            text-decoration: underline;
        }

        /* Footer */
        .footer {
            border-top: 1px solid rgba(0, 0, 0, 0.15);
            padding: 24px 0;
            margin-top: auto;
        }

        .footer-content {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 16px;
        }

        .footer-logo {
            color: #0a66c2;
            font-size: 14px;
            font-weight: 700;
            margin-right: 8px;
        }

        .footer-text {
            font-size: 12px;
            color: rgba(0, 0, 0, 0.6);
            margin-right: 8px;
        }

        .footer-links {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            align-items: center;
        }

        .footer-link {
            font-size: 12px;
            color: rgba(0, 0, 0, 0.6);
            text-decoration: none;
        }

        .footer-link:hover {
            color: #0a66c2;
            text-decoration: underline;
        }

        .language-selector {
            display: flex;
            align-items: center;
            font-size: 12px;
            color: rgba(0, 0, 0, 0.6);
            cursor: pointer;
        }

        .language-selector:hover {
            color: #0a66c2;
        }

        @media (max-width: 768px) {
            .welcome-title {
                font-size: 24px;
            }

            .account-card {
                max-width: 100%;
            }

            .footer-content {
                flex-direction: column;
                gap: 8px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="header">
            <div class="logo">Linked<span style="background: #0a66c2; color: white; padding: 2px 4px; border-radius: 2px; font-size: 24px;">in</span></div>
        </header>

        <main class="main-content">
            <div class="welcome-box">
                <h1 class="welcome-title">¡Hola de nuevo!</h1>
                <p class="welcome-subtitle">¿Te vas a perder tu siguiente gran oportunidad? Inicia sesión para estar al día de tu entorno profesional.</p>
            </div>

            <div class="account-card">
                <div class="account-item">
                    <div class="account-avatar">
                        <!-- Aquí iría la imagen del perfil -->
                        <img src="{{ asset('images/profile-placeholder.jpg') }}" alt="Profile" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
                    </div>
                    <div class="account-info">
                        <div class="account-name">ANGEL JACIEL MILLAN OSUNA</div>
                        <div class="account-email">a******@info.uas.edu.mx</div>
                    </div>
                    <div class="account-menu">⋮</div>
                </div>

                <div class="divider"></div>

                <div class="other-account">
                    <div class="other-avatar">
                        <span class="plus-icon">+</span>
                    </div>
                    <div class="other-text">Iniciar sesión con otra cuenta</div>
                </div>
            </div>

            <p class="join-text">
                ¿Estás empezando a usar LinkedIn? <a href="#" class="join-link">Unirse ahora</a>
            </p>
        </main>

        <footer class="footer">
            <div class="footer-content">
                <span class="footer-logo">Linked<span style="background: #0a66c2; color: white; padding: 1px 3px; border-radius: 2px; font-size: 10px;">in</span></span>
                <span class="footer-text">© 2025</span>
                <div class="footer-links">
                    <a href="#" class="footer-link">Condiciones de uso</a>
                    <a href="#" class="footer-link">Política de privacidad</a>
                    <a href="#" class="footer-link">Pautas comunitarias</a>
                    <a href="#" class="footer-link">Política de cookies</a>
                    <a href="#" class="footer-link">Política de copyright</a>
                    <a href="#" class="footer-link">Enviar comentarios</a>
                    <span class="language-selector">Idioma ▼</span>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>