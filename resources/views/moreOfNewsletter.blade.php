<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Newsletter - LinkedIn</title>
    <link rel="stylesheet" href="{{ asset('css/font_awesome_6_0_0.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/moreOfNewsletter.css') }}">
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

    <main class="container">

        <aside class="sidebar-left">
            <div class="card card-recentes">
                <h3>Recientes</h3>
                <ul class="recentes-list">
                    <li><i class="fas fa-user-friends icon-group"></i><a href="#">Executive Leiderschap Progra...</a></li>
                    <li><i class="fas fa-hashtag icon-topic"></i><a href="#">ggnikonkj</a></li>
                </ul>
            </div>
            
            <div class="card card-grupos">
                <a href="#">Grupos</a>
                <ul class="grupos-list">
                    <li><i class="fas fa-user-friends icon-group"></i><a href="#">ggnikonkj</a></li>
                </ul>
                <a href="#" class="ver-todo-link">Ver todo</a>
            </div>

            <div class="card card-eventos">
                <a href="#" class="eventos-link">Eventos</a>
                <i class="fas fa-plus icon-plus"></i>
                <a href="#" class="ver-mas-link">Ver más</a>
            </div>
        </aside>

        <section class="main-content-newsletters">
            
            <div class="card card-analytics">
                <span class="subscriber-count">0 nuevos suscriptores</span>
                <span class="percent-change"><i class="fas fa-caret-up"></i>0 %</span>
                <span class="time-frame">últimos 7 días</span>
                <a href="#" class="view-analytics-link">Ver análisis <i class="fas fa-arrow-right"></i></a>
            </div>

            <div class="card card-newsletter-main">
                <div class="newsletter-header">
                    <i class="fas fa-newspaper icon-newspaper"></i>
                    <span>NEWSLETTER</span>
                    <i class="fas fa-ellipsis-h icon-options"></i>
                </div>
                <div class="newsletter-body">
                    <img src="{{ $newsletter->image_path ? asset('storage/' . $newsletter->image_path) : asset('img/default_newsletter.png') }}" alt="Imagen de la newsletter {{ $newsletter->title }}"  class="newsletter-image">
                    <div class="newsletter-info">
                        <h2>{{ $newsletter->title }}</h2>
                        <p class="newsletter-description">{{ \Illuminate\Support\Str::limit($newsletter->description, 51) }}</p>
                        <div class="author-info">
                            <a href="{{ route('perfil', $newsletter->user->id) }}" class="author-link">
                                <div class="avatar-sm">{{ strtoupper(substr($newsletter->user->name, 0, 1)) }}</div>
                                <span class="author-name">Por {{ $newsletter->user->name }} {{ $newsletter->user->lastname }}</span>
                            </a>
                        </div>
                        <div class="publication-info">
                            <span class="publication-freq">
                                Publicación {{ ucfirst($newsletter->frequency) }}
                            </span>
                            <span class="subscriber-count-detail">**1 suscriptor**</span>
                        </div>
                        <div class="newsletter-actions">
                            <button class="btn btn-primary btn-edit"><i class="fas fa-pen"></i> Editar</button>
                            <button class="btn btn-secondary btn-share">Compartir</button>
                        </div>

                        
                </div>
            </div>

            <div class="card card-editions">
                <div class="edition-header">
                    <span class="edition-count">**1 edición**</span>
                    <button class="btn btn-secondary btn-create-edition">Crear edición</button>
                </div>
                <hr>
                <div class="edition-item">
                    <span class="edition-published-date">Publicado: hace 2 meses</span>
                    <i class="fas fa-ellipsis-h icon-options"></i>
                    <h4 class="edition-title">dgdgdgd</h4>
                    <span class="edition-author">MARIO MEZA CUEN</span>
                </div>
            </div>

        </section>

        <aside class="sidebar-right">
            <ul class="linkedin-legal-links">
                <li><a href="#">Acerca de</a></li>
                <li><a href="#">Accesibilidad</a></li>
                <li><a href="#">Centro de ayuda</a></li>
                <li><a href="#">Privacidad y condiciones<span class="dropdown-icon">▼</span></a></li>
                <li><a href="#">Opciones de publicidad</a></li>
                <li><a href="#">Publicidad</a></li>
                <li><a href="#">Servicios empresariales<span class="dropdown-icon">▼</span></a></li>
                <li><a href="#">Descargar la aplicación de LinkedIn</a></li>
                <li><a href="#">Más</a></li>
            </ul>

            <div class="linkedin-copyright">
                <span class="linkedin-logo-icon"></span>
                <strong>LinkedIn</strong> Corporation © 2025
            </div>
        </aside>

    </main>

    <div id="modal-overlay" class="modal-overlay hidden">
            <div class="modal-content">

                <div class="modal-header">
                    <h2>Editar detalles de la newsletter</h2>
                    <button id="close-modal-button" class="close-button">&times;</button>
                </div>

                <div class="modal-body">
                    <p class="intro-text">
                        Con las newsletters de LinkedIn podrás compartir tus puntos de vista publicando artículos con la frecuencia que elijas. Tus suscriptores recibirán una notificación y un email después de cada número. Límite de 1 newsletter por miembro. <a href="#">Más información</a>
                    </p>

                    <h3>Detalles de la newsletter</h3>

                    <form id="newsletter-form" action="{{ route('newsletters.update', $newsletter->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT') <div class="form-grid">
                            <div class="form-group">
                                <label for="newsletter-title">Título de la newsletter*</label>
                                <input type="text" name="title" id="newsletter-title" 
                                  value="{{ $newsletter->title }}" required maxlength="30">
                                <div class="warning-message">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    Cambiar el título podría confundir a los suscriptores
                                </div>
                            </div>

                            <div class="form-group form-frequency">
                                <label for="newsletter-frequency">¿Con qué frecuencia quieres publicar?*</label>
                                <select name="frequency" id="newsletter-frequency" required>
                                    <option value="diaria" {{ $newsletter->frequency == 'diaria' ? 'selected' : '' }}>Diario</option>
                                    <option value="semanal" {{ $newsletter->frequency == 'semanal' ? 'selected' : '' }}>Semanal</option>
                                    <option value="quincenal" {{ $newsletter->frequency == 'quincenal' ? 'selected' : '' }}>Quincenal</option>
                                    <option value="mensual" {{ $newsletter->frequency == 'mensual' ? 'selected' : '' }}>Mensual</option>
                                </select>
                            </div>

                            <div class="form-group full-width">
                                <label for="newsletter-description">Descripción de la newsletter*</label>
                                <input type="text" name="description" id="newsletter-description" 
                                        value="{{ $newsletter->description }}" required maxlength="118">
                                <p class="help-text">Esta descripción aparece junto al título de la newsletter</p>
                            </div>

                            <div class="image-upload">
                                <div class="image-preview-container">
                                    @if($newsletter->image_path)
                                        <img src="{{ asset('storage/' . $newsletter->image_path) }}" 
                                            alt="Previsualización" 
                                            id="image-preview"
                                            style="display:block;">
                                        <i class="fas fa-image" id="image-icon-placeholder" style="display:none;"></i>
                                    @else
                                        <img src="{{ asset('img/default_newsletter.png') }}" 
                                            alt="Previsualización" 
                                            id="image-preview"
                                            style="display:block;">
                                        <i class="fas fa-image" id="image-icon-placeholder" style="display:none;"></i>
                                    @endif
                                </div>

                                <div class="image-upload-info">
                                    <p id="image-upload-text">Añade una imagen o logotipo a tu newsletter para aumentar la interacción.</p>
                                    <p class="size-info">El tamaño recomendado es 300 x 300 píxeles.</p>
                                </div>

                                <input type="file" id="image-input" name="image" accept="image/png, image/jpeg" style="display: none;">
                                <button type="button" class="btn-upload" id="upload-button">Cargar imagen</button>
                            </div>


                        </div>
                    </form>
                </div>

                <div class="modal-footer footer-edit">
                    <button id="delete-newsletter-button" class="btn-delete">Eliminar newsletter</button>
                    <div class="action-buttons">
                        <button id="cancel-modal-button" class="btn-secondary">Cancelar</button>
                        <button class="btn-primary" id="submit-newsletter-button">Hecho</button>
                    </div>
                </div>

            </div>
        </div>

        <!-- MODAL DE CONFIRMACIÓN DE ELIMINACIÓN -->
        <div id="delete-confirmation-modal" class="modal-overlay hidden">
            <div class="confirmation-box">
                <div class="confirm-header">
                    <h2>¿Eliminar newsletter?</h2>
                    <button id="close-delete-confirmation" class="close-button">&times;</button>
                </div>

                <p class="confirm-text">
                    Esta newsletter y sus suscriptores se eliminarán de forma permanente,
                    aunque se conservarán todos los artículos. Esta acción no es reversible.
                </p>

                <div class="confirm-actions">
                    <form id="delete-form" action="{{ route('newsletters.destroy', $newsletter->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete-confirm">Eliminar</button>
                    </form>

                    <button class="btn-cancel-confirm" id="cancel-delete-confirmation">
                        Cancelar
                    </button>
                </div>
            </div>
        </div>


    
    <script>
        // Lógica para el menú desplegable del perfil
        document.getElementById('profile-btn').addEventListener('click', function() {
            document.getElementById('profile-menu').classList.toggle('show');
        });
        document.addEventListener('click', function(event) {
            const profileBtn = document.getElementById('profile-btn');
            const profileMenu = document.getElementById('profile-menu');
            if (!profileBtn.contains(event.target) && !profileMenu.contains(event.target)) {
                profileMenu.classList.remove('show');
            }
        });

        // --- Control de Carga de Imagen ---
        const uploadButton = document.getElementById('upload-button');
        const imageInput = document.getElementById('image-input');
        const imagePreview = document.getElementById('image-preview');
        const imageIconPlaceholder = document.getElementById('image-icon-placeholder');
        const imageUploadText = document.getElementById('image-upload-text');

        uploadButton.addEventListener('click', () => {
            imageInput.click();
        });

        imageInput.addEventListener('change', (event) => {
            const file = event.target.files[0];
            if (file) {
                imageUploadText.textContent = file.name;
                const reader = new FileReader();
                reader.onload = (e) => {
                    imagePreview.src = e.target.result;
                    imagePreview.style.display = 'block';
                    imageIconPlaceholder.style.display = 'none';
                };
                reader.readAsDataURL(file);
            }
        });



        document.addEventListener("DOMContentLoaded", () => {
            console.log("JS CARGADO");

            const botones = document.querySelectorAll(".btn-edit");
            console.log("Botones .btn-edit encontrados:", botones.length);

            const modal = document.getElementById("modal-overlay");
            console.log("Modal encontrado:", !!modal);
        });


