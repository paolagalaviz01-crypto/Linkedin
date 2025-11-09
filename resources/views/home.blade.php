<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LinkedIn Clone Layout (FA)</title>
    <link rel="stylesheet" href="{{ asset('css/font_awesome_6_0_0.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
</head>
<body>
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
                <a href="{{ route('mi red') }}" class="nav-item">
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
                <!-- Menú desplegable del perfil -->
                <div class="profile-menu" id="profile-menu">
                    <div class="profile-header">
                        <div class="avatar">
                            <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Avatar">
                        </div>
                        <div class="profile-info">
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

    <div class="linkedin-container">
        
        <aside class="left-column">
            <div class="card profile-card">
                <div class="profile-bg"></div>
                <div class="profile-avatar"></div>
                <div class="profile-info">
                    <h3>Mario Meza Cuen</h3>
                    <p class="location">Culiacán, Sinaloa</p>
                    <button class="action-btn experience-btn">
                        <span class="plus-icon">+</span> Experience
                    </button>
                </div>
                <div class="profile-links">
                    <div class="link-item">
                        <span>Connections</span>
                        <a href="#">Grow your network</a>
                    </div>
                </div>
            </div>

            <div class="card secondary-nav-card">
                <ul>
                     <a href="{{ route('elementosguardados') }}" style="text-decoration: none; color: inherit;">
                            <li><i class="fa-solid fa-bookmark"></i> Saved items</li>
                    </a>
                            <li><i class="fa-solid fa-user-group"></i> Groups</li>
                    <a href="{{ route('newsletters') }}" style="text-decoration: none; color: inherit;">
                            <li><i class="fa-solid fa-newspaper"></i> Newsletters</li>
                    </a>
                    <li><i class="fa-solid fa-calendar-day"></i> Events</li>
                </ul>
            </div>
        </aside>

        <main class="center-column">
            <div class="card create-post-card">
                <div class="post-input-area">
                    <div class="post-avatar"></div>
                    <button id="open-post-modal" class="start-post-btn">Start a post</button>
                </div>
                <div class="post-actions">
                    <button><i class="fa-solid fa-video" style="color: #6495ED;"></i> Video</button>
                    <button><i class="fa-solid fa-image" style="color: #90EE90;"></i> Photo</button>
                    <button><i class="fa-solid fa-pen-to-square" style="color: #EE82EE;"></i> Write article</button>
                </div>

                <!-- Modal (post window) -->
                <div id="post-modal" class="post-modal" style="display:none;">
                    <div class="post-modal-content">
                        <div class="post-modal-header">
                            <h3>Create a post</h3>
                            <button id="close-post-modal" style="background:none;border:none;font-size:20px;">&times;</button>
                        </div>
                        <div class="post-modal-body">
                            <div class="post-avatar"></div>
                            <textarea id="post-text" placeholder="What do you want to talk about?" style="width:100%;height:150px;"></textarea>
                        </div>
                        <div class="post-modal-footer">
                            <button id="submit-post" style="background-color:#0a66c2;color:white;padding:8px 16px;border:none;border-radius:4px;">Post</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="sort-by-bar">Sort by: **Top** <span class="dropdown-arrow">▼</span></div>
            <div class="feed-separator"></div>

            <!-- Feed posts will go here -->
            <div id="feed-container"></div>
        </main>

        <aside class="right-column">
            <!-- Moved here -->
            <div class="card recommendations-card">
                <h3>Recommended for you</h3>
                <div class="recommendation-item">
                    <div class="company-logo" style="background-color: #0073b1;"></div>
                    <div class="item-details">
                        <h5>Servicio Nacional de Empleo</h5>
                        <p class="description">¿Buscas empleo? ¡Estás en el lugar indicado! Somos una gran opción para empezar.</p>
                    </div>
                    <button class="follow-btn">+ Follow</button>
                </div>
                <div class="recommendation-item">
                    <div class="company-logo" style="background-color: #4285F4;"></div>
                    <div class="item-details">
                        <h5>Google</h5>
                        <p class="description">Company • Computer Software</p>
                    </div>
                    <button class="follow-btn">+ Follow</button>
                </div>
                <a href="#" class="show-more-link">Show more →</a>
            </div>

            <div class="card suggested-profile-card">
                <div class="suggested-header">
                    <h4>Suggested</h4>
                    <span class="ellipsis">...</span>
                </div>
                <div class="profile-suggestion">
                    <div class="post-avatar"></div>
                    <div class="item-details">
                        <h5>Priyanka M. • <span class="muted">3rd+</span></h5>
                        <p class="description">Human Resources | Talent Acquisition Specialist | Campus Hiring | Empl...</p>
                        <p class="muted-small">3d • <span class="dot">•</span></p>
                    </div>
                    <button class="follow-btn">+ Follow</button>
                </div>
                <blockquote class="ats-score-note">
                    This resume ranked at the top with a **100 ATS score!**
                </blockquote>
            </div>

            <!-- Existing right column content -->
            <div class="card puzzle-card">
                <h3>Today's puzzle games</h3>
                <div class="puzzle-item">
                    <div>
                        <h5>Mini Sudoku</h5>
                        <p>The classic game, made mini</p>
                    </div>
                    <span>></span>
                </div>
                <div class="puzzle-item">
                    <div>
                        <h5>Zip</h5>
                        <p>Complete the path</p>
                    </div>
                    <span>></span>
                </div>
                <a href="#" class="show-more-link">Show more</a>
            </div>

            <div class="card add-to-feed-card">
                <div class="feed-header">
                    <h3>Add to your feed</h3>
                    <i class="info-icon fa-solid fa-circle-info"></i>
                </div>
                <div class="recommendation-item feed-item">
                    <div class="company-logo" style="background-color: #CC0000;"></div>
                    <div class="item-details">
                        <h5>GNP Seguros</h5>
                        <p class="description">Company • Insurance</p>
                    </div>
                    <button class="follow-btn">+ Follow</button>
                </div>
                <div class="recommendation-item feed-item">
                    <div class="company-logo" style="background-color: #FF5733;"></div>
                    <div class="item-details">
                        <h5>Apple</h5>
                        <p class="description">Company • Consumer Electronics</p>
                    </div>
                    <button class="follow-btn">+ Follow</button>
                </div>
            </div>
        </aside>
    </div>

<script>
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

    // Post modal logic
    const postModal = document.getElementById('post-modal');
    const openPostModalBtn = document.getElementById('open-post-modal');
    const closePostModalBtn = document.getElementById('close-post-modal');
    const submitPostBtn = document.getElementById('submit-post');
    const postText = document.getElementById('post-text');
    const feedContainer = document.getElementById('feed-container');

    openPostModalBtn.addEventListener('click', () => {
        postModal.style.display = 'flex';
    });

    closePostModalBtn.addEventListener('click', () => {
        postModal.style.display = 'none';
    });

    window.addEventListener('click', (e) => {
        if (e.target === postModal) postModal.style.display = 'none';
    });

    submitPostBtn.addEventListener('click', () => {
        const content = postText.value.trim();
        if (content) {
            // Create post card dynamically
            const postCard = document.createElement('div');
            postCard.className = 'card user-post';
            postCard.innerHTML = `
                <div class="post-header">
                    <div class="post-avatar"></div>
                    <div class="post-user-info">
                        <h4>Mario Meza Cuen</h4>
                        <p class="muted-small">Just now</p>
                    </div>
                </div>
                <div class="post-content">
                    <p>${content}</p>
                </div>
            `;
            feedContainer.prepend(postCard);

            postText.value = '';
            postModal.style.display = 'none';
        }
    });
</script>
</body>
</html>
