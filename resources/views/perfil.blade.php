<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Perfil - LinkedIn</title>
    <link rel="stylesheet" href="{{ asset('css/font_awesome_6_0_0.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/perfil.css') }}">
    

   
</head>
<body>
<header>
    <nav class="navbar">
        <div class="nav-container">

            <!-- IZQUIERDA -->
            <div class="nav-left">
                <a href="{{ route('home') }}" class="logo">in</a>

                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Buscar">
                </div>
            </div>

            <!-- DERECHA -->
            <div class="nav-menu">

                <a href="{{ route('home') }}" class="nav-item">
                    <i class="fas fa-home"></i>
                    <span>Inicio</span>
                </a>

                <a href="{{ route('mired') }}" class="nav-item">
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

                <!-- 👤 PERFIL -->
                <div class="profile-wrapper">

                    <a href="#" class="nav-item" id="profile-btn">
                        <i class="fas fa-user-circle"></i>
                        <span>Yo</span>
                    </a>

                    <!-- MENÚ DESPLEGABLE -->
                    <div class="profile-menu" id="profile-menu">


                        <!-- HEADER -->
                        <div class="modal-header" style="padding: 12px 16px;">
                            <div class="profile-header">
                                <div class="avatar">
                                    @if($avatarUrl)
                                        <img src="{{ $avatarUrl }}" alt="Avatar">
                                    @else
                                        <span class="avatar-letter">
                                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                        </span>
                                    @endif
                                </div>

                                <div class="profile-text">
                                    <h4>
                                        {{ trim(auth()->user()->name . ' ' . auth()->user()->lastname) }}
                                    </h4>
                                    <p>{{ auth()->user()->profile?->headline ?? '—' }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- BODY -->
                        <div class="modal-body" style="padding: 12px 16px;">

                            <!-- ACCIONES -->
                            <div class="profile-actions" style="margin-bottom: 12px;">
                                <a href="{{ route('perfil') }}" class="btn-outline">
                                    View profile
                                </a>
                                <button class="btn-primary">
                                    Verify
                                </button>
                            </div>

                            <div class="divider"></div>

                            <!-- CUENTA -->
                            <div class="section">
                                <h4>Cuenta</h4>
                                <a href="#">Configuración y privacidad</a><br>
                                <a href="#">Ayuda</a><br>
                                <a href="#">Idioma</a>
                            </div>

                            <div class="divider"></div>

                            <!-- GESTIONAR -->
                            <div class="section">
                                <h4>Gestionar</h4>
                                <a href="#">Publicaciones y actividad</a><br>
                                <a href="#">Cuenta de empleo</a>
                            </div>

                        </div>

                        <!-- FOOTER -->
                        <div class="modal-footer" style="justify-content: center;">
                            <a href="{{ route('logout') }}" class="logout-link">
                                Cerrar sesión
                            </a>
                        </div>

                    </div>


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


    
    <main>
        <div class="main-content">

            
            <section class="profile">
                <div class="banner"
                style="
                    @if($coverUrl)
                        background-image: url('{{ $coverUrl }}');
                    @endif
                ">
                    <button class="edit-banner-btn" id="btnEditarBanner">
                        <i class="fas fa-camera"></i> Cambiar fondo
                    </button>
                </div>
                <div class="profile-info">
                    <div class="profile-pic" id="profilePic">
                        @if($avatarUrl ?? false)
                            <img src="{{ $avatarUrl }}" alt="Avatar" id="avatarImg">
                        @else
                            <span class="avatar-letter">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </span>
                        @endif
                    </div>
                    <input 
                        type="file" 
                        id="avatarInput" 
                        accept="image/*" 
                        hidden
                    >
                    <div class="profile-text">
                        <h2 id="nombre">
                            {{ trim($user->name . ' ' . $user->lastname) }}
                        </h2>
                       <p>{{ $user->profile?->headline ?? 'Sin descripción' }}</p>

                        <p class="location">Culiacán Rosales, Sinaloa, México • <a href="#" id="mostrarContacto">Información de contacto</a></p>
                        <div class="buttons">
                            <button class="primary">Tengo interés en...</button>
                            <button class="secondary">Añadir sección</button>
                            <button class="secondary">Mejorar perfil</button>
                        </div>
                    </div>
                </div>
            </section>

            <section class="carousel-section">
                <h3>Sugerencias para ti</h3>
                <div class="carousel-inner-wrapper">
                    <div class="carousel" id="carousel">
                        <div class="card">
                            <h4>En busca de empleo</h4>
                            <p>Cargos de <strong>Especialista en soporte técnico</strong> y <strong>Asistente de programa</strong></p>
                            <button>Mostrar detalles</button>
                        </div>
                        <div class="card">
                            <h4>Comparte que estás contratando</h4>
                            <p>Comparte que estás buscando personal y atrae a candidatos cualificados.</p>
                            <button>Comenzar</button>
                        </div>
                        <div class="card">
                            <h4>Muestra tus servicios</h4>
                            <p>en una sección de tu perfil para que te descubran fácilmente.</p>
                            <button>Comenzar</button>
                            
                        </div>
                    </div>
                    <button class="arrow left" id="prev">&#10094;</button>
                    <button class="arrow right" id="next">&#10095;</button>
                </div>
            </section>

            <section class="details">

                <div class="box">
                    <h4>Acerca de</h4>

                    @if($user->profile && $user->profile->about)
                        <p>{{ $user->profile->about }}</p>
                    @else
                        <p style="color:#666;">Añade una presentación para destacar tu perfil.</p>
                    @endif

                    <button class="secondary" id="btnEditarAbout">Editar</button>
                </div>
                <div class="box">
                    <h4>Experiencia</h4>

                    <ul id="experienceList" class="experience-list">
                    @forelse($user->experiences as $exp)
                        <li class="experience-item" data-id="{{ $exp->id }}">

                            <div class="experience-header">
                                <div class="experience-logo">
                                    {{ strtoupper(substr($exp->company, 0, 1)) }}
                                </div>

                                <div class="experience-main">
                                    <h5 class="experience-title">{{ $exp->title }}</h5>

                                    <div class="experience-meta">
                                        <span class="company">{{ $exp->company }}</span>
                                        <span class="dot">·</span>
                                        <span class="dates">
                                            {{ \Carbon\Carbon::parse($exp->start_date)->translatedFormat('M Y') }}
                                            –
                                            {{ $exp->end_date
                                                ? \Carbon\Carbon::parse($exp->end_date)->translatedFormat('M Y')
                                                : 'Actualidad'
                                            }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            @if($exp->description)
                                <p class="experience-description">
                                    {{ $exp->description }}
                                </p>
                            @endif

                        </li>
                    @empty
                        <li class="experience-empty">
                            Añade tu experiencia profesional.
                        </li>
                    @endforelse
                    </ul>

                    <button class="secondary" id="btnAddExperience">
                        Añadir experiencia
                    </button>
                </div>

                <div class="box">
                    <h4>Educación</h4>

                    @forelse($user->educations as $edu)
                        <p>
                            <strong>{{ $edu->institution }}</strong><br>
                            {{ $edu->degree }} {{ $edu->field }}
                        </p>
                    @empty
                        <p style="color:#666;">Añade tu formación académica.</p>
                    @endforelse

                    <button class="secondary" id="btnAddEducation">
                        Añadir educación
                    </button>
                </div>
                <div id="skillsList">
                @forelse($user->skills as $skill)
                    <span class="tag">{{ $skill->name }}</span>
                @empty
                    <span style="color:#666;">Añade aptitudes</span>
                @endforelse
                </div>

                <input id="skillInput" placeholder="Añade una aptitud y Enter">
            </section>
        </div>

        <aside class="right">

            <!-- Idioma del perfil -->
            <div class="box">
                <h4>Idioma del perfil</h4>

                <div class="profile-language">
                    <span class="language-label">
                        {{ $user->profile?->profile_language ?? 'Español' }}
                    </span>
                    <button class="icon-btn small" id="btnEditarIdioma">
                        <i class="fas fa-pen"></i>
                    </button>
                </div>

                <p class="muted">
                    El idioma principal de tu perfil
                </p>
            </div>

            <!-- URL perfil -->
            <div class="box">
                <h4>URL y perfil público</h4>

                <a class="profile-url" href="#">
                    linkedin.com/in/{{ $user->username }}
                </a>
            </div>

            <!-- Personas sugeridas -->
            <div class="box">
                <h4>Personas que podrías conocer</h4>

                <ul class="suggestions" id="suggestionsList">
                @foreach($suggestions as $suggestion)
                    <li class="suggestion-item" data-user="{{ $suggestion->id }}">
                        <div class="avatar-circle">
                            {{ strtoupper(substr($suggestion->name, 0, 1)) }}
                        </div>

                        <div class="suggestion-info">
                            <strong>{{ $suggestion->name }}</strong>
                            <span>{{ $suggestion->profile?->headline ?? '—' }}</span>
                        </div>

                        <button class="btn-outline small btn-connect" data-id="{{ $suggestion->id }}">
                            Conectar
                        </button>
                    </li>
                @endforeach
                </ul>
            </div>

        </aside>
    </main>

    <div id="modalPerfil" class="modal">
        <div class="modal-content modal-sm">

            <div class="modal-header">
            <h2>Acerca de este perfil</h2>
            <span class="close-btn" id="cerrarModal">&times;</span>
            </div>

            <div class="modal-body">
            <p><strong>{{ $user->name }}</strong></p>
            <p>Miembro desde <strong>octubre de 2025</strong></p>

            <hr>

            <h4>Verificaciones</h4>
            <p>Más información sobre cómo los miembros verifican su información.</p>

            <button class="primary">Verifica tu identidad gratis</button>
            </div>

        </div>
    </div>


    <div id="modalContacto" class="modal">
        <div class="modal-content modal-sm">

            <div class="modal-header">
                <h2>Información de contacto</h2>

                <!-- ✏️ BOTÓN EDITAR -->
                <button id="btnEditarContacto" class="icon-btn">
                    <i class="fas fa-pen"></i>
                </button>

                <span class="close-btn" id="cerrarContactoModal">&times;</span>
            </div>

            <div class="modal-body">

                <div class="section">
                    <h4>Tu perfil</h4>
                    <a href="#">
                        linkedin.com/in/{{ $user->username }}
                    </a>
                </div>

                <div class="section">
                    <h4>Email</h4>
                    <p>{{ $user->email }}</p>
                </div>

                @if($user->phone_number)
                    <div class="section">
                        <h4>Teléfono</h4>
                        <p>{{ $user->phone_number }}</p>
                    </div>
                @endif

                @if($user->profile?->address)
                <div class="section">
                    <h4>Dirección</h4>
                    <p>{{ $user->profile->address }}</p>
                </div>
                @endif

                @if(
                    $user->profile?->birth_visibility === 'public' ||
                    ($user->profile?->birth_visibility === 'connections' && auth()->id() === $user->id)
                )
                    <div class="section">
                        <h4>Cumpleaños</h4>
                        <p>{{ $user->profile->birth_day }} de {{ $user->profile->birth_month }}</p>
                    </div>
                @endif

            </div>
        </div>
    </div>


    <div id="modalVisibilidadNacimiento" class="modal">
        <div class="modal-content modal-sm">

            <div class="modal-header">
            <h2>Visibilidad de la fecha de nacimiento</h2>
            <span class="close-btn" id="cerrarModalVisibilidadNacimiento">&times;</span>
            </div>

            <div class="modal-body">

            <label class="radio-option">
                <input type="radio" name="visibilidadNacimiento" value="private">
                <strong>Solo tú</strong>
            </label>

            <label class="radio-option">
                <input type="radio" name="visibilidadNacimiento" value="connections">
                <strong>Tus contactos</strong>
                <p>Solo los miembros conectados directamente contigo.</p>
            </label>

            <label class="radio-option">
                <input type="radio" name="visibilidadNacimiento" value="public">
                <strong>Tu red</strong>
                <p>Contactos directos y su red.</p>
            </label>

            <label class="radio-option">
                <input type="radio" name="visibilidadNacimiento" value="public">
                <strong>Todos los miembros de LinkedIn</strong>
                <p>Incluye usuarios que ven perfiles públicos.</p>
            </label>

            </div>

            <div class="modal-footer">
            <button id="btnSeleccionarVisibilidad" class="primary">
                Seleccionar
            </button>
            </div>

        </div>
    </div>


    
    <div id="modalEditarBanner" class="modal">
        <div class="modal-content modal-md">

            <div class="modal-header">
            <h2>Añadir imagen de portada</h2>
            <span class="close-btn" id="cerrarModalBanner">&times;</span>
            </div>

            <div class="modal-body">

                <!-- PREVIEW -->
                <div id="bannerPreview" class="banner-preview">
                    <span>Vista previa</span>
                </div>

                <!-- INPUT FILE -->
                <input
                    type="file"
                    id="inputBannerFile"
                    accept="image/*"
                    hidden
                >

                <!-- BOTÓN -->
                <button class="secondary" id="btnSeleccionarBanner">
                    Seleccionar imagen
                </button>

            </div>

            <div class="modal-footer">
            <button
                type="button"
                class="primary"
                id="btnGuardarBanner"
                disabled
            >
                Guardar
            </button>
            </div>

        </div>
    </div>


    <div id="notificacionGuardado" style="
        display: none; 
        position: fixed; 
        bottom: 20px; 
        left: 20px; 
        background-color: #333; 
        color: white; 
        padding: 10px 20px; 
        border-radius: 4px; 
        box-shadow: 0 2px 10px rgba(0,0,0,0.5); 
        font-size: 14px;
        z-index: 2000;
    ">
        Se ha guardado
    </div>



    <div id="modalEditarContacto" class="modal">
        <div class="modal-content modal-md">

            <div class="modal-header">
                <h2>Editar información de contacto</h2>
                <span class="close-btn" id="cerrarEditarContacto">&times;</span>
            </div>

            <div class="modal-body">

                <div class="section">
                    <h4>URL del perfil</h4>
                    <p>linkedin.com/in/{{ $user->username }}</p>
                </div>

                <div class="section">
                    <h4>Email</h4>
                    <p>{{ $user->email }}</p>
                </div>

                <div class="section">
                    <label>Número de teléfono</label>
                    <input type="text" id="inputTelefono"
                             value="{{ $user->phone_number ?? '' }}">
                </div>

                <div class="section">
                    <label>Dirección</label>
                    <input type="text" id="inputDireccion"
                        value="{{ $user->profile->address ?? '' }}">
                </div>

                <div class="section">
                    <label>Fecha de nacimiento</label>
                    <div class="row">
                        @php
                        $months = [
                            'Enero','Febrero','Marzo','Abril','Mayo','Junio',
                            'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'
                        ];
                        @endphp
                        <select id="birthMonth">
                            <option value="">Mes</option>
                            @foreach($months as $month)
                                <option value="{{ $month }}"
                                    @selected($user->profile?->birth_month === $month)>
                                    {{ $month }}
                                </option>
                            @endforeach
                        </select>

                        <select id="birthDay">
                            <option value="">Día</option>
                            @for($i=1;$i<=31;$i++)
                                <option value="{{ $i }}"
                                    @selected($user->profile?->birth_day === $i)>
                                    {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </div>
                </div>

                <div class="section">
                    <label>Visibilidad del cumpleaños</label>
                    <select id="birthVisibility">
                        <option value="private">Solo tú</option>
                        <option value="connections">Tus contactos</option>
                        <option value="public">Todos</option>
                    </select>
                </div>

            </div>

            <div class="modal-footer">
                <button id="btnGuardarContacto" class="primary">
                    Guardar
                </button>
            </div>
        </div>
    </div>


    <div id="modalIdiomaPerfil" class="modal">
        <div class="modal-content modal-sm">

            <div class="modal-header">
                <h2>Idioma del perfil</h2>
                <span class="close-btn" id="cerrarModalIdioma">&times;</span>
            </div>

            <div class="modal-body">
                <label>Idioma</label>
                <select id="selectIdiomaPerfil">
                    <option value="Español">Español</option>
                    <option value="English">English</option>
                    <option value="Português">Português</option>
                    <option value="Français">Français</option>
                </select>
            </div>

            <div class="modal-footer">
                <button id="btnGuardarIdioma" class="primary">
                    Guardar
                </button>
            </div>

        </div>
    </div>

    <div id="modalEditarAbout" class="modal">
        <div class="modal-content modal-md modal-about">

            <div class="modal-header">
                <h2>Acerca de</h2>
                <span class="close-btn" id="cerrarModalAbout">&times;</span>
            </div>

            <div class="modal-body">
                <p class="about-helper">
                    Describe tu experiencia profesional, habilidades y objetivos.
                </p>

                <textarea
                    id="inputAbout"
                    rows="6"
                    placeholder="Ejemplo: Desarrollador backend con experiencia en Laravel y PostgreSQL..."
                >{{ $user->profile->about ?? '' }}</textarea>

                <div class="about-footer">
                    <span id="aboutCounter">0 / 2600</span>
                </div>
            </div>

            <div class="modal-footer modal-footer-split">
                <button class="secondary" id="cancelarAbout">Cancelar</button>
                <button class="primary" id="btnGuardarAbout">
                    Guardar
                </button>
            </div>

        </div>
    </div>


<div id="modalExperience" class="modal">
    <div class="modal-content modal-md">
        <div class="modal-header">
            <h2>Añadir experiencia</h2>
            <span class="close-btn" id="closeExperienceModal">&times;</span>
        </div>

        <div class="modal-body">
            <label>Cargo</label>
            <input id="expTitle" type="text">

            <label>Empresa</label>
            <input id="expCompany" type="text">

            <label>Descripción</label>
            <textarea id="expDescription" rows="4"></textarea>

            <div class="row">
                <div>
                    <label>Fecha inicio</label>
                    <input id="expStart" type="date">
                </div>
                <div>
                    <label>Fecha fin</label>
                    <input id="expEnd" type="date">
                </div>
            </div>
        </div>

        <div class="modal-footer">
            <button class="secondary" id="cancelExperience">Cancelar</button>
            <button class="primary" id="saveExperience">Guardar</button>
        </div>
    </div>
</div>

<div id="modalEducation" class="modal">
    <div class="modal-content modal-md">

        <div class="modal-header">
            <h2>Añadir educación</h2>
            <span class="close-btn" id="closeEducationModal">&times;</span>
        </div>

        <div class="modal-body">

            <label>Institución</label>
            <input id="eduInstitution" type="text" placeholder="Ej. Universidad Autónoma de Sinaloa">

            <label>Título o grado</label>
            <input id="eduDegree" type="text" placeholder="Ej. Licenciatura">

            <label>Campo de estudio</label>
            <input id="eduField" type="text" placeholder="Ej. Ingeniería en Sistemas">

            <div class="row">
                <div>
                    <label>Fecha inicio</label>
                    <input id="eduStart" type="date">
                </div>
                <div>
                    <label>Fecha fin</label>
                    <input id="eduEnd" type="date">
                </div>
            </div>

            <label>Descripción (opcional)</label>
            <textarea id="eduDescription" rows="3"
                placeholder="Logros, actividades, reconocimiento..."></textarea>

        </div>

        <div class="modal-footer">
            <button class="secondary" id="cancelEducation">Cancelar</button>
            <button class="primary" id="saveEducation">Guardar</button>
        </div>

    </div>
</div>


<script>
/* =========================================================
   PERFIL – SCRIPT LIMPIO, SEGURO Y ESCALABLE
   ========================================================= */

/* -----------------------------
   0. Utilidades
------------------------------ */
const csrfToken = document
    .querySelector('meta[name="csrf-token"]')
    ?.getAttribute('content') || '';

function openModal(modal) {
    if (!modal) return;
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
}

function closeModal(modal) {
    if (!modal) return;
    modal.style.display = 'none';
    document.body.style.overflow = '';
}

/* -----------------------------
   1. Navbar – menú "Yo"
------------------------------ */
const profileBtn = document.getElementById('profile-btn');
const profileMenu = document.getElementById('profile-menu');

if (profileBtn && profileMenu) {
    profileBtn.addEventListener('click', e => {
        e.preventDefault();
        e.stopPropagation();
        profileMenu.classList.toggle('show');
    });

    document.addEventListener('click', e => {
        if (!profileMenu.contains(e.target) && !profileBtn.contains(e.target)) {
            profileMenu.classList.remove('show');
        }
    });
}

/* -----------------------------
   2. Referencias a modales
------------------------------ */
const modalPerfil = document.getElementById('modalPerfil');
const modalContacto = document.getElementById('modalContacto');
const modalEditarContacto = document.getElementById('modalEditarContacto');
const modalEditarBanner = document.getElementById('modalEditarBanner');
const modalVisibilidadNacimiento = document.getElementById('modalVisibilidadNacimiento');

const cerrarPerfil = document.getElementById('cerrarModal');
const cerrarContacto = document.getElementById('cerrarContactoModal');
const cerrarEditarContacto = document.getElementById('cerrarEditarContacto');
const cerrarModalBanner = document.getElementById('cerrarModalBanner');
const cerrarModalVisibilidadNacimiento = document.getElementById('cerrarModalVisibilidadNacimiento');

/* -----------------------------
   3. Abrir modales
------------------------------ */
document.getElementById('nombre')?.addEventListener('click', () => openModal(modalPerfil));
document.getElementById('mostrarContacto')?.addEventListener('click', e => {
    e.preventDefault();
    openModal(modalContacto);
});
document.getElementById('btnEditarContacto')?.addEventListener('click', () => {
    closeModal(modalContacto);
    openModal(modalEditarContacto);
});
document.getElementById('btnEditarBanner')?.addEventListener('click', () => {
    openModal(modalEditarBanner);
});

const modalIdioma = document.getElementById('modalIdiomaPerfil');

document.getElementById('btnEditarIdioma')?.addEventListener('click', () => {
    openModal(modalIdioma);
});

document.getElementById('cerrarModalIdioma')?.addEventListener('click', () => {
    closeModal(modalIdioma);
});

document.getElementById('btnGuardarIdioma')?.addEventListener('click', async () => {
    const idioma = document.getElementById('selectIdiomaPerfil').value;

    const res = await fetch('/profile/language', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({ profile_language: idioma })
    });

    if (!res.ok) {
        alert('Error al guardar idioma');
        return;
    }

    location.reload();
});
/* -----------------------------
   4. Cerrar modales
------------------------------ */
cerrarPerfil?.addEventListener('click', () => closeModal(modalPerfil));
cerrarContacto?.addEventListener('click', () => closeModal(modalContacto));
cerrarEditarContacto?.addEventListener('click', () => closeModal(modalEditarContacto));
cerrarModalBanner?.addEventListener('click', () => closeModal(modalEditarBanner));
cerrarModalVisibilidadNacimiento?.addEventListener('click', () => closeModal(modalVisibilidadNacimiento));

window.addEventListener('click', e => {
    [modalPerfil, modalContacto, modalEditarContacto, modalEditarBanner, modalVisibilidadNacimiento]
        .forEach(modal => {
            if (e.target === modal) closeModal(modal);
        });
});

/* -----------------------------
   5. Guardar información de contacto
------------------------------ */
const btnGuardarContacto = document.getElementById('btnGuardarContacto');
const notificacion = document.getElementById('notificacionGuardado');

btnGuardarContacto?.addEventListener('click', async () => {
    const payload = {
        phone_number: document.getElementById('inputTelefono')?.value || null,
        address: document.getElementById('inputDireccion')?.value || null,
        birth_month: document.getElementById('birthMonth')?.value || null,
        birth_day: document.getElementById('birthDay')?.value || null,
        birth_visibility: document.getElementById('birthVisibility')?.value || 'private'
    };

    const res = await fetch('/profile/contact', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify(payload)
    });

    if (!res.ok) {
        alert('Error al guardar información de contacto');
        return;
    }

    closeModal(modalEditarContacto);

    notificacion.textContent = 'Información de contacto guardada';
    notificacion.style.display = 'block';
    setTimeout(() => notificacion.style.display = 'none', 3000);

    location.reload(); // luego lo quitamos
});

/* -----------------------------
   6. Banner (portada)
------------------------------ */
const inputBannerFile = document.getElementById('inputBannerFile');
const btnGuardarBanner = document.getElementById('btnGuardarBanner');
const bannerPreview = document.getElementById('bannerPreview');
const bannerDiv = document.querySelector('.banner');

document.getElementById('btnSeleccionarBanner')?.addEventListener('click', () => {
    inputBannerFile?.click();
});

inputBannerFile?.addEventListener('change', () => {
    if (!inputBannerFile.files.length) return;

    const reader = new FileReader();
    reader.onload = e => {
        bannerPreview.style.backgroundImage = `url('${e.target.result}')`;
        bannerPreview.textContent = '';
    };
    reader.readAsDataURL(inputBannerFile.files[0]);

    btnGuardarBanner.disabled = false;
    btnGuardarBanner.style.opacity = 1;
});

btnGuardarBanner?.addEventListener('click', async () => {
    if (!inputBannerFile.files.length) return;

    const formData = new FormData();
    formData.append('cover', inputBannerFile.files[0]);

    const res = await fetch('/profile/cover', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrfToken },
        body: formData
    });

    if (!res.ok) {
        alert('Error al guardar banner');
        return;
    }

    const data = await res.json();
    bannerDiv.style.backgroundImage = `url('${data.url}')`;
    closeModal(modalEditarBanner);
});

