<?php
// Datos simulados para las notificaciones (con el campo 'tipo' crucial para el filtrado)
$notificaciones_base = [ // CORRECCIÓN CLAVE: El corchete de apertura del primer array anidado ahora está en la misma línea
    [
        'id' => 1,
        'icono_color' => '#0a66c2',
        'icono_inicial' => 'M', 
        'texto' => '<strong>Maestro/a Particular - Trabajo Flexible en Tusclasesparticulares</strong> y 9 recomendaciones más para ti.',
        'tiempo' => '1 hora',
        'accion' => 'Ver empleos',
        'tipo' => 'empleo'
    ],
    
    /* --- DATOS DE PUBLICACIONES COMENTADOS PARA FORZAR EL ESTADO VACÍO ---
    [
        'id' => 2,
        'icono_color' => '#898989',
        'icono_inicial' => '', 
        'fondo_imagen' => 'url(\'https://i.imgur.com/G5g2mJc.jpg\')', 
        'texto' => 'Publicación sugerida de <strong>Eduardo Martínez López</strong>. ¿Estás listo para tu próxima entrevista...?',
        'tiempo' => '1 hora',
        'detalles' => '332 reacciones · 21 comentarios',
        'tipo' => 'publicacion'
    ],
    [
        'id' => 7,
        'icono_color' => '#898989',
        'icono_inicial' => 'H',
        'texto' => 'Hacer networking va más allá de pedir ayuda',
        'tiempo' => '2 días',
        'detalles' => '60 reacciones · 8 comentarios',
        'tipo' => 'publicacion'
    ],
    */

    [
        'id' => 3,
        'icono_color' => '#00b551',
        'icono_inicial' => 'A',
        'texto' => '<strong>Asistente de programa</strong>: nueva oportunidad en México.',
        'tiempo' => '4 horas',
        'accion' => 'Ver empleo',
        'tipo' => 'empleo'
    ],
    [
        'id' => 4,
        'icono_color' => '#0a66c2',
        'icono_inicial' => 'E',
        'texto' => '<strong>Especialista en soporte técnico</strong>: nuevas oportunidades taxan en México.',
        'tiempo' => '10 horas',
        'accion' => 'Ver empleos',
        'tipo' => 'empleo'
    ],
    // NUEVA NOTIFICACIÓN DE MENCIÓN
    [
        'id' => 4.5, // ID temporal
        'icono_color' => '#ff7f00',
        'icono_inicial' => 'T',
        'texto' => 'Te ha mencionado <strong>Tester Admin</strong> en un comentario. ¡Responde ahora!',
        'tiempo' => '12 horas',
        'accion' => 'Responder',
        'tipo' => 'mencion' 
    ],
    [
        'id' => 5,
        'icono_color' => '#0a66c2',
        'icono_inicial' => '',
        'fondo_imagen' => 'url(\'https://i.imgur.com/8Qj8j0Y.png\')', 
        'texto' => 'Estás entre los principales solicitantes para el puesto de Tech Customer Support en Bitso y 130+ empleos más.',
        'tiempo' => '15 horas',
        'tipo' => 'aplicacion' // Tipo diferente para no mezclar con empleo puro
    ],
    [
        'id' => 6,
        'icono_color' => '#00b551',
        'icono_inicial' => 'J',
        'texto' => 'Podrías conocer a <strong>Juan Alejandro Rodríguez Obeso</strong>. Añade a esta persona a tu red. <br><small class="text-secondary">Estudiante en Facultad de Informatica de Culiacan (UAS)</small>',
        'tiempo' => '1 día',
        'accion' => 'Añadir',
        'tipo' => 'persona'
    ],
];

// PHP para determinar la pestaña activa
$pestaña_activa = $_GET['tab'] ?? 'todo'; // Por defecto es 'todo'

