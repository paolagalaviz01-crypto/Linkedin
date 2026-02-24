<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LinkedIn Clone Layout (FA)</title>
    <link rel="stylesheet" href="{{ asset('css/font_awesome_6_0_0.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">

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
    <h4>Miguel Cuevas</h4>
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
    

    <div class="linkedin-container">
        
        <aside class="left-column">
            <div class="card profile-card">
                <div class="profile-bg"></div>
                <div class="profile-avatar">
                @if(auth()->user()->avatar_path)
                    <img 
                        src="{{ asset(auth()->user()->avatar_path) }}" 
                        alt="Avatar de {{ auth()->user()->name }}"
                    >
                @else
                    <span class="avatar-letter">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                @endif
            </div>
                <div class="profile-info">
                    <h3>
                        {{ trim(auth()->user()->name . ' ' . auth()->user()->lastname) }}
                    </h3>

                    <p class="location">
                        {{ auth()->user()->profile?->address ?? 'Añade tu ubicación' }}
                    </p>

                    <a href="{{ route('perfil') }}" class="action-btn experience-btn">
                        <span class="plus-icon">+</span> Experience
                    </a>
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
                            <a href="{{ route('grupos') }}" style="text-decoration:none; color:inherit;">
                                <li>
                                    <i class="fa-solid fa-user-group"></i> Groups
                                </li>
                            </a>
                    <a href="{{ route('newsletters.index') }}" style="text-decoration: none; color: inherit;">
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
                    <button id="open-post-modal" class="start-post-btn">Crear Publicacion</button>
                </div>
                <div class="post-actions">
                    <button class="btn-video">
                        <i class="fa-solid fa-video" style="color: #6495ED;"></i> Video
                    </button>

                    <button class="btn-photo">
                        <i class="fa-solid fa-image" style="color: #90EE90;"></i> Foto
                    </button>

                    <button class="btn-article">
                        <i class="fa-solid fa-pen-to-square" style="color: #EE82EE;"></i> Escribir artículo
                    </button>
                </div>

                <!-- Modal (post window) -->
                <div id="post-modal" class="post-modal">
                    <div class="post-modal-content linkedin-style">

                        <!-- HEADER -->
                        <div class="post-modal-header">
                        <div class="user-info">
                           <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                            <div>
                           <strong>{{ auth()->user()->name }}</strong>
                            <div class="visibility">Publicar para · Cualquiera</div>
                            </div>
                        </div>
                        <button id="close-post-modal" class="close-btn">✕</button>
                        </div>

                        <!-- BODY -->
                        <div class="post-modal-body">

                        <!-- TEXT -->
                        <textarea
                            id="post-text"
                            maxlength="2654"
                            placeholder="¿Sobre qué quieres hablar?"
                        ></textarea>

                        <div id="media-type-label" class="media-type-label" style="display:none;">
                            🎥 Video seleccionado
                        </div>

                        <!-- MEDIA PREVIEW -->
                        <div id="mediaPreview" class="media-preview"></div>

                        </div>

                        <!-- FOOTER -->
                        <div class="post-modal-footer">
                        <label class="media-btn">
                            📷
                            <input type="file" id="media" accept="image/*" hidden>
                        </label>

                        <button id="submit-post" class="publish-btn">Publicar</button>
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

            <aside class="sidebar-right">
                <ul class="linkedin-legal-links">
                    <li><a href="#">Acerca de</a></li>
                    <li><a href="#">Accesibilidad</a></li>
                    <li><a href="#">Centro de ayuda</a></li>
                    <li>
                        <a href="#">
                            Privacidad y condiciones
                            <span class="dropdown-icon">▼</span>
                        </a>
                    </li>
                    <li><a href="#">Opciones de publicidad</a></li>
                    <li><a href="#">Publicidad</a></li>
                    <li>
                        <a href="#">
                            Servicios empresariales
                            <span class="dropdown-icon">▼</span>
                        </a>
                    </li>
                    <li><a href="#">Descargar la aplicación de LinkedIn</a></li>
                    <li><a href="#">Más</a></li>
                </ul>

                <div class="linkedin-copyright">
                    <strong>LinkedIn</strong> Corporation © 2025
                </div>
            </aside>

        </aside>
    </div>

