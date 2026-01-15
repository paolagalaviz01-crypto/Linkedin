<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Invitaciones - LinkedIn Mockup</title>
    <link rel="stylesheet" href="{{ asset('css/font_awesome_6_0_0.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/invitaciones.css') }}?v={{ time() }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>

<body>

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
                    <i class="fas fa-home"></i><span>Inicio</span>
                </a>

                <a href="{{ route('mired') }}" class="nav-item">
                    <i class="fas fa-user-friends"></i><span>Mi red</span>
                </a>

                <a href="#" class="nav-item">
                    <i class="fas fa-briefcase"></i><span>Empleos</span>
                </a>

                <a href="{{ route('inbox') }}" class="nav-item">
                    <i class="fas fa-comment-dots"></i><span>Mensajes</span>
                </a>

                <a href="#" class="nav-item">
                    <i class="fas fa-bell"></i><span>Notificaciones</span>
                </a>

                <a href="#" class="nav-item" id="profile-btn">
                    <i class="fas fa-user-circle"></i><span>Yo</span>
                </a>

                <!-- Menú perfil -->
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
                        <a href="#">Configuración y privacidad</a>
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

<div class="page-container">

    <div class="main-content-wrapper">

        <div class="card invitation-manager">

            <div class="card-header">
                <h2>Gestionar invitaciones</h2>
                <div class="settings-icon"><i class="fas fa-cog"></i></div>
            </div>

            <div class="tabs">
                <div class="tab-item" id="tab-recibidas">Recibidas</div>
                <div class="tab-item active-tab" id="tab-enviadas">Enviadas</div>
            </div>

            <!-- ENVIADAS -->
            <div class="tab-content sent-invitations" id="content-enviadas">

                <div class="sub-tabs">
                    <span class="sub-tab-item active-sub-tab">Personas ({{ count($enviadas) }})</span>
                </div>

                <div class="invitation-list">

                    @foreach ($enviadas as $inv)
                    <div class="invitation-item">

                        <div class="profile-info">

                            <div class="profile-avatar">
                                @if ($inv->receiver->image_path)
                                    <img src="{{ asset('storage/' . $inv->receiver->image_path) }}" class="avatar-image">
                                @else
                                    <div class="avatar-circle">
                                        {{ strtoupper(substr($inv->receiver->name, 0, 1)) }}
                                    </div>
                                @endif
                            </div>

                            <div class="details">
                                <p class="name">{{ $inv->receiver->name }} {{ $inv->receiver->lastname }}</p>

                                <p class="title">
                                    {{ $inv->receiver->career }}
                                    @if($inv->receiver->institution)
                                        at {{ $inv->receiver->institution }}
                                    @endif
                                </p>

                                <p class="sent-time">Enviado {{ $inv->tiempo }}</p>
                            </div>

                        </div>

                        <button class="retirar-button" onclick="retirarInv({{ $inv->id }})">
                            Retirar
                        </button>

                    </div>
                    @endforeach

                    @if(count($enviadas) == 0)
                        <p class="no-data">No has enviado invitaciones.</p>
                    @endif

                </div>
            </div>

            <!-- RECIBIDAS -->
            <div class="tab-content received-invitations hidden-content" id="content-recibidas">
                <div class="sub-tabs">
                    <span class="sub-tab-item active-sub-tab">Todo ({{ count($recibidas) }})</span>
                </div>
                
                @if(count($recibidas) > 0)
                <div class="invitation-list">
                    @foreach ($recibidas as $inv)
                    <div class="invitation-item">
                        <div class="profile-info">
                            <div class="profile-avatar">
                                @if ($inv->sender && $inv->sender->image_path)
                                    <img src="{{ asset('storage/' . $inv->sender->image_path) }}" class="avatar-image">
                                @else
                                    <div class="avatar-circle">
                                        {{ $inv->sender ? strtoupper(substr($inv->sender->name, 0, 1)) : '?' }}
                                    </div>
                                @endif
                            </div>
                            <div class="details">
                                <p class="name">{{ $inv->sender ? $inv->sender->name : 'Usuario' }} {{ $inv->sender ? $inv->sender->lastname : '' }}</p>
                                <p class="title">
                                    {{ $inv->sender->career ?? '' }}
                                    @if($inv->sender && $inv->sender->institution)
                                        at {{ $inv->sender->institution }}
                                    @endif
                                </p>
                                <p class="sent-time">Recibido {{ $inv->tiempo }}</p>
                            </div>
                        </div>
                        <div class="invitation-actions">
                            <button class="ignore-button" onclick="ignorarInv({{ $inv->id }})">Ignorar</button>
                            <button class="accept-button" onclick="aceptarInv({{ $inv->id }})">Aceptar</button>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="no-invitations">
                    <div class="illustration"><div class="illustration-box"></div></div>
                    <p class="no-invitations-text">No hay invitaciones nuevas</p>
                </div>
                @endif
            </div>

        </div>

    </div>

    <!-- RIGHT SIDEBAR -->
    <div class="right-sidebar-wrapper">

        <div class="right-sidebar-header">
            En los primeros puestos <span class="dots-icon">...</span>
        </div>

        <div class="card right-sidebar-card">

            <div class="ad-item">
                <div class="ad-logo-g">G</div>
                <div class="ad-details">
                    <p class="ad-title">Personalized AI Writing</p>
                    <p class="ad-text">Save time and enhance your professional writing with Grammarly. Try it now!</p>
                </div>
            </div>

            <div class="ad-separator"></div>

            <div class="ad-item">
                <div class="ad-logo-b">B</div>
                <div class="ad-details">
                    <p class="ad-title">Cyber Week - Save 65%</p>
                    <p class="ad-text">Don't forget to add Bloomberg's data-driven context to your cart.</p>
                </div>
            </div>

            <div class="ad-separator"></div>

            <div class="ad-item">
                <div class="ad-logo-ee"></div>
                <div class="ad-details">
                    <p class="ad-title">Experto Electrónico</p>
                    <p class="ad-text">Inventario global, entregas rápidas y BOM con soporte API inteligente.</p>
                </div>
            </div>

        </div>

        <div class="sidebar-footer">
            <a href="#">Acerca de</a>
            <a href="#">Accesibilidad</a>
            <a href="#">Centro de ayuda</a><br>

            <a href="#">Privacidad y condiciones <i class="fas fa-caret-down"></i></a>
            <a href="#">Opciones de publicidad</a><br>

            <a href="#">Publicidad</a>
            <a href="#">Servicios empresariales <i class="fas fa-caret-down"></i></a><br>

            <a href="#">Descargar la aplicación de LinkedIn</a>
            <a href="#">Más</a>

            <div class="copyright">
                <span class="linkedin-logo">LinkedIn</span> Corporation © 2025
            </div>
        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {

    const tabs = document.querySelectorAll('.tab-item');

    function switchTab(clickedTabId) {
        const otherTabId = clickedTabId === 'tab-recibidas' ? 'tab-enviadas' : 'tab-recibidas';
        const clickedContentId = clickedTabId === 'tab-recibidas' ? 'content-recibidas' : 'content-enviadas';
        const otherContentId = clickedTabId === 'tab-recibidas' ? 'content-enviadas' : 'content-recibidas';

        document.getElementById(clickedTabId).classList.add('active-tab');
        document.getElementById(otherTabId).classList.remove('active-tab');

        document.getElementById(clickedContentId).classList.remove('hidden-content');
        document.getElementById(otherContentId).classList.add('hidden-content');
    }

    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            switchTab(this.id);
        });
    });

    const profileBtn = document.getElementById('profile-btn');
    const profileMenu = document.getElementById('profile-menu');

    profileBtn.addEventListener('click', (e) => {
        e.preventDefault();
        profileMenu.classList.toggle('show');
    });

    document.addEventListener('click', (e) => {
        if (!profileMenu.contains(e.target) && !profileBtn.contains(e.target)) {
            profileMenu.classList.remove('show');
        }
    });
});


function retirarInv(id) {
    fetch("/retirar/" + id, {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Accept": "application/json",
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.ok) {
            location.reload();
        }
    });
}

function aceptarInv(id) {
    fetch("/aceptar/" + id, {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            "Accept": "application/json",
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.ok) {
            location.reload();
        } else {
            alert(data.msg || 'Error al aceptar la invitación');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al aceptar la invitación');
    });
}

function ignorarInv(id) {
    fetch("/ignorar/" + id, {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            "Accept": "application/json",
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.ok) {
            location.reload();
        } else {
            alert(data.msg || 'Error al ignorar la invitación');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error al ignorar la invitación');
    });
}
</script>

</body>
</html>