/* -----------------------------
   7. Avatar
------------------------------ */
const profilePic = document.getElementById('profilePic');
const avatarInput = document.getElementById('avatarInput');

profilePic?.addEventListener('click', () => avatarInput.click());

avatarInput?.addEventListener('change', async () => {
    if (!avatarInput.files.length) return;

    const formData = new FormData();
    formData.append('avatar', avatarInput.files[0]);

    const res = await fetch('/profile/avatar', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrfToken },
        body: formData
    });

    if (!res.ok) {
        alert('Error al subir avatar');
        return;
    }

    const data = await res.json();

    profilePic.innerHTML = `<img src="${data.url}" id="avatarImg" style="width:100%;height:100%;object-fit:cover;">`;
    document.querySelector('.profile-menu .avatar').innerHTML =
        `<img src="${data.url}" alt="Avatar">`;
});

/* -----------------------------
   8. Carrusel (real y estable)
------------------------------ */
const carousel = document.getElementById('carousel');
const next = document.getElementById('next');
const prev = document.getElementById('prev');

if (carousel && next && prev) {
    const cardWidth = carousel.querySelector('.card').offsetWidth + 16; // ancho + gap
    const visibleCards = Math.floor(
        document.querySelector('.carousel-inner-wrapper').offsetWidth / cardWidth
    );

    const totalCards = carousel.children.length;
    const maxIndex = Math.max(totalCards - visibleCards, 0);

    let index = 0;

    function updateCarousel() {
        carousel.style.transform = `translateX(-${index * cardWidth}px)`;
        prev.disabled = index === 0;
        next.disabled = index >= maxIndex;
    }

    next.addEventListener('click', () => {
        if (index < maxIndex) {
            index++;
            updateCarousel();
        }
    });

    prev.addEventListener('click', () => {
        if (index > 0) {
            index--;
            updateCarousel();
        }
    });

    updateCarousel();
}

