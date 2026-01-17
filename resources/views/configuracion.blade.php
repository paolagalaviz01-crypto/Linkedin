<?php
// 1. DEFINIR LAS SECCIONES
$secciones = [
    'preferencias' => [
        'titulo' => 'Preferencias de la cuenta',
        'icono' => 'fa-solid fa-circle' 
    ],
    'seguridad' => [
        'titulo' => 'Inicio de sesión y seguridad',
        'icono' => 'fa-solid fa-lock'
    ],
    'visibilidad' => [
        'titulo' => 'Visibilidad',
        'icono' => 'fa-solid fa-eye'
    ],
    'privacidad' => [
        'titulo' => 'Privacidad de datos',
        'icono' => 'fa-solid fa-shield'
    ],
    'publicidad' => [
        'titulo' => 'Datos de publicidad',
        'icono' => 'fa-solid fa-rectangle-ad'
    ],
    'notificaciones' => [
        'titulo' => 'Notificaciones',
        'icono' => 'fa-solid fa-bell'
    ]
];

// 2. OBTENER LA SECCIÓN ACTUAL
$seccion_actual = $_GET['seccion'] ?? 'preferencias'; 
// AHORA INCLUYE 'modo_oscuro' y 'verificaciones' para ocultar el sidebar
$es_subpagina = ($seccion_actual == 'info_detallada' || $seccion_actual == 'modo_oscuro' || $seccion_actual == 'verificaciones');
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configuración</title>
 <link rel="stylesheet" href="{{ asset('css/configuracion.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <?php if ($es_subpagina): ?>
    <style>
        .settings-wrapper {
            grid-template-columns: 1fr;
        }
        .settings-sidebar {
            display: none;
        }
    </style>
    <?php endif; ?>