<script>
/* =======================
   GLOBALS
======================= */
const profileBtn = document.getElementById('profile-btn');
const profileMenu = document.getElementById('profile-menu');

const mediaInput = document.getElementById('media');
const mediaPreview = document.getElementById('mediaPreview');

const postModal = document.getElementById('post-modal');
const openPostModalBtn = document.getElementById('open-post-modal');
const closePostModalBtn = document.getElementById('close-post-modal');
const submitPostBtn = document.getElementById('submit-post');
const postText = document.getElementById('post-text');
const feedContainer = document.getElementById('feed-container');
const mediaTypeLabel = document.getElementById('media-type-label');



let editingPostId = null;


/* =======================
        REACCIONES (LINKEDIN STYLE)
        ======================= */

        const emojiMap = {
            like: '👍',
            love: '❤️',
            celebrate: '👏',
            insightful: '💡',
            funny: '😂',
            curious: '🤔'
        };

        const textMap = {
            like: 'Recomendaste',
            love: 'Te encanta',
            celebrate: 'Celebraste',
            insightful: 'Interesante',
            funny: 'Divertido',
            curious: 'Tienes curiosidad'
        };


/* =======================
   PROFILE MENU
======================= */
profileBtn.addEventListener('click', (e) => {
    e.preventDefault();
    profileMenu.classList.toggle('show');
});

document.addEventListener('click', (e) => {
    if (!profileMenu.contains(e.target) && !profileBtn.contains(e.target)) {
        profileMenu.classList.remove('show');
    }
});

/* =======================
   MODAL
======================= */
openPostModalBtn.addEventListener('click', () => {
    postModal.style.display = 'flex';
});

closePostModalBtn.addEventListener('click', () => {
    postModal.style.display = 'none';

    mediaInput.value = '';
    mediaInput.accept = 'image/*,video/*';

    mediaPreview.innerHTML = '';
    mediaTypeLabel.style.display = 'none';
});

window.addEventListener('click', (e) => {
    if (e.target === postModal) postModal.style.display = 'none';
});

const videoBtn = document.querySelector('.btn-video');
const photoBtn = document.querySelector('.btn-photo');
const articleBtn = document.querySelector('.btn-article');

/* =======================
   VIDEO
======================= */
videoBtn.addEventListener('click', () => {
    postModal.style.display = 'flex';

    mediaInput.accept = 'video/*';

    mediaTypeLabel.style.display = 'none';
    mediaTypeLabel.innerText = '🎥 Video seleccionado';

    setTimeout(() => mediaInput.click(), 200);
});

/* =======================
   FOTO
======================= */
photoBtn.addEventListener('click', () => {
    postModal.style.display = 'flex';

    mediaInput.accept = 'image/*';

    mediaTypeLabel.style.display = 'none';

    setTimeout(() => mediaInput.click(), 200);
});

/* =======================
   ESCRIBIR ARTÍCULO
======================= */
articleBtn.addEventListener('click', () => {
    postModal.style.display = 'flex';

    // enfocar textarea
    setTimeout(() => postText.focus(), 200);
});


/* =======================
   CREATE POST
======================= */
submitPostBtn.addEventListener('click', async () => {
    const content = postText.value.trim();
    if (!content && mediaInput.files.length === 0) return;

    const formData = new FormData();
    formData.append('content', content);

    Array.from(mediaInput.files).forEach(file => {
        formData.append('media[]', file);
    });

    if (editingPostId) {
        formData.append('_method', 'PUT'); // 🔥 Laravel method spoofing
    }

    const postCard = document.querySelector(`.user-post[data-id="${editingPostId}"]`);

    if (postCard?.dataset.removeMedia === '1') {
        formData.append('remove_media', '1');
    }


    const url = editingPostId
        ? `/posts/${editingPostId}`
        : "{{ route('posts.store') }}";

    const res = await fetch(url, {
        method: 'POST',
        credentials: 'same-origin', // ✅ ESTA LÍNEA ES CLAVE
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: formData
    });

    const data = await res.json();

    if (!res.ok) {
        console.error(data);
        alert(data.error || 'Error al crear la publicación');
        return;
    }


    editingPostId = null;
    submitPostBtn.innerText = 'Publicar';
    postText.value = '';
    mediaInput.value = '';
    mediaPreview.innerHTML = '';
    postModal.style.display = 'none';

    feedContainer.innerHTML = '';
    currentPage = 1;
    allLoaded = false;
    loadPosts(); // 🔥 recargar desde backend
});