/* -----------------------------
   9. Seguridad botones
------------------------------ */
document.querySelectorAll('button').forEach(btn => {
    if (!btn.hasAttribute('type')) btn.type = 'button';
});



document.querySelectorAll('.btn-connect').forEach(btn => {
    btn.addEventListener('click', async () => {
        const userId = btn.dataset.id;

        const res = await fetch(`/invitar/${userId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            }
        });

        if (res.ok) {
            btn.textContent = 'Pendiente';
            btn.disabled = true;
        }
    });
});


/* -----------------------------
   10. Acerca de (About)
------------------------------ */
const btnEditarAbout = document.getElementById('btnEditarAbout');
const modalEditarAbout = document.getElementById('modalEditarAbout');
const cerrarModalAbout = document.getElementById('cerrarModalAbout');
const btnGuardarAbout = document.getElementById('btnGuardarAbout');
const inputAbout = document.getElementById('inputAbout');

// Abrir modal
btnEditarAbout?.addEventListener('click', () => {
    openModal(modalEditarAbout);
});

// Cerrar modal
cerrarModalAbout?.addEventListener('click', () => {
    closeModal(modalEditarAbout);
});

// Guardar About
btnGuardarAbout?.addEventListener('click', async () => {
    const about = inputAbout.value.trim();

    const res = await fetch('/profile/about', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({ about })
    });

    if (!res.ok) {
        alert('Error al guardar');
        return;
    }

    // Actualizar UI sin reload
    const aboutBox = btnEditarAbout.closest('.box');
    const p = aboutBox.querySelector('p');

    p.textContent = about || 'Añade una presentación para destacar tu perfil.';
    p.style.color = about ? '#111' : '#666';

    closeModal(modalEditarAbout);
});

/* -----------------------------
   11. Skills (tags tipo LinkedIn)
------------------------------ */
const skillInput = document.getElementById('skillInput');
const skillsList = document.getElementById('skillsList');

skillInput?.addEventListener('keydown', async (e) => {
    if (e.key !== 'Enter') return;

    e.preventDefault();

    const name = skillInput.value.trim();
    if (!name) return;

    const res = await fetch('/profile/skills', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({ name })
    });

    if (!res.ok) {
        alert('Error al guardar skill');
        return;
    }

    const skill = await res.json();

    const tag = document.createElement('span');
    tag.className = 'tag';
    tag.draggable = true;
    tag.textContent = skill.name;
    tag.dataset.id = skill.id;

    skillsList.appendChild(tag);
    skillInput.value = '';
});

/* -----------------------------
   Experiencia CRUD
------------------------------ */
const btnAddExperience = document.getElementById('btnAddExperience');
const modalExperience = document.getElementById('modalExperience');

btnAddExperience?.addEventListener('click', () => {
    openModal(modalExperience);
});

document.getElementById('closeExperienceModal')?.addEventListener('click', () => {
    closeModal(modalExperience);
});

document.getElementById('cancelExperience')?.addEventListener('click', () => {
    closeModal(modalExperience);
});

document.getElementById('saveExperience')?.addEventListener('click', async () => {

    // ✅ VALIDACIÓN PRIMERO
    if (!expTitle.value || !expCompany.value || !expStart.value) {
        alert('Cargo, empresa y fecha de inicio son obligatorios');
        return;
    }

    const payload = {
        title: expTitle.value,
        company: expCompany.value,
        description: expDescription.value,
        start_date: expStart.value,
        end_date: expEnd.value || null
    };

    const res = await fetch('/profile/experience', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify(payload)
    });

    if (!res.ok) {
        alert('Error al guardar experiencia');
        return;
    }

    location.reload(); // luego lo optimizamos
});


const aboutInput = document.getElementById('inputAbout');
const aboutCounter = document.getElementById('aboutCounter');
const MAX_ABOUT = 2600;

function updateCounter() {
    const length = aboutInput.value.length;
    aboutCounter.textContent = `${length} / ${MAX_ABOUT}`;
}

aboutInput?.addEventListener('input', updateCounter);
updateCounter();


</script>

<script>
/* -----------------------------
   Educación CRUD
------------------------------ */
const btnAddEducation = document.getElementById('btnAddEducation');
const modalEducation = document.getElementById('modalEducation');

const eduInstitution = document.getElementById('eduInstitution');
const eduDegree = document.getElementById('eduDegree');
const eduField = document.getElementById('eduField');
const eduStart = document.getElementById('eduStart');
const eduEnd = document.getElementById('eduEnd');
const eduDescription = document.getElementById('eduDescription');

btnAddEducation?.addEventListener('click', () => {
    openModal(modalEducation);
});

document.getElementById('closeEducationModal')?.addEventListener('click', () => {
    closeModal(modalEducation);
});

document.getElementById('cancelEducation')?.addEventListener('click', () => {
    closeModal(modalEducation);
});

document.getElementById('saveEducation')?.addEventListener('click', async () => {

    // Validación mínima
    if (!eduInstitution.value || !eduDegree.value || !eduStart.value) {
        alert('Institución, título y fecha de inicio son obligatorios');
        return;
    }

    const payload = {
        institution: eduInstitution.value,
        degree: eduDegree.value,
        field: eduField.value,
        start_date: eduStart.value,
        end_date: eduEnd.value || null,
        description: eduDescription.value
    };

    const res = await fetch('/profile/education', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify(payload)
    });

    if (!res.ok) {
        alert('Error al guardar educación');
        return;
    }

    location.reload(); // luego se optimiza sin reload
});
</script>
</body>
</html>