</head>
<body>
    <header class="top-header">
        <a href="{{ route('home') }}" class="logo-link">
            <div class="linkedin-logo-text">LinkedIn</div>
        </a>
        <div class="user-profile-menu-container">
            <div class="user-avatar">R</div>
            
            <div class="profile-menu">
                <div class="profile-info-card">
                    <div class="avatar-large">R</div>
                    <div class="user-details">
                        <div class="name">RAUL FERNANDO<br>CONTRERAS VILLAGOMEZ</div>
                        <div class="title">Estudiante en facultad de informatica culiacan</div>
                    </div>
                </div>
                <a href="#" class="btn-ver-perfil">Ver perfil</a>
                <div class="menu-divider"></div>
                <a href="#" class="menu-item">Centro de ayuda</a>
                <a href="#" class="menu-item">Cerrar sesión</a>
            </div>
        </div>
    </header>

    <div class="settings-wrapper">
        
        <?php if (!$es_subpagina): ?>
        <aside class="settings-sidebar">
            <h1 class="sidebar-title"><div class="user-avatar-small">R</div> Ajustes</h1>
            <nav>
                <ul>
                    <?php
                    foreach ($secciones as $slug => $datos) :
                        // Determina si el elemento está activo
                        $clase_activa = ($slug == $seccion_actual) ? 'active' : ''; 
                        // Cambia el icono si la sección actual es 'preferencias'
                        $icono_clase = ($slug == 'preferencias' && $slug == $seccion_actual) ? 'fa-solid fa-circle' : $datos['icono'];
                        // Añadir clase de color al icono si es el icono especial de preferencias
                        $icono_extra_clase = ($slug == 'preferencias') ? 'icon-green' : '';
                    ?>
                        <li>
                            <a href="?seccion=<?php echo $slug; ?>" class="<?php echo $clase_activa; ?>">
                                <i class="<?php echo $icono_clase; ?> <?php echo $icono_extra_clase; ?>"></i>
                                <span><?php echo $datos['titulo']; ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        </aside>
        <?php endif; ?>

        <main class="settings-content">
            
            <?php 
            switch ($seccion_actual):
                
                // =============================================================
                // CASO 1: PREFERENCIAS DE LA CUENTA
                // =============================================================
                case 'preferencias':
            ?>
                    <div class="setting-panel card-panel">
                        <h2>Información del perfil</h2>
                        <a href="#" class="setting-item">
                            <span>Nombre, ubicación y sector</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                        <a href="?seccion=info_detallada" class="setting-item"> 
                            <span>Información personal detallada</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                        <a href="?seccion=verificaciones" class="setting-item"> <span>Verificaciones</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                    </div>

                    <div class="setting-panel card-panel">
                        <h2>Visualización</h2>
                        <a href="?seccion=modo_oscuro" class="setting-item"> <span>Modo oscuro</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                    </div>

                    <div class="setting-panel card-panel">
                        <h2>Preferencias generales</h2>
                        <a href="#" class="setting-item">
                            <span>Idioma</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                        <a href="#" class="setting-item">
                            <span>Idioma del contenido</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                        <a href="#" class="setting-item">
                            <span>Reproducir vídeos automáticamente</span>
                            <span class="current-value">
                                Sí
                                <span class="arrow">&rarr;</span>
                            </span>
                        </a>
                        <a href="#" class="setting-item">
                            <span>Efectos de sonido</span>
                            <span class="current-value">
                                Sí
                                <span class="arrow">&rarr;</span>
                            </span>
                        </a>
                        <a href="#" class="setting-item">
                            <span>Mostrar las fotos de perfil</span>
                            <span class="current-value">
                                Todos los miembros de LinkedIn
                                <span class="arrow">&rarr;</span>
                            </span>
                        </a>
                        <a href="#" class="setting-item">
                            <span>Vista preferida del feed</span>
                            <span class="current-value">
                                Publicaciones más relevantes (recomendada)
                                <span class="arrow">&rarr;</span>
                            </span>
                        </a>
                        <a href="#" class="setting-item">
                            <span>Personas que has dejado de seguir</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                    </div>
                    <div class="setting-panel card-panel">
                        <h2>Opciones de sincronización</h2>
                        <a href="#" class="setting-item">
                            <span>Sincronizar calendario</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                        <a href="#" class="setting-item">
                            <span>Sincronizar contactos</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                    </div>

                    <div class="setting-panel card-panel">
                        <h2>Suscripciones y pagos</h2>
                        <a href="#" class="setting-item">
                            <span>Abonarse gratis</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                        <a href="#" class="setting-item">
                            <span>Ver historial de compras</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                    </div>

                    <div class="setting-panel card-panel">
                        <h2>Socios y servicios</h2>
                        <a href="#" class="setting-item">
                            <span>Microsoft</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                    </div>

                    <div class="setting-panel card-panel">
                        <h2>Gestión de la cuenta</h2>
                        <a href="#" class="setting-item">
                            <span>Pausar cuenta</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                        <a href="#" class="setting-item">
                            <span>Cerrar y eliminar cuenta</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                    </div>
            <?php
                    break;
                
                // =============================================================
                // CASO 2: SUB-PÁGINA DE INFORMACIÓN DETALLADA
                // =============================================================
                case 'info_detallada': 
            ?>
                    <div class="subpage-content card-panel">
                        <a href="?seccion=preferencias" class="back-link">&larr; Volver</a>
                        
                        <h2>Información detallada</h2>
                        <p class="subpage-description">Esta es la información que nos has proporcionado sobre ti. No se mostrará en tu perfil.</p>
                        <p class="subpage-description">Siempre puedes eliminar la información personal indicada en estas categorías.</p>
                        
                        <button class="btn-eliminar">Eliminar</button>
                        
                        <div class="form-group">
                            <label for="genero">Identidad de género</label>
                            <p class="description">Indica tu identidad de género</p>
                            <select id="genero" name="genero">
                                <option value="seleccionar">Seleccionar</option>
                                <option value="hombre" selected>Hombre</option>
                                <option value="mujer">Mujer</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="discapacidad">Discapacidad</label>
                            <p class="description">¿Tienes alguna discapacidad que te impida llevar una vida normal o la has tenido antes?</p>
                            <select id="discapacidad" name="discapacidad">
                                <option value="seleccionar" selected>Seleccionar</option>
                                <option value="si">Sí, tengo (o he tenido) una discapacidad</option>
                                <option value="no">No, no tengo ninguna discapacidad</option>
                                <option value="preferir">Prefiero no responder</option>
                            </select>
                        </div>
                        
                        <div class="data-use-box">
                            <h4>Cómo utiliza LinkedIn estos datos</h4>
                            <p>Esta información no se mostrará en tu perfil. La usaremos para ofrecer estadísticas generales sobre el mercado laboral y los sueldos; para mostrarte noticias, anuncios y otro contenido personalizado; y para ofrecer herramientas e información que ayuden a las empresas a llegar a una lista diversa de candidatos. <a href="#">Más información</a></p>
                        </div>

                        <div class="action-buttons">
                            <button class="btn-guardar">Aceptar y guardar</button>
                        </div>
                    </div>
            <?php
                    break;

                // =============================================================
                // CASO 3: SUB-PÁGINA DE MODO OSCURO
                // =============================================================
                case 'modo_oscuro': 
            ?>
                    <div class="subpage-content card-panel">
                        <a href="?seccion=preferencias" class="back-link">&larr; Volver</a>
                        
                        <h2>Modo oscuro</h2>
                        <p class="subpage-description">Elige cómo ver LinkedIn en este dispositivo.</p>

                        <div class="mode-selector">
                            
                            <div class="radio-option">
                                <input type="radio" id="device_mode" name="dark_mode" value="device"> 
                                <label for="device_mode">
                                    <span class="custom-radio"></span>
                                    Ajustes del dispositivo
                                </label>
                            </div>
                            
                            <div class="radio-option">
                                <input type="radio" id="always_on" name="dark_mode" value="dark">
                                <label for="always_on">
                                    <span class="custom-radio"></span>
                                    Siempre activado
                                </label>
                            </div>
                            
                            <div class="radio-option">
                                <input type="radio" id="always_off" name="dark_mode" value="light">
                                <label for="always_off">
                                    <span class="custom-radio"></span>
                                    Siempre desactivado
                                </label>
                            </div>
                            
                            <p class="mode-info">Si eliges los ajustes del dispositivo, usaremos el modo que ya esté configurado.</p>
                        </div>

                    </div>
            <?php
                    break;
                
                // =============================================================
                // CASO 4: SUB-PÁGINA DE VERIFICACIONES (¡AÑADIDA!)
                // =============================================================
                case 'verificaciones':
            ?>
                    <div class="subpage-content card-panel">
                        <a href="?seccion=preferencias" class="back-link">&larr; Volver</a>
                        
                        <h2>Verificaciones</h2>
                        
                        <p>Aún no tienes ninguna verificación asociada a tu cuenta (por ejemplo, email del trabajo). <a href="https://www.linkedin.com/help/linkedin/answer/a1359065?openinweb=true" target="_blank">Más información sobre las verificaciones.</a></p>
                    </div>
            <?php
                    break;

                // =============================================================
                // CASO 5: INICIO DE SESIÓN Y SEGURIDAD
                // =============================================================
                case 'seguridad':
            ?>
               <div class="setting-panel card-panel">
                        <h2>Acceso a la cuenta</h2>
  <a href="#" class="setting-item">
                            <span>Direcciones de email</span>
                            <span class="arrow">&rarr;</span>
                        </a>
 <a href="#" class="setting-item">
                            <span>Números de teléfono</span>
                            <span class="arrow">&rarr;</span>
                        </a>