/* =======================
   MEDIA PREVIEW
======================= */
mediaInput.addEventListener('change', () => {
    mediaPreview.innerHTML = '';
    mediaTypeLabel.style.display = 'none';

    const file = mediaInput.files[0];
    if (!file) return;

    const wrapper = document.createElement('div');
    wrapper.style.position = 'relative';

    let mediaEl;

    if (file.type.startsWith('image')) {
        mediaEl = document.createElement('img');
        mediaEl.src = URL.createObjectURL(file);
    } else if (file.type.startsWith('video')) {
        mediaEl = document.createElement('video');
        mediaEl.src = URL.createObjectURL(file);
        mediaEl.controls = true;

        // 🔥 MOSTRAR LABEL VIDEO
        mediaTypeLabel.innerText = '🎥 Video seleccionado';
        mediaTypeLabel.style.display = 'block';
    }

    const removeBtn = document.createElement('button');
    removeBtn.className = 'remove-media-btn';
    removeBtn.innerHTML = '✕';

    removeBtn.onclick = () => {
        mediaPreview.innerHTML = '';
        mediaInput.value = '';
        mediaTypeLabel.style.display = 'none';
    };

    wrapper.appendChild(mediaEl);
    wrapper.appendChild(removeBtn);
    mediaPreview.appendChild(wrapper);
});

/* =======================
   RENDER POST (ÚNICO)
======================= */
function renderPost(post, prepend = false) {
    let mediaHtml = '';

    if (Array.isArray(post.media)) {
        post.media.forEach(m => {
            if (m.type === 'image') {
                mediaHtml += `
                    <div class="post-media">
                        <img src="${m.path}" alt="Post image">
                    </div>
                `;
            }
            if (m.type === 'video') {
                mediaHtml += `
                    <div class="post-media">
                        <video src="${m.path}" controls></video>
                    </div>
                `;
            }
        });
    }

    /* =======================
       REACCIÓN DEL USUARIO
    ======================= */
    const userReaction = post.user_reaction; // 👈 viene del backend
    const emoji = userReaction ? emojiMap[userReaction] : '👍';
    const text  = userReaction ? textMap[userReaction] : 'Recomendar';

    /* =======================
       CONTADORES
    ======================= */
    let countsHtml = '';
    if (post.reactions_count && typeof post.reactions_count === 'object') {
        Object.entries(post.reactions_count).forEach(([type, count]) => {
            countsHtml += `<span>${emojiMap[type]} ${count}</span>`;
        });
    }

    const postCard = document.createElement('div');
    postCard.className = 'card user-post';
    postCard.dataset.id = post.id;
    postCard.dataset.media = JSON.stringify(post.media || []);

    postCard.innerHTML = `
        <div class="post-header">
            <div class="post-left">
                <div class="post-avatar"></div>
                <div class="post-user-info">
                    <h4>
                        ${post.user?.name ?? 'Usuario'}
                        ${post.is_owner ? '<span class="post-you">· Tú</span>' : ''}
                    </h4>
                    <p class="muted-small">${new Date(post.created_at).toLocaleString()}</p>
                </div>
            </div>

            ${post.is_owner ? `
            <div class="post-menu-wrapper">
                <button class="post-menu-btn">⋯</button>
                <div class="post-menu">
                    <button class="edit-post-btn">✏️ Editar publicación</button>
                    <button class="delete-post-btn">🗑 Eliminar publicación</button>
                </div>
            </div>
            ` : ''}
        </div>

        <div class="post-content">
            ${post.content ? `<p>${escapeHtml(post.content)}</p>` : ''}
            ${mediaHtml}
        </div>

        <div class="post-social-bar">
            <div class="social-left">
                <div class="reaction-counts">
                    ${countsHtml}
                </div>
            </div>

            <div class="social-right">
                <span class="comment-count" data-id="${post.id}">
                    ${post.comments_count} comentarios
                </span>

            </div>
        </div>

        <div class="post-divider"></div>


        <div class="post-actions">
            <div class="reaction-wrapper" data-id="${post.id}">
                <button class="recommend-btn" title="${text}">
                    <span class="recommend-emoji">${emoji}</span>
                    <span class="recommend-text">${text}</span>
                </button>

                <div class="reaction-popup">
                    <span data-reaction="like">👍</span>
                    <span data-reaction="celebrate">👏</span>
                    <span data-reaction="love">❤️</span>
                    <span data-reaction="insightful">💡</span>
                    <span data-reaction="funny">😂</span>
                    <span data-reaction="curious">🤔</span>
                </div>
            </div>

            <button class="comment-btn">💬 Comentar</button>
            <button>🔁 Compartir</button>
            <button>✉️ Enviar</button>
        </div>

        <div class="comments"
            data-post-id="${post.id}"
            data-loaded="false"
            data-page="1"
            style="display:none">
            <div class="comments-list"></div>

            <input
                type="text"
                class="comment-input"
                placeholder="Escribe un comentario..."
                data-id="${post.id}"
            >
        </div>

    `;

    prepend ? feedContainer.prepend(postCard) : feedContainer.appendChild(postCard);
}