document.addEventListener('DOMContentLoaded', function() {

    const editButtons = document.querySelectorAll('.btn-edit'); 
    const modalOverlay = document.getElementById('modal-overlay');

    const showModal = () => {
        modalOverlay.classList.remove('hidden');
    };

    const hideModal = () => {
        modalOverlay.classList.add('hidden');
    };

    // Activar modal desde TODOS los botones "Editar"
    editButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            showModal();
        });
    });

    // Cerrar modal
    document.getElementById('close-modal-button')?.addEventListener('click', hideModal);
    document.getElementById('cancel-modal-button')?.addEventListener('click', hideModal);
    modalOverlay?.addEventListener('click', function(e) {
        if (e.target === modalOverlay) hideModal();
    });

});

    // --- Enviar el formulario cuando se hace clic en "Hecho" ---
    document.addEventListener('DOMContentLoaded', function () {
        const submitButton = document.getElementById('submit-newsletter-button');
        const form = document.getElementById('newsletter-form');

        submitButton.addEventListener('click', function (e) {
            e.preventDefault(); // evita que cierre el modal sin enviar
            form.submit();      // envía el formulario PUT al update
        });
    });

    document.addEventListener('DOMContentLoaded', function() {

    // ----- Abrir modal de confirmación -----
    const deleteNewsletterButton = document.getElementById('delete-newsletter-button');
    const deleteConfirmationModal = document.getElementById('delete-confirmation-modal');

    const showDeleteModal = () => {
        deleteConfirmationModal.classList.remove('hidden');
    };

    const hideDeleteModal = () => {
        deleteConfirmationModal.classList.add('hidden');
    };

    deleteNewsletterButton.addEventListener('click', function(e) {
        e.preventDefault();
        showDeleteModal();
    });

    // Botones de cerrar/cancelar
    document.getElementById('close-delete-confirmation')?.addEventListener('click', hideDeleteModal);
    document.getElementById('cancel-delete-confirmation')?.addEventListener('click', hideDeleteModal);

    // Cerrar haciendo click fuera
    deleteConfirmationModal?.addEventListener('click', function(e) {
        if (e.target === deleteConfirmationModal) hideDeleteModal();
    });

});

    </script>
</body>
</html>