<a href="#" class="setting-item">
                            <span>Llaves de acceso</span>
                            <span class="arrow">&rarr;</span>
                        </a>

<a href="#" class="setting-item">
                            <span>Dónde tienes activa tu sesión</span>
                            <span class="arrow">&rarr;</span>
                        </a>

<a href="#" class="setting-item">
                            <span>Dispositivos que recuerdan tu contraseña</span>
                            <span class="arrow">&rarr;</span>
                        </a>
<a href="#" class="setting-item">
                            <span>Autenticación de doble factor</span>
                            <span class="arrow">&rarr;</span>
                        </a>
            <?php
                    break;
                
                // =============================================================
                // CASO 6: VISIBILIDAD 
                // =============================================================
                case 'visibilidad':
            ?>
                     <div class="setting-panel card-panel">
                        <h2>Visibilidad de tu perfil y tu red</h2>
  <a href="#" class="setting-item">
                            <span>Opciones de visualización del perfil</span>
                            <span class="arrow">&rarr;</span>
                        </a>
 <a href="#" class="setting-item">
                            <span>Visibilidad de las visitas a páginas</span>
                            <span class="arrow">&rarr;</span>
                        </a>
<a href="#" class="setting-item">
                            <span>Editar tu perfil público</span>
                            <span class="arrow">&rarr;</span>
                        </a>