/* =======================
   CLICK EN REACCIÓN
======================= */
document.addEventListener('click', async (e) => {

    const reactionEl = e.target.closest('.reaction-popup span');
    if (!reactionEl) return;

    const reaction = reactionEl.dataset.reaction;
    const wrapper = reactionEl.closest('.reaction-wrapper');
    const postId = wrapper.dataset.id;

    const res = await fetch(`/posts/${postId}/react`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ reaction })
    });

    const data = await res.json();

    /* BOTÓN */
    const btn = wrapper.querySelector('.recommend-btn');
    btn.querySelector('.recommend-emoji').innerText = emojiMap[reaction];
    btn.querySelector('.recommend-text').innerText = textMap[reaction];
    btn.title = `Tú reaccionaste con ${emojiMap[reaction]}`;

    /* CONTADORES */
    const postCard = wrapper.closest('.user-post');
    const counts = postCard.querySelector('.reaction-counts');

    const order = ['like','celebrate','love','insightful','funny','curious'];

    counts.innerHTML = order
        .filter(type => data.counts[type])
        .map(type => `<span>${emojiMap[type]} ${data.counts[type]}</span>`)
        .join('');

});


/* =======================
   SCROLL INFINITO
======================= */
let currentPage = 1;
let loadingPosts = false;
let allLoaded = false;

async function loadPosts() {


    if (loadingPosts || allLoaded) return;
    loadingPosts = true;

    try {
        const response = await fetch(`/posts?page=${currentPage}`, {
            headers: {
                'Accept': 'application/json'
            }
        });
        const posts = await response.json();

        if (!Array.isArray(posts)) {
            console.error('Respuesta inválida:', posts);
            return;
        }

        posts.forEach(post => renderPost(post));
        currentPage++;

    } catch (e) {
        console.error(e);
    } finally {
        loadingPosts = false;
    }
}

window.addEventListener('scroll', () => {
    if (window.innerHeight + window.scrollY >= document.body.offsetHeight - 200) {
        loadPosts();
    }
});

loadPosts();

/* =======================
   MENU ⋯ HANDLER
======================= */
document.addEventListener('click', (e) => {
    if (e.target.classList.contains('post-menu-btn')) {
        const menu = e.target.nextElementSibling;
        document.querySelectorAll('.post-menu').forEach(m => m.style.display = 'none');
        menu.style.display = 'flex';
        return;
    }
    document.querySelectorAll('.post-menu').forEach(menu => {
        if (!menu.contains(e.target)) menu.style.display = 'none';
    });
});

