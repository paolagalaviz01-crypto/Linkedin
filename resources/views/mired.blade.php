<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LinkedIn Mi Red</title>
    <link rel="stylesheet" href="{{ asset('css/font_awesome_6_0_0.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/mired.css') }}?v={{ time() }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        const APP_VERSION = '{{ time() }}';
        console.log('App version:', APP_VERSION);
    </script>
</head>

<header>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-left">
                <a href="{{ route('home') }}" class="logo">in</a>
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Buscar">
                </div>
            </div>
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
                <a href="{{ route('notificaciones') }}" class="nav-item">
                    <i class="fas fa-bell"></i>
                    <span>Notificaciones</span>
                </a>
                <a href="#" class="nav-item" id="profile-btn">
                    <i class="fas fa-user-circle"></i>
                    <span>Yo</span>
                </a>

                <!-- Menú desplegable del perfil -->
                <div class="profile-menu" id="profile-menu">
                    <div class="profile-header">
                        <div class="avatar">
                            <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Avatar">
                        </div>
                        <div class="profile-text">
                            <h4>Mario Meza Cuen</h4>
                            <p>--</p>
                            <div class="profile-buttons">
                                <a href="{{ route('perfil') }}" class="view-profile-btn">View profile</a>
                                <button class="verify-btn">Verify</button>
                            </div>
                        </div>
                    </div>
                    <div class="menu-section">
                        <p class="menu-title">Cuenta</p>
                        <a href="{{ route('configuracion') }}">
                            Configuración y privacidad
                        </a>
                        <a href="#">Ayuda</a>
                        <a href="#">Idioma</a>
                    </div>
                    <div class="menu-section">
                        <p class="menu-title">Gestionar</p>
                        <a href="#">Publicaciones y actividad</a>
                        <a href="#">Cuenta de empleo</a>
                    </div>
                    <a href="{{ route('logout') }}" class="signout-link">Cerrar sesión</a>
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

<body>
    <div class="main-container">
        <aside class="left-sidebar">
            <div class="network-summary card">
                <h3>Resumen de la red</h3>
                <div class="network-stats">
                    <div class="stat-item">
                        <span class="count">{{ isset($enviadas) ? $enviadas->count() : 0 }}</span>
                        <span class="label">Invitaciones enviadas</span>
                    </div>
                    <a href="{{ route('connections') }}" class="connections-link">
                        <strong>{{ $connectionsCount }}</strong> contactos
                    </a>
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
                <a href="#">Acerca de</a>
                <a href="#">Accesibilidad</a>
                <a href="#">Centro de ayuda</a>
                <a href="#">Privacidad y condiciones</a>
                <a href="#">Opciones de publicidad</a>
                <a href="#">Publicidad</a>
                <a href="#">Servicios empresariales</a>
            </footer>
        </aside>

        <main class="main-content">
            <section class="connect-invitation card">
                <h2>Invita a cinco compañeros a conectar hoy mismo</h2>
                <p>Más contactos es sinónimo de más oportunidades. Empieza por amigos, compañeros de equipo y gerentes.</p>
                <button class="blue-button" onclick="openSearch()">
                    <i class="fas fa-search"></i> Buscar a personas que conoces
                </button>
            </section>

            @php
                $recibidas = $recibidas ?? collect();
                $enviadas  = $enviadas ?? collect();
                $hayPendientes = $recibidas->isNotEmpty() || $enviadas->isNotEmpty();
            @endphp

            <section class="pending-invitations card">
                @if($hayPendientes)
                    <p>Invitaciones recibidas</p>
                @else
                    <p>No hay invitaciones pendientes</p>
                @endif
                <a href="{{ route('gestionarInvitaciones') }}" class="ghost-button">
                    {{ $hayPendientes ? 'Mostrar todo' : 'Gestionar' }}
                </a>
            </section>

            {{-- 1. Más personas que podrías conocer según tu actividad reciente --}}