<a href="#" class="setting-item">
                            <span>Quién puede ver o descargar tu dirección de email</span>
                            <span class="arrow">&rarr;</span>
                        </a>

<a href="#" class="setting-item">
                            <span>Quién puede ver tus contactos</span>
                            <span class="arrow">&rarr;</span>
                        </a>
<a href="#" class="setting-item">
                            <span>Quién puede ver los miembros que sigues</span>
                            <span class="arrow">&rarr;</span>
                        </a>
<a href="#" class="setting-item">
                            <span>Quién puede ver tus apellidos</span>
                            <span class="arrow">&rarr;</span>
                        </a>
<a href="#" class="setting-item">
                            <span>Representar tu empresa e intereses</span>
                            <span class="arrow">&rarr;</span>
                        </a>
<a href="#" class="setting-item">
                            <span>Representar tu empresa e intereses</span>
                            <span class="arrow">&rarr;</span>
                        </a>
<a href="#" class="setting-item">
                            <span>Búsqueda y visibilidad de tu perfil fuera de LinkedIn</span>
                            <span class="arrow">&rarr;</span>
                        </a>
<a href="#" class="setting-item">
                            <span>Descubrimiento de perfiles mediante la dirección de email.</span>
                            <span class="arrow">&rarr;</span>
                        </a>
<a href="#" class="setting-item">
                            <span>Descubrimiento de perfiles mediante el número de teléfono</span>
                            <span class="arrow">&rarr;</span>
                        </a>
<a href="#" class="setting-item">
                            <span>Miembros bloqueados</span>
                            <span class="arrow">&rarr;</span>
                        </a>
<div class="setting-panel card-panel">
                        <h2>Visibilidad de tu actividad en LinkedIn</h2>
  <a href="#" class="setting-item">
                            <span>Visibilidad de tu actividad en LinkedIn</span>
                            <span class="arrow">&rarr;</span>
                        </a>
 <a href="#" class="setting-item">
           <span>Compartir los cambios de empleo o estudios y aniversarios de trabajo de tuperfil.</span>
                            <span class="arrow">&rarr;</span>
                        </a>
<a href="#" class="setting-item">
                            <span>Notificar a tus contactos cuando aparezcas en las noticias</span>
                            <span class="arrow">&rarr;</span>
                        </a>

<a href="#" class="setting-item">
                            <span>Menciones de otras personas</span>
                            <span class="arrow">&rarr;</span>
                        </a>