/* =======================
   EDITAR / ELIMINAR POST
======================= */
document.addEventListener('click', (e) => {


    /* ✏️ EDITAR */
        if (e.target.classList.contains('edit-post-btn')) {
        const postCard = e.target.closest('.user-post');
        postCard.dataset.removeMedia = '0'; // ✅ RESET

        const contentEl = postCard.querySelector('.post-content p');

        editingPostId = postCard.dataset.id;
        postText.value = contentEl ? contentEl.innerText : '';

        // 🔥 LIMPIAR INPUT
        mediaInput.value = '';
        mediaPreview.innerHTML = '';

        // 🔥 CARGAR MEDIA EXISTENTE
        const media = JSON.parse(postCard.dataset.media || '[]');

        media.forEach(m => {
            const wrapper = document.createElement('div');
            wrapper.style.position = 'relative';

            let el;
            if (m.type === 'image') {
                el = document.createElement('img');
                el.src = m.path;
            } else {
                el = document.createElement('video');
                el.src = m.path;
                el.controls = true;
            }

            // 🔥 BOTÓN ELIMINAR MEDIA EXISTENTE
            const removeBtn = document.createElement('button');
            removeBtn.className = 'remove-media-btn';
            removeBtn.innerHTML = '✕';

            removeBtn.onclick = () => {
                wrapper.remove();
                postCard.dataset.media = '[]'; // marcar como eliminada
                postCard.dataset.removeMedia = '1'; // 🔥 AVISO AL BACKEND
            };

            wrapper.appendChild(el);
            wrapper.appendChild(removeBtn);
            mediaPreview.appendChild(wrapper);
        });

        submitPostBtn.innerText = 'Guardar cambios';
        postModal.style.display = 'flex';
    }


    /* 🗑 ELIMINAR */
    if (e.target.classList.contains('delete-post-btn')) {
        const postCard = e.target.closest('.user-post');
        const postId = postCard.dataset.id;

        if (!confirm('¿Eliminar esta publicación?')) return;

        fetch(`/posts/${postId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        })
        .then(() => {
            postCard.remove();
            document.querySelectorAll('.post-menu').forEach(m => m.style.display = 'none');
        });

    }
});



document.addEventListener('keypress', async (e) => {
    if (!e.target.classList.contains('comment-input')) return;
    if (e.key !== 'Enter') return;

    const postId = e.target.dataset.id;
    const content = e.target.value.trim();
    if (!content) return;

    const res = await fetch(`/posts/${postId}/comments`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ content })
    });

    const comment = await res.json();

    const commentsBox = e.target.closest('.comments');
    const list = commentsBox.querySelector('.comments-list');

    list.insertAdjacentHTML('afterbegin', renderComment({
        id: comment.id,
        user: comment.user,
        content: comment.content,
        created_at: 'ahora',
        is_owner: true
    }));

    const counter = e.target
        .closest('.user-post')
        .querySelector('.comment-count');

    const total = parseInt(counter.innerText.match(/\d+/)) || 0;
    counter.innerText = (total + 1) + ' comentarios';

    e.target.value = '';

});

document.addEventListener('click', async (e) => {
    if (!e.target.classList.contains('delete-comment')) return;

    const commentEl = e.target.closest('.comment');
    const id = commentEl.dataset.id;

    const ok = confirm('¿Estás seguro de eliminar este comentario?');
    if (!ok) return;

    await fetch(`/comments/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    });

    commentEl.remove();
});

/* =======================
   MODAL DE REACCIONES
======================= */
document.addEventListener('click', async (e) => {
    if (!e.target.closest('.reaction-counts span')) return;

    const postActions = e.target.closest('.post-actions');
    const postId = postActions.querySelector('.reaction-wrapper').dataset.id;

    const res = await fetch(`/posts/${postId}/reactions`);
    const data = await res.json();

    const list = document.getElementById('reactions-list');
    list.innerHTML = '';

    Object.entries(data).forEach(([reaction, users]) => {
        list.innerHTML += `<h4>${emojiMap[reaction]}</h4>`;
        users.forEach(u => {
            list.innerHTML += `<div>${u.user.name}</div>`;
        });
    });

    document.getElementById('reactions-modal').style.display = 'flex';
});