<section class="suggestions card">
    <header class="section-header">
        <h2>Más personas que podrías conocer según tu actividad reciente</h2>
        <a href="#" class="ghost-button" onclick="document.getElementById('recentModal').style.display='flex'; return false;">Mostrar todo</a>
    </header>
    <div class="people-list">
        @foreach($recentUsers ?? [] as $user)
            <div class="person-card">
                <div class="background-img" style="background-color: {{ $user->bg_color ?? '#FF5722' }}"></div>
                <div class="profile-info">
                    <img src="{{ $user->avatar }}" alt="{{ $user->name }}" class="profile-pic">
                    <p class="name">{{ $user->name }}</p>
                    <p class="title">{{ $user->position ?? '' }}</p>
                    <p class="followers">{{ $user->followers ?? '0 seguidores' }}</p>
                </div>
                <button class="ghost-button follow-button"><i class="fas fa-plus"></i> Seguir</button>
            </div>
        @endforeach
    </div>
</section>

{{-- 2. Popular en LinkedIn --}}
<section class="popular-linkedin card">
    <header class="section-header">
        <h2>Popular en LinkedIn</h2>
        <a href="#" class="ghost-button" onclick="document.getElementById('popularModal').style.display='flex'; return false;">Mostrar todo</a>
    </header>
    <div class="people-list">
        @foreach($popularUsers ?? [] as $user)
            <div class="person-card">
                <div class="background-img" style="background-color: {{ $user->bg_color ?? '#6a1b9a' }}"></div>
                <div class="profile-info">
                    <img src="{{ $user->avatar }}" alt="{{ $user->name }}" class="profile-pic">
                    <p class="name">{{ $user->name }}</p>
                    <p class="title">{{ $user->position ?? '' }}</p>
                    <p class="followers">{{ $user->followers ?? '0 seguidores' }}</p>
                </div>
                <button class="ghost-button follow-button"><i class="fas fa-plus"></i> Seguir</button>
            </div>
        @endforeach
    </div>
</section>

{{-- 3. Más sugerencias para ti (sin modal) --}}
<section class="suggestions card">
    <header class="section-header">
        <h2>Más sugerencias para ti</h2>
    </header>
    <div class="people-list">
        @foreach($suggestedUsers ?? [] as $user)
            <div class="person-card">
                <div class="background-img" style="background-color: {{ $user->bg_color ?? '#009688' }}"></div>
                <div class="profile-info">
                    <img src="{{ $user->avatar }}" alt="{{ $user->name }}" class="profile-pic">
                    <p class="name">{{ $user->name }}</p>
                    <p class="title">{{ $user->position ?? '' }}</p>
                    <p class="followers">{{ $user->followers ?? '0 seguidores' }}</p>
                </div>
                <button class="ghost-button follow-button"><i class="fas fa-plus"></i> Seguir</button>
            </div>
        @endforeach
    </div>
</section>

        </main>
    </div>

    {{-- ----------------- MODALES ----------------- --}}
    {{-- Popular Modal --}}
    <div id="popularModal" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Popular en LinkedIn</h2>
                <button class="modal-close" onclick="document.getElementById('popularModal').style.display='none';">&times;</button>
            </div>
            <div class="modal-body-list">
                {{-- Puedes duplicar personas aquí como ejemplo --}}
            </div>
        </div>
    </div>

    {{-- Invitations Modal --}}
    <div id="invitationsModal" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Gestionar invitaciones</h2>
                <button class="modal-close" onclick="document.getElementById('invitationsModal').style.display='none';">&times;</button>
            </div>

            <nav class="invitations-nav">
                <ul>
                    <li id="tab-received" class="active" onclick="showTab('received')">Recibidas</li>
                    <li id="tab-sent" onclick="showTab('sent')">Enviadas</li>
                </ul>
            </nav>

            <div id="received-content" class="invitations-tab-content" style="display:block;">
                {{-- Invitaciones recibidas aquí --}}
            </div>
            <div id="sent-content" class="invitations-tab-content" style="display:none;">
                {{-- Invitaciones enviadas aquí --}}
            </div>
        </div>
    </div>

    {{-- Search Modal --}}
    <div id="searchModal" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Buscar personas</h2>
                <button class="modal-close" onclick="closeSearch();">&times;</button>
            </div>
            <div class="search-box">
                <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                    <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/>
                    <line x1="20" y1="20" x2="16.5" y2="16.5" stroke="currentColor" stroke-width="2"/>
                </svg>
                <input type="text" id="searchInput" placeholder="Escribe un nombre" onkeyup="buscarUsuarios();">
            </div>
            <div id="searchResults" class="modal-body-list"></div>
        </div>
    </div>