<a href="#" class="setting-item">
                            <span>Seguidores</span>
                            <span class="arrow">&rarr;</span>
                        </a>
            <?php
                    break;
                
                // =============================================================
                // CASO 7: PRIVACIDAD DE DATOS
                // =============================================================
                case 'privacidad':
            ?>
                    <div class="setting-panel card-panel">
                        <h2>Cómo utiliza LinkedIn tus datos</h2>
                        
                        <a href="#" class="setting-item">
                            <span>Gestionar tus datos y actividad</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                        
                        <a href="#" class="setting-item">
                            <span>Obtener una copia de tus datos</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                        
                        <a href="#" class="setting-item">
                            <span>Historial de búsqueda</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                        
                        <a href="?seccion=info_detallada" class="setting-item">
                            <span>Información personal detallada</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                        
                        <a href="#" class="setting-item">
                            <span>Estudios socioeconómicos y del lugar de trabajo</span>
                            <span class="current-value">
                                Sí
                                <span class="arrow">&rarr;</span>
                            </span>
                        </a>
                        
                        <a href="#" class="setting-item">
                            <span>Datos para mejorar la IA generativa</span>
                            <span class="current-value">
                                Sí
                                <span class="arrow">&rarr;</span>
                            </span>
                        </a>
                    </div>

                    <div class="setting-panel card-panel">
                        <h2>Quién puede contactarte</h2>
                        
                        <a href="#" class="setting-item">
                            <span>Invitaciones de contacto</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                        
                        <a href="#" class="setting-item">
                            <span>Invitaciones de tu red</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                        
                        <a href="#" class="setting-item">
                            <span>Mensajes</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                        
                        <a href="#" class="setting-item">
                            <span>Invitaciones para investigaciones de mercado</span>
                            <span class="current-value">
                                Sí
                                <span class="arrow">&rarr;</span>
                            </span>
                        </a>
                        
                        <a href="#" class="setting-item">
                            <span>Promociones de LinkedIn</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                    </div>
                         <div class="setting-panel card-panel">
                        <h2>Mensajes</h2>
                          <a href="#" class="setting-item">
                            <span>Buzón prioritario</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                         <a href="#" class="setting-item">
                            <span>Acuses de lectura e indicadores de escritura</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                        <a href="#" class="setting-item">
                            <span>Sugerencias de mensajes</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                        <a href="#" class="setting-item">
                            <span>Recordatorios sobre mensajes</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                        <a href="#" class="setting-item">
                            <span>Detección automática de contenido dañino</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                         <div class="setting-panel card-panel">
                        <h2>Preferencias de búsqueda de empleo</h2>
                          <a href="#" class="setting-item">
                            <span>Ajustes de solicitudes</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                         <a href="#" class="setting-item">
                            <span>Comparte tu perfil cuando hagas clic en «Solicitar» en un empleo</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                        <a href="#" class="setting-item">
                            <span>Mostrar tu interés a los técnicos de selección de empresas para las que has creado alertas de empleo</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                        <a href="#" class="setting-item">
                            <span>Cuentas de candidatos almacenadas</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                         <div class="setting-panel card-panel">
                        <h2>Otras aplicaciones</h2>
                          <a href="#" class="setting-item">
                            <span>Servicios permitidos</span>
                            <span class="arrow">&rarr;</span>
                        </a>
                         <a href="#" class="setting-item">
                            <span>Microsoft Word</span>
                            <span class="arrow">&rarr;</span>
                        </a>

            <?php
                    break;
                    // =============================================================
                // CASO 8: Datos de publicidad
                // =============================================================
                     case 'publicidad':
            ?>
<div class="setting-panel card-panel">
                        <h2>Datos del perfil</h2>
  <a href="#" class="setting-item">
                            <span>Contactos</span>
                            <span class="arrow">&rarr;</span>
                        </a>
 <a href="#" class="setting-item">
                            <span>Empresas que sigues</span>
                            <span class="arrow">&rarr;</span>
                        </a>
<a href="#" class="setting-item">
                            <span>Grupos</span>
                            <span class="arrow">&rarr;</span>
                        </a>

<a href="#" class="setting-item">
                            <span>Educación y aptitudes</span>
                            <span class="arrow">&rarr;</span>
                        </a>