function closeReactions() {
    document.getElementById('reactions-modal').style.display = 'none';
}


document.addEventListener('click', async (e) => {
    const counter = e.target.closest('.comment-count');
    if (!counter) return;

    const postId = counter.dataset.id;
    const postCard = counter.closest('.user-post');
    const commentsBox = postCard.querySelector('.comments');

    // Toggle estilo LinkedIn
    if (commentsBox.style.display === 'block') {
        commentsBox.style.display = 'none';
        return;
    }

    commentsBox.style.display = 'block';

    if (commentsBox.dataset.loaded === 'opened') return;

    loadComments(postId, commentsBox);
});

async function loadComments(postId, container) {
    const page = container.dataset.page;

    const res = await fetch(`/posts/${postId}/comments?page=${page}`);
    const data = await res.json();

    data.data.forEach(comment => {
        container.querySelector('.comments-list')
            .insertAdjacentHTML('beforeend', renderComment(comment));
    });

    // 🔥 eliminar botón anterior si existe
    container.querySelector('.load-more-comments')?.remove();

    if (data.next_page_url) {
        container.dataset.page = parseInt(page) + 1;

        container.insertAdjacentHTML(
            'beforeend',
            `<button class="load-more-comments">Ver más comentarios</button>`
        );
    }

    container.dataset.loaded = 'opened';
}


function renderComment(comment) {
    return `
        <div class="comment" data-id="${comment.id}">
            <div class="comment-avatar"></div>

            <div class="comment-body">
                <div class="comment-header">
                    <strong class="comment-user">${comment.user}</strong>

                    ${comment.is_owner ? `
                        <div class="comment-menu-wrapper">
                            <button class="comment-menu-btn">⋯</button>
                            <div class="comment-menu">
                                <button class="delete-comment">Eliminar</button>
                            </div>
                        </div>
                    ` : ''}
                </div>

                <div class="comment-content">
                    ${escapeHtml(comment.content)}
                </div>

                <div class="comment-meta">
                    ${comment.created_at}
                </div>
            </div>
        </div>
    `;
}


document.addEventListener('click', (e) => {
    if (!e.target.classList.contains('load-more-comments')) return;

    const container = e.target.closest('.comments');
    const postId = container.dataset.postId;

    e.target.remove();
    loadComments(postId, container);
});

document.addEventListener('click', (e) => {
    const btn = e.target.closest('.comment-btn');
    if (!btn) return;

    const postCard = btn.closest('.user-post');
    const counter = postCard.querySelector('.comment-count');

    counter.click();

    setTimeout(() => {
        const input = postCard.querySelector('.comment-input');
        input?.focus();
    }, 200);
});

document.addEventListener('click', (e) => {

    // Abrir menú ⋯
    if (e.target.classList.contains('comment-menu-btn')) {
        const menu = e.target.nextElementSibling;

        document.querySelectorAll('.comment-menu').forEach(m => {
            if (m !== menu) m.style.display = 'none';
        });

        menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
        return;
    }

    // Cerrar si haces click fuera
    document.querySelectorAll('.comment-menu').forEach(menu => {
        if (!menu.contains(e.target)) menu.style.display = 'none';
    });
});




/* =======================
   UTILS
======================= */
function escapeHtml(text) {
    return text.replace(/&/g,"&amp;").replace(/</g,"&lt;").replace(/>/g,"&gt;");
}
</script>

<!-- 🔥 MODAL GLOBAL DE REACCIONES -->
<div id="reactions-modal" class="modal">
    <div class="modal-content">
        <h3>Reacciones</h3>

        <div id="reactions-list"></div>

        <button onclick="closeReactions()">Cerrar</button>
    </div>
</div>

</body>
</html>