<script>
/* =========================
   GLOBALS
========================= */
const csrfToken = document
    .querySelector('meta[name="csrf-token"]')
    .getAttribute('content');

const profileBtn  = document.getElementById('profile-btn');
const profileMenu = document.getElementById('profile-menu');

const searchModal   = document.getElementById('searchModal');
const searchInput   = document.getElementById('searchInput');
const searchResults = document.getElementById('searchResults');


/* =========================
   PROFILE MENU
========================= */
profileBtn.addEventListener('click', (e) => {
    e.preventDefault();
    profileMenu.classList.toggle('show');
});

document.addEventListener('click', (e) => {
    if (!profileMenu.contains(e.target) && !profileBtn.contains(e.target)) {
        profileMenu.classList.remove('show');
    }
});


/* =========================
   INVITATIONS TABS
========================= */
function showTab(tabId) {
    ['received', 'sent'].forEach(tab => {
        document.getElementById(`${tab}-content`).style.display = 'none';
        document.getElementById(`tab-${tab}`).classList.remove('active');
    });

    document.getElementById(`${tabId}-content`).style.display = 'block';
    document.getElementById(`tab-${tabId}`).classList.add('active');
}


/* =========================
   SEARCH MODAL
========================= */
function openSearch() {
    searchModal.style.display = 'flex';
    searchInput.focus();
}

function closeSearch() {
    searchModal.style.display = 'none';
    searchInput.value = '';
    searchResults.innerHTML = '';
}

/* =========================
   RENDER USER CARD
========================= */
function renderUser(u) {
    const avatar = u.avatar ??
        'https://cdn-icons-png.flaticon.com/512/3135/3135715.png';

    return `
        <div class="search-person">
            <img class="avatar" src="${avatar}" alt="Avatar">

            <div class="person-info">
                <div class="person-name">
                    ${u.name} ${u.lastname}
                </div>

                <div class="person-meta">
                    ${u.position || ''}
                    ${u.company ? ' · ' + u.company : ''}
                </div>

                ${u.school ? `<div class="person-meta">${u.school}</div>` : ''}
            </div>

            <button class="connect-btn" onclick="invitar(${u.id})">
                <i class="fas fa-user-plus"></i> Conectar
            </button>
        </div>
    `;
}



/* =========================
   SEARCH USERS
========================= */

function buscarUsuarios() {
    const q = searchInput.value.trim();

    if (q.length < 2) {
        searchResults.innerHTML = '';
        return;
    }

    fetch(`/buscar-usuarios?q=${encodeURIComponent(q)}`, {
        headers: {
            'Accept': 'application/json'
        }
    })
    .then(async res => {
        // 🔐 No autenticado
        if (res.status === 401) {
            return [];
        }

        const data = await res.json();
        return data;
    })
    .then(data => {

        // 🛑 Backend devolvió error
        if (data && data.error) {
            console.error('Backend error:', data);
            searchResults.innerHTML =
                "<p style='padding:1rem; color:red;'>Error del servidor.</p>";
            return;
        }

        // 🛡️ Normalizar: si NO es array → array vacío
        if (!Array.isArray(data)) {
            data = [];
        }

        if (data.length === 0) {
            searchResults.innerHTML =
                "<p style='padding:1rem;'>No se encontraron usuarios.</p>";
            return;
        }

        searchResults.innerHTML = data.map(renderUser).join('');
    })
    .catch(err => {
        console.error('Buscar usuarios error:', err);
        searchResults.innerHTML =
            "<p style='padding:1rem; color:red;'>Error al buscar usuarios.</p>";
    });
}




/* =========================
   SEND INVITATION
========================= */
function invitar(id) {
    fetch(`/invitar/${id}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Content-Type': 'application/json'
        }
    })
    .then(res => {
        if (!res.ok) throw new Error('Error al enviar invitación');
        return res.json();
    })
    .then(() => {
        alert('Solicitud enviada');
        buscarUsuarios(); // refrescar resultados
    })
    .catch(err => {
        console.error(err);
        alert('Error al enviar la solicitud');
    });
}
</script>

</body>
</html>