<a href="#" class="setting-item">
                            <span>Información laboral</span>
                            <span class="arrow">&rarr;</span>
                        </a>
<a href="#" class="setting-item">
                            <span>Empresa</span>
                            <span class="arrow">&rarr;</span>
                        </a>
<a href="#" class="setting-item">
                            <span>Formato de visualización personalizado</span>
                            <span class="arrow">&rarr;</span>
                        </a>
<a href="#" class="setting-item">
                            <span>Ubicación del perfil</span>
                            <span class="arrow">&rarr;</span>
                        </a>

<div class="setting-panel card-panel">
                        <h2>Actividad y datos que se deducen</h2>
  <a href="#" class="setting-item">
                            <span>Ubicación (ciudad) deducida</span>
                            <span class="arrow">&rarr;</span>
                        </a>
 <a href="#" class="setting-item">
           <span>Intereses y rasgos</span>
                            <span class="arrow">&rarr;</span>
                        </a>
<a href="#" class="setting-item">
                            <span>Rango de edad</span>
                            <span class="arrow">&rarr;</span>
                        </a>

<a href="#" class="setting-item">
                            <span>Identidad de género</span>
                            <span class="arrow">&rarr;</span>
                        </a>
<div class="setting-panel card-panel">
                        <h2>Datos fuera de LinkedIn</h2>
  <a href="#" class="setting-item">
                            <span>Anuncios fuera de la plataforma Linkedin</span>
                            <span class="arrow">&rarr;</span>
                        </a>
 <a href="#" class="setting-item">
           <span>Datos de terceros con fines publicitarios</span>
                            <span class="arrow">&rarr;</span>
                        </a>
<a href="#" class="setting-item">
                            <span>Medir el rendimiento de los anuncios</span>
                            <span class="arrow">&rarr;</span>
                        </a>

<a href="#" class="setting-item">
                            <span>Compartir datos con afiliados y socios</span>
                            <span class="arrow">&rarr;</span>
                        </a>
            <?php
                    break;
                      // =============================================================
                // CASO 9: Notificaciones
                // =============================================================
case 'notificaciones':
            ?>
<div class="setting-panel card-panel">
                        <h2>Notificaciones que recibes</h2>
  <a href="#" class="setting-item">
                            <span>En busca de empleo</span>
                            <span class="arrow">&rarr;</span>
                        </a>
 <a href="#" class="setting-item">
                            <span>Buscando personal</span>
                            <span class="arrow">&rarr;</span>
                        </a>
<a href="#" class="setting-item">
                            <span>Conectar con otras personas</span>
                            <span class="arrow">&rarr;</span>
                        </a>

<a href="#" class="setting-item">
                            <span>Actualizaciones para ponerte al día de tu red</span>
                            <span class="arrow">&rarr;</span>
                        </a>

<a href="#" class="setting-item">
                            <span>Publicaciones y comentarios</span>
                            <span class="arrow">&rarr;</span>
                        </a>
<a href="#" class="setting-item">
                            <span>Mensajes</span>
                            <span class="arrow">&rarr;</span>
                        </a>
<a href="#" class="setting-item">
                            <span>Grupos</span>
                            <span class="arrow">&rarr;</span>
                        </a>
<a href="#" class="setting-item">
                            <span>Páginas</span>
                            <span class="arrow">&rarr;</span>
                        </a>
  <a href="#" class="setting-item">
                            <span>Asistencia a eventos</span>
                            <span class="arrow">&rarr;</span>
                        </a>
 <a href="#" class="setting-item">
           <span>Noticias e informes</span>
                            <span class="arrow">&rarr;</span>
                        </a>
<a href="#" class="setting-item">
                            <span>Actualización del perfil</span>
                            <span class="arrow">&rarr;</span>
                        </a>
<a href="#" class="setting-item">
                            <span>Verificaciones</span>
                            <span class="arrow">&rarr;</span>
                        </a>
