<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LinkedIn - Iniciar sesión o registrarse</title>
    <link rel="stylesheet" href="{{ asset('css/pantallainicio.css') }}">
    
    
</head>
<body>
    <nav class="navbar">
        <div class="logo">Linked<span>in</span></div>

        <div class="nav-links">
            <!-- Iconos de navegación... (sin cambios) -->
            <a href="#" class="nav-link">
                <!-- Icono de Artículos destacados -->
                <svg class="svg-icon" viewBox="0 0 384 512">
                    <path d="M384 192C384 213.3 368.5 240 348.3 240H112C85.5 240 64 218.5 64 192V64C64 37.54 85.54 16 112 16H348.3C368.5 16 384 42.74 384 64V192zM112 400C112 426.5 85.5 448 58.75 448H16C-5.521 448-16 421.3-16 400V272C-16 250.7-5.521 224 16 224H240C266.5 224 288 245.5 288 272V448C288 474.5 266.5 496 240 496H58.75C38.54 496 16 469.3 16 448V272"/>
                </svg>
                Artículos destacados
            </a>
            <a href="#" class="nav-link">
                <!-- Icono de Personas -->
                <svg class="svg-icon" viewBox="0 0 640 512">
                    <path d="M144 144c-28.91 0-56.12 9.293-78.53 25.13l13.59 13.59C97.16 171.1 120.3 160 144 160c52.92 0 96 43.08 96 96s-43.08 96-96 96c-23.71 0-46.85-11.08-62.94-28.72l-13.59 13.59C87.88 362.7 115.1 372 144 372c70.69 0 128-57.31 128-128S214.7 144 144 144zM496 144c-28.91 0-56.12 9.293-78.53 25.13l13.59 13.59C449.16 171.1 472.3 160 496 160c52.92 0 96 43.08 96 96s-43.08 96-96 96c-23.71 0-46.85-11.08-62.94-28.72l-13.59 13.59C439.88 362.7 467.1 372 496 372c70.69 0 128-57.31 128-128S566.7 144 496 144zM320 256c0-17.67 14.33-32 32-32s32 14.33 32 32v64c0 17.67-14.33 32-32 32s-32-14.33-32-32V256z"/>
                </svg>
                Personas
            </a>
            <a href="#" class="nav-link">
                <!-- Icono de Learning -->
                <svg class="svg-icon" viewBox="0 0 640 512">
                    <path d="M128 0C128 35.34 100.7 64 64 64H17.64C7.817 64 0 71.82 0 81.64v352.7c0 9.824 7.817 17.64 17.64 17.64H64c35.34 0 64 28.66 64 64V0zM176 176c-35.34 0-64 28.66-64 64v192c0 35.34 28.66 64 64 64H608C625.7 496 640 481.7 640 464V240C640 204.7 611.3 176 576 176H176zM464 288C481.7 288 496 302.3 496 320V416C496 433.7 481.7 448 464 448H352C334.3 448 320 433.7 320 416V320C320 302.3 334.3 288 352 288H464z"/>
                </svg>
                Learning
            </a>
            <a href="#" class="nav-link">
                <!-- Icono de Empleos -->
                <svg class="svg-icon" viewBox="0 0 512 512">
                    <path d="M224 160c-26.51 0-48 21.49-48 48V256c0 26.51 21.49 48 48 48H288c26.51 0 48-21.49 48-48V208c0-26.51-21.49-48-48-48H224zM112 112v40c0 4.418 3.582 8 8 8h64c4.418 0 8-3.582 8-8v-40H112zM336 112v40c0 4.418 3.582 8 8 8h64c4.418 0 8-3.582 8-8v-40H336zM464 0H48C21.49 0 0 21.49 0 48v416c0 26.51 21.49 48 48 48h416c26.51 0 48-21.49 48-48V48C512 21.49 490.5 0 464 0zM400 32H112C78.78 32 64 60.12 64 77.02V96h384V77.02C448 60.12 433.2 32 400 32zM448 464H64V128h384V464z"/>
                </svg>
                Empleos
            </a>
            <a href="#" class="nav-link">
                <!-- Icono de Juegos -->
                <svg class="svg-icon" viewBox="0 0 512 512">
                    <path d="M0 96C0 78.33 14.33 64 32 64h128C173.7 64 192 78.33 192 96v128C192 233.7 173.7 256 160 256H32C14.33 256 0 241.7 0 224V96zM0 384C0 366.3 14.33 352 32 352h128C173.7 352 192 366.3 192 384v128C192 514.8 173.7 512 160 512H32C14.33 512 0 497.7 0 480V384zM320 64h160C497.7 64 512 78.33 512 96v128C512 233.7 497.7 256 480 256H320C302.3 256 288 241.7 288 224V96C288 78.33 302.3 64 320 64zM288 384C288 366.3 302.3 352 320 352h160C497.7 352 512 366.3 512 384v128C512 514.8 497.7 512 480 512H320C302.3 512 288 497.7 288 480V384z"/>
                </svg>
                Juegos
            </a>
            <a href="#" class="nav-link nav-link-app">
                <!-- Icono de Descargar -->
                <svg class="svg-icon" viewBox="0 0 512 512">
                    <path d="M464 288H336v64h-64v-64H112c-8.836 0-16 7.164-16 16v96c0 8.836 7.164 16 16 16h256c8.836 0 16-7.164 16-16v-96c0-8.836-7.164-16-16-16zm-176-74.07v101.4c0 4.414 3.586 8 8 8h64c4.414 0 8-3.586 8-8v-101.4l51.52 51.52c3.125 3.125 8.188 3.125 11.31 0s3.125-8.188 0-11.31l-70.52-70.52c-4.688-4.688-12.29-4.688-16.97 0L171.1 266.2c-3.125 3.125-3.125 8.188 0 11.31s8.188 3.125 11.31 0L288 213.9zM48 48h416c26.51 0 48 21.49 48 48v160c0 26.51-21.49 48-48 48H48c-26.51 0-48-21.49-48-48V96C0 69.49 21.49 48 48 48z"/>
                </svg>
                Descargar la aplicación
            </a>

            <div class="separator"></div>

            <!-- Botones de acción -->
            <a href="register" class="btn-join">Unirse ahora</a>
            
            <!-- ENLACE DE NAVEGACIÓN (Navbar) -->
            <a href="login" class="btn-signin">Iniciar sesión</a>
        </div>
    </nav>

    <!-- --------------------------------------- -->
    <!-- VISTA PRINCIPAL (HERO) -->
    <!-- --------------------------------------- -->
    <div id="hero-view">
        <section class="hero">
            <div class="hero-content">
                <h1>¡Te damos la bienvenida a tu comunidad profesional!</h1>
                
                <div class="login-form-home">
                    <!--
                        MODIFICACIÓN CLAVE: 
                        Cambiamos <button> por <a> para usar la ruta de Laravel. 
                        Usamos la clase 'email-btn-link' para mantener el mismo estilo de botón.
                        Asumimos que la ruta de login es /login.
                    -->
                    <a href="/login" class="email-btn-link">
                        Iniciar sesion con el email
                    </a>

                    <p class="terms">
                        Al hacer clic en «Continuar» para unirte o iniciar sesión, aceptas las 
                        <a href="#">Condiciones de uso</a>, la 
                        <a href="#">Política de privacidad</a> y la 
                        <a href="#">Política de cookies</a> de LinkedIn.
                    </p>

                    <p class="signup-link">
                        ¿Estás empezando a usar LinkedIn? <a href="register">Únete ahora</a>
                    </p>
                </div>
            </div>

            <div class="hero-image">
                <div class="illustration">
                    <!-- Decoraciones -->
                    <div class="decoration decoration-1"></div>
                    <div class="decoration decoration-2"></div>
                    <div class="decoration decoration-3"></div>
                    <div class="decoration decoration-guitar"></div>
                    
                    <!-- Personaje principal y silla -->
                    <div class="illustration-person">
                        <div class="illustration-head"></div>
                        <div class="illustration-laptop"></div>
                    </div>
                    <div class="illustration-chair"></div>
                </div>
            </div>
        </section>
    </div>

    <!-- --------------------------------------- -->
    <!-- VISTA DE LOGIN (ELIMINADA) -->
    <!-- Hemos eliminado la vista #login-view, ya que ahora el botón debe redirigir a una ruta de Laravel. -->
    <!-- --------------------------------------- -->


    <!-- --------------------------------------- -->
    <!-- SCRIPT DE MANEJO DE VISTAS (ELIMINADO) -->
    <!-- La función showView() ha sido eliminada. -->
    <!-- --------------------------------------- -->
</body>
</html>