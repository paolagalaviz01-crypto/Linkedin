<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mensajes</title>

     <link rel="stylesheet" href="{{ asset('css/font_awesome_6_0_0.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/inbox.css') }}">
    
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

    <!-- Contenedor de los botones -->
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

<div class="inbox-container">
    <div class="inbox-header">
        <h2>Mensajes</h2>
        <div class="search-box"> <input type="text" placeholder="Buscar mensajes"> 
        </div>  
    </div>

    <div class="inbox-tabs"> <button class="tab-button active">Prioritarios</button> <button class="tab-button">Empleos</button> 
        <button class="tab-button">No leídos</button>
        <button class="tab-button">Mis contactos</button>
        <button class="tab-button">Mensajes InMail</button> <button class="tab-button">Marcados</button>
    </div>

    <div class="content-split">
        <div class="message-list-panel">
            
            <div class="message-item sponsored active-message">
                <div class="profile-icon">
                    <img src="icono_opportunitaly.png" alt="O" class="icon-cirle"> </div>
                <div class="message-info">
                    <p class="sender-name">Opportunitaly</p> <p class="sponsored-tag">Sponsored</p>
                    <p class="message-preview">Drive your business growth with Italian...</p> </div>
                <span class="message-date">18 oct</span> </div>
            
            <div class="message-item">
                <div class="profile-icon">
                    <img src="foto_kristen.png" alt="KJ" class="icon-cirle">
                </div>
                <div class="message-info">
                    <p class="sender-name">Kristen J.</p>
                    <p class="message-preview">Oferta de LinkedIn Hola MANUELA: ¿Sabías que más...</p>
                </div>
                <span class="message-date">13 oct</span> </div>
            
        </div>
        
        <div class="message-detail-panel">
            <div class="detail-header">
                <p class="detail-sender">Opportunitaly</p>
                <p class="detail-sponsored">Patrocinado</p>
            </div>
            <div class="detail-content">
                <p>Drive your business growth with Italian excellence</p>
                <button class="join-button">Join the programme</button>
            </div>
            <div class="detail-footer">
                <p class="footer-text">Opportunitaly</p>
                <p class="footer-message">Hello MANUELA, are you a professional buyer looking to...</p>
            </div>
        </div>

    </div>
</div>



<script>
    const profileBtn = document.getElementById('profile-btn');
    const profileMenu = document.getElementById('profile-menu');

    profileBtn.addEventListener('click', (e) => {
        e.preventDefault();
        profileMenu.classList.toggle('show');
    });

    // Cerrar el menú si haces clic fuera de él
    document.addEventListener('click', (e) => {
        if (!profileMenu.contains(e.target) && !profileBtn.contains(e.target)) {
            profileMenu.classList.remove('show');
        }
    });
</script>
</body>


</html>