<a href="#" class="setting-item">
                            <span>juegos</span>
                            <span class="arrow">&rarr;</span>
                        </a>
            <?php
                    break;
                // =============================================================
                // CASO DEFAULT: Sección no encontrada
                // =============================================================
                default: 
            ?>
                    <div class="setting-panel card-panel">
                        <h2><?php echo $secciones[$seccion_actual]['titulo'] ?? 'Sección no encontrada'; ?></h2>
                        <p style="padding: 10px;">Contenido de esta sección pendiente de añadir.</p>
                    </div>
            <?php
                    break;
            endswitch;
            ?>

            <?php if (!$es_subpagina): ?>
            <footer class="settings-footer">
                <nav>
                    <ul>
                        <li><a href="#">Centro de ayuda</a></li>
                        <li><a href="#">Políticas para la comunidad profesional</a></li>
                        <li><a href="#">Política de privacidad</a></li>
                        <li><a href="#">Accesibilidad</a></li>
                        <li><a href="#">Transparencia de las recomendaciones</a></li>
                        <li><a href="#">Condiciones de uso</a></li>
                        <li><a href="#">Contrato de licencia para el usuario final</a></li>
                    </ul>
                </nav>
                <div class="linkedin-logo-text">
                    LinkedIn
                </div>
            </footer>
            <?php endif; ?>

        </main>
    </div>

    <script>
        const THEME_KEY = 'user-theme';
        const htmlElement = document.documentElement;

        /**
         * Aplica el tema guardado o detectado al elemento HTML.
         * @param {string} theme - 'dark', 'light', o 'device'.
         */
        function applyTheme(theme) {
            htmlElement.removeAttribute('data-theme');
            
            if (theme === 'dark') {
                htmlElement.setAttribute('data-theme', 'dark');
            } else if (theme === 'light') {
                // No se aplica data-theme, por lo que usa los estilos por defecto (light)
            } else if (theme === 'device') {
                // Comprueba si el sistema operativo está en modo oscuro
                if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                    htmlElement.setAttribute('data-theme', 'dark');
                }
            }
        }

        /**
         * Guarda el tema seleccionado y lo aplica inmediatamente.
         * @param {string} theme - 'dark', 'light', o 'device'.
         */
        function saveAndApplyTheme(theme) {
            localStorage.setItem(THEME_KEY, theme);
            applyTheme(theme);
        }

        // 1. LÓGICA DE INICIALIZACIÓN (AL CARGAR LA PÁGINA)
        document.addEventListener('DOMContentLoaded', () => {
            const savedTheme = localStorage.getItem(THEME_KEY) || 'device'; // Valor por defecto
            
            // Aplicar el tema inmediatamente al cargar
            applyTheme(savedTheme);

            // Seleccionar el radio button correcto si estamos en la subpágina
            const radioButtons = document.querySelectorAll('input[name="dark_mode"]');
            if (radioButtons.length > 0) {
                const selectedRadio = document.querySelector(`input[value="${savedTheme}"]`);
                if (selectedRadio) {
                    selectedRadio.checked = true;
                } else {
                    // Si el tema guardado no coincide o es el valor por defecto 'device'
                    // se selecciona el radio button de 'device' si existe.
                    const defaultRadio = document.querySelector('input[value="device"]');
                    if(defaultRadio) defaultRadio.checked = true;
                }
            }

            // 2. LÓGICA DE CAMBIO DE TEMA (AL SELECCIONAR UN RADIO BUTTON)
            radioButtons.forEach(radio => {
                radio.addEventListener('change', (event) => {
                    saveAndApplyTheme(event.target.value);
                });
            });

            // 3. MONITOREAR EL CAMBIO DE PREFERENCIA DEL SISTEMA OPERATIVO
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
                // Solo reacciona si el usuario tiene seleccionado "Ajustes del dispositivo"
                if (localStorage.getItem(THEME_KEY) === 'device') {
                    applyTheme('device');
                }
            });
        });
    </script>
</body>
</html>