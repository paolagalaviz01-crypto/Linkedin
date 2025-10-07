<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LinkedIn</title>

    {{-- Enlazamos la hoja de estilos desde public/css/inicio.css --}}
    <link rel="stylesheet" href="{{ asset('css/inicio.css') }}">
</head>
<body>

    <header class="linkedin-header">
        
        {{-- Sección Izquierda: Logo + Barra de Búsqueda --}}
        <div class="header-left">
            <div class="linkedin-logo">Linkedin</div>
            <div class="search-bar">
                <span class="search-icon">🔍</span>
                <input type="text" placeholder="Buscar">
            </div>
        </div>

        {{-- Sección Central: Navegación Principal --}}
        <nav class="header-center">
            <div class="nav-item active">
                <span class="nav-icon">🏠</span>
                <span class="nav-text">Inicio</span>
            </div>
            <div class="nav-item">
                <span class="nav-icon">👥</span>
                <span class="nav-text">Mi red</span>
            </div>
            <div class="nav-item">
                <span class="nav-icon">💼</span>
                <span class="nav-text">Empleos</span>
            </div>
            <div class="nav-item">
                <span class="nav-icon">💬</span>
                <span class="nav-text">Mensajes</span>
            </div>
            <div class="nav-item">
                <span class="nav-icon">🔔</span>
                <span class="nav-text">Notificaciones</span>
            </div>
            <div class="nav-item">
                <span class="nav-icon">👤</span>
                <span class="nav-text">Yo</span>
            </div>
        </nav>

        {{-- Sección Derecha: Opciones de Negocios y Premium --}}
        <div class="header-right">
            <div class="nav-item vertical-separator">
                <span class="nav-icon">🌐</span>
                <span class="nav-text">Para negocios</span>
            </div>
            <div class="nav-item premium-btn">
                <span class="nav-text">Probar Premium</span>
                <span class="nav-amount">por 0 MXN</span>
            </div>
        </div>
    </header>

</body>
</html>