// Lógica de filtrado de notificaciones
$notificaciones_filtradas = [];
switch ($pestaña_activa) {
    case 'empleos':
        // Filtra para mostrar solo notificaciones con tipo 'empleo' o 'aplicacion'
        $notificaciones_filtradas = array_filter($notificaciones_base, function($n) {
            return $n['tipo'] === 'empleo' || $n['tipo'] === 'aplicacion';
        });
        break;
    case 'publicaciones':
        // Filtra para mostrar solo notificaciones con tipo 'publicacion'
        $notificaciones_filtradas = array_filter($notificaciones_base, function($n) {
            return $n['tipo'] === 'publicacion';
        });
        break;
    case 'menciones':
        // Filtra para mostrar solo notificaciones con tipo 'mencion'
        $notificaciones_filtradas = array_filter($notificaciones_base, function($n) {
            return $n['tipo'] === 'mencion';
        });
        break;
    case 'todo':
    default:
        $notificaciones_filtradas = $notificaciones_base;
        break;
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notificaciones - LinkedIn Clone</title>
    <link rel="stylesheet" href="{{ asset('css/notificaciones.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>

    <div class="notifications-page">
        <header class="header-nav">
            <div class="header-content">
                <div class="header-left">
                    <a href="#" class="linkedin-logo">in</a>
                    <div class="search-bar">
                        <span class="search-icon">🔍</span>
                        <input type="text" placeholder="Buscar">
                    </div>
                </div>

                <nav class="header-right main-nav">
                    <a href="#" class="nav-item">
                        <i class="fas fa-home nav-icon"></i><span class="nav-text">Inicio</span>
                    </a>
                    <a href="#" class="nav-item">
                        <i class="fas fa-user-friends nav-icon"></i><span class="nav-text">Mi red</span>
                    </a>
                    <a href="?tab=empleos" class="nav-item <?= $pestaña_activa == 'empleos' ? 'active-nav' : '' ?>">
                        <i class="fas fa-briefcase nav-icon"></i><span class="nav-text">Empleos</span>
                    </a>
                    <a href="#" class="nav-item">
                        <i class="fas fa-comment-dots nav-icon"></i><span class="nav-text">Mensajes</span>
                    </a>
                    <a href="?tab=todo" class="nav-item <?= $pestaña_activa == 'todo' ? 'active-nav' : '' ?>">
                        <i class="fas fa-bell nav-icon"></i><span class="nav-text">Notificaciones</span>
                    </a>
                    
                    <div class="nav-item profile-menu">
                        <div class="avatar-header" style="background-color: #0073b1; background-image: url('https://i.imgur.com/G5g2mJc.jpg'); background-size: cover;"></div>
                        <span class="nav-text">Yo <span class="dropdown-arrow">▼</span></span>
                    </div>

                    <div class="nav-separator"></div>

                    <a href="#business" class="nav-item right-section-link">
                        <i class="fas fa-th nav-icon"></i>
                        <span class="nav-text">Para negocios <span class="dropdown-arrow">▼</span></span>
                    </a>

                    <a href="#" class="nav-link-premium right-section-link">
                        Probar Premium gratis por 0 EUR
                    </a>
                </nav>
            </div>
        </header>


        <div class="main-content-area">
            <aside class="left-sidebar">
                <div class="profile-card">
                    <div class="profile-banner"></div>
                    <div class="avatar-large" style="background-color: #05664d;">R</div>
                    <h3>RAUL FERNANDO ...</h3>
                    <p class="subtitle">Estudiante en facultad de informatica culiacan</p>
                    <p class="subtitle location">Culiacán Rosales, Sinaloa</p>
                    
                    <div class="education-link">
                         <img src="https://i.imgur.com/g0t8P1E.png" alt="University icon" />
                         <span>facultad de informatica culiacan</span>
                    </div>
                </div>
                
                <div class="management-card">
                    <h4>Gestiona tus notificaciones</h4>
                    <a href="#" class="btn-link">Ver configuración</a>
                </div>
            </aside>

            <main class="notifications-center-column">
                
                <div class="tabs-container">
                    <a href="?tab=todo" class="tab-button <?= $pestaña_activa == 'todo' ? 'active' : '' ?>">Todo</a>
                    
                    <a href="?tab=empleos" class="tab-button <?= $pestaña_activa == 'empleos' ? 'active' : '' ?>">Empleos</a>
                    
                    <div class="tab-button-wrapper <?= $pestaña_activa == 'publicaciones' ? 'active-wrapper' : '' ?>">
                        <a href="?tab=publicaciones" class="tab-button <?= $pestaña_activa == 'publicaciones' ? 'active' : '' ?>">
                            Mis publicaciones <span class="dropdown-arrow-tab">▼</span>
                        </a>

                        <div class="dropdown-menu tab-dropdown">
                            <h4>Filtrar actividad de la publicación</h4>
                            <ul>
                                <li class="dropdown-item active">
                                    <span class="active-line"></span>Todo
                                </li>
                                <li class="dropdown-item">Comentarios</li>
                                <li class="dropdown-item">Reacciones</li>
                                <li class="dropdown-item">Veces compartido</li>
                            </ul>
                        </div>
                    </div>

                    <a href="?tab=menciones" class="tab-button <?= $pestaña_activa == 'menciones' ? 'active' : '' ?>">Menciones</a>
                </div>

                <div class="notifications-list">
                   <?php 
                    // BUCLE IF/ELSE AÑADIDO
                    if (count($notificaciones_filtradas) > 0): 
                        // Bucle sobre las notificaciones FILTRADAS
                        foreach ($notificaciones_filtradas as $notificacion): 
                    ?>
                    <div class="notification-item">
                        <div class="color-bar" style="background-color: <?= $notificacion['icono_color'] ?>;"></div>
                        
                        <div class="icon-section">
                            <div class="avatar-small" style="
                                background-color: <?= isset($notificacion['fondo_imagen']) ? 'transparent' : $notificacion['icono_color'] ?>;
                                <?= isset($notificacion['fondo_imagen']) ? 'background-image: ' . $notificacion['fondo_imagen'] . '; background-size: cover; background-repeat: no-repeat; color: transparent;' : '' ?>
                            ">
                                <?= isset($notificacion['fondo_imagen']) ? '' : substr($notificacion['icono_inicial'], 0, 1) ?>
                            </div>
                        </div>
                        <div class="content-section">
                            <p class="notification-text"><?= $notificacion['texto'] ?></p>
                            <?php if (isset($notificacion['detalles'])): ?>
                                <small class="text-secondary"><?= $notificacion['detalles'] ?></small>
                            <?php endif; ?>
                            <?php if (isset($notificacion['accion'])): ?>
                                <div class="action-row">
                                    <button class="btn-primary"><?= $notificacion['accion'] ?></button>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="meta-section">
                            <small class="time-stamp"><?= $notificacion['tiempo'] ?></small>
                            <button class="menu-dots">...</button>
                        </div>
                    </div>
                    <?php 
                        endforeach; 
                    else: 
                        // NO HAY NOTIFICACIONES. Mostrar el estado vacío correspondiente.
                    ?>
                        <?php if ($pestaña_activa == 'publicaciones'): ?>
                        <div class="empty-state-container">
                            <img src="https://content.linkedin.com/content/dam/me/nonprofit/resource-hub/search-candidates/bg/Search-hero-bg-mob-port-v01.jpg/jcr:content/renditions/Search-hero-bg-mob-port-v02.png" alt="No hay actividad" class="empty-state-image"> 
                            <h2>No hay actividad nueva de publicaciones</h2>
                            <p>Mira tu actividad de publicaciones anterior en tu perfil</p>
                            <button class="btn-primary">Ver actividad anterior</button>
                        </div>
                        <?php else: ?>
                        <div class="empty-state-container">
                            <h2>No hay notificaciones nuevas</h2>
                            <p>Aquí verás las novedades.</p>
                        </div>
                        <?php endif; ?>
                    <?php 
                    endif; 
                    ?>
                </div>
            </main>
            
            <aside class="right-sidebar">
                <div class="ad-card">
                    <h4>See who's hiring on LinkedIn</h4>
                            <div class="ad-image-container">
                                <img src="https://media.licdn.com/media/AAYABATPAAgAAQAAAAAAAKwYrfHUPkoBQGmwnaG71Ps_5Q.png" alt="See who's hiring on LinkedIn">
                            </div>
                    
                    <p class="ad-links">Acerca de | Accesibilidad | Centro de ayuda | ...</p>
                </div>
            </aside>
        </div>
    </div>

</body>
</html>