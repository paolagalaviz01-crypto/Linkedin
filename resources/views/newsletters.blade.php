<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Newsletters - LinkedIn</title>
    <!-- 1. Enlace a Font Awesome para los iconos -->
     <link rel="stylesheet" href="{{ asset('css/font_awesome_6_0_0.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/newsletters.css') }}">
    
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

    <!-- Contenedor de los botones -->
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
<body>
    
    <main class="container">
        <section class="newsletters-section">
            <h2>Newsletters</h2>
            @php
                $maxReached = $newsletters->count() >= 5;
            @endphp
            <button 
                class="create-button {{ $maxReached ? 'disabled-btn' : '' }}" 
                id="open-modal-button"
                data-disabled="{{ $maxReached ? 'true' : 'false' }}"
            >


                Crear newsletter +
            </button>
            
            
            <div id="newsletter-list">
                @if ($newsletters->isEmpty())
                    <div class="empty-state">
                        <div class="illustration-container">
                            <img src="{{ asset('img/NewEmpty.png') }}" alt="Ilustración de newsletter">
                        </div>
                        <h3>No hay newsletters</h3>
                        <p>Parece que no te has suscrito a ninguna newsletter.</p>
                    </div>
                @else
                    @foreach ($newsletters as $newsletter)
                        <div class="newsletter-post-item">
                            <img src="{{ $newsletter->image_path ? asset('storage/' . $newsletter->image_path) : asset('img/default_newsletter.png') }}" alt="">
                            <div class="newsletter-post-item-text">
                                <h4>
                                    <a href="{{ route('newsletters.show', $newsletter) }}">{{ $newsletter->title }}</a>
                                </h4>
                                <p>{{ $newsletter->description }}</p>
                            </div>
                        </div>
                    @endforeach
                @endif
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



        <div id="limit-alert" class="limit-alert hidden">
            Ya has superado el máximo de newsletters activas.
        </div>

    </main>
    
    <!-- 4. HTML del Modal (MODIFICADO) -->
    
    <div id="modal-overlay" class="modal-overlay hidden">
        <div class="modal-content">
            
            <div class="modal-header">
                <h2>Crear una newsletter</h2>
                <button id="close-modal-button" class="close-button">&times;</button>
            </div>
            
            <div class="modal-body">
                <p>Con las newsletters de LinkedIn podrás compartir tus puntos de vista publicando artículos con la frecuencia que elijas. Tus suscriptores recibirán una notificación y un email después de cada número. Límite de 5 newsletters por miembro. <a href="#">Más información</a></p>
                
                <h3>Detalles de la newsletter</h3>
                
                <!-- AÑADIDO: id al formulario para validación -->
                <form id="newsletter-form" action="{{ route('newsletters.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="newsletter-title">Título de la newsletter*</label>
                            <input type="text" name="title" id="newsletter-title" placeholder="Añade un título a la newsletter" required maxlength="30">
                        </div>

                        <div class="form-group">
                            <label for="newsletter-frequency">¿Con qué frecuencia quieres publicar?*</label>
                            <select name="frequency" id="newsletter-frequency" required>
                                <option value="" disabled selected>Selecciona una opción</option>
                                <option value="diaria">Diaria</option>
                                <option value="semanal">Semanal</option>
                                <option value="quincenal">Quincenal</option>
                                <option value="mensual">Mensual</option>
                            </select>
                        </div>

                        <div class="form-group full-width">
                            <label for="newsletter-description">Descripción de la newsletter*</label>
                            <textarea name="description" id="newsletter-description" placeholder="Añade una descripción a tu newsletter" required maxlength="118"></textarea>
                        </div>

                        <div class="image-upload">
                            <div class="image-preview-container">
                                <i class="fas fa-image" id="image-icon-placeholder"></i>
                                <img src="" alt="Previsualización" id="image-preview" style="display: none;">
                            </div>
                            <div class="image-upload-info">
                                <p id="image-upload-text">Añade una imagen o logotipo a tu newsletter para aumentar la interacción.</p>
                                <p class="size-info">El tamaño recomendado es 300 x 300 píxeles.</p>
                            </div>
                            <input type="file" id="image-input" name="image" accept="image/png, image/jpeg" style="display: none;">
                            <button type="button" class="btn-upload" id="upload-button">Cargar imagen</button>
                        </div>
                    </div>
                    @if ($errors->has('limit'))
                    <div class="alert alert-danger">
                        {{ $errors->first('limit') }}
                    </div>
                    @endif
                </form>
            </div>
            
            <div class="modal-footer">
                <button id="cancel-modal-button" class="btn-secondary">Cancelar</button>
                <!-- AÑADIDO: id y 'disabled' por defecto -->
                <button class="btn-primary" id="submit-newsletter-button" disabled>Hecho</button>
            </div>
            
        </div>
    </div>
    
    <!-- 5. JavaScript (MODIFICADO) -->
    <script>
        // --- Control del Modal ---
        const openModalButton = document.getElementById('open-modal-button');
        const modalOverlay = document.getElementById('modal-overlay');
        const closeModalButton = document.getElementById('close-modal-button');
        const cancelModalButton = document.getElementById('cancel-modal-button');

        const showModal = () => {
            modalOverlay.classList.remove('hidden');
        };
        const hideModal = () => {
            modalOverlay.classList.add('hidden');
        };

        
        closeModalButton.addEventListener('click', hideModal);
        cancelModalButton.addEventListener('click', hideModal);
        modalOverlay.addEventListener('click', (event) => {
            if (event.target === modalOverlay) {
                hideModal();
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

        // --- Lógica de Validación y Envío del Formulario ---
        const newsletterForm = document.getElementById('newsletter-form');
        const submitNewsletterButton = document.getElementById('submit-newsletter-button');
        const newsletterTitleInput = document.getElementById('newsletter-title');
        const newsletterDescriptionInput = document.getElementById('newsletter-description');
        const newsletterFrequencyInput = document.getElementById('newsletter-frequency');

        // Validación de los campos
        const validateForm = () => {
            const titleValid = newsletterTitleInput.value.trim() !== '';
            const descriptionValid = newsletterDescriptionInput.value.trim() !== '';
            const frequencyValid = newsletterFrequencyInput.value !== '';

            if (titleValid && descriptionValid && frequencyValid) {
                submitNewsletterButton.disabled = false;
            } else {
                submitNewsletterButton.disabled = true;
            }
        };

        // Escuchar cambios para validar
        newsletterTitleInput.addEventListener('input', validateForm);
        newsletterDescriptionInput.addEventListener('input', validateForm);
        newsletterFrequencyInput.addEventListener('change', validateForm);

        // Resetear formulario al cerrar/cancelar
        const resetModalForm = () => {
            newsletterTitleInput.value = '';
            newsletterDescriptionInput.value = '';
            newsletterFrequencyInput.selectedIndex = 0;

            imagePreview.src = '';
            imagePreview.style.display = 'none';
            imageIconPlaceholder.style.display = 'block';
            imageUploadText.textContent = 'Añade una imagen o logotipo a tu newsletter para aumentar la interacción.';
            imageInput.value = null;

            validateForm(); // Desactiva el botón "Hecho"
        };

        closeModalButton.addEventListener('click', resetModalForm);
        cancelModalButton.addEventListener('click', resetModalForm);

        // Enviar el formulario real al servidor (Laravel)
        submitNewsletterButton.addEventListener('click', () => {
            if (!submitNewsletterButton.disabled) {
                newsletterForm.submit();
            }
        });


       document.addEventListener("DOMContentLoaded", () => {

    const btn = document.getElementById("open-modal-button");
    const toast = document.getElementById("linkedin-toast");
    const modalOverlay = document.getElementById("modal-overlay");

    btn.addEventListener("click", (e) => {

        const limitReached = btn.dataset.disabled === "true";

        if (limitReached) {
            e.preventDefault();
            e.stopPropagation(); // ← ESTE DETIENE EL OTRO EVENTO

            // Mostrar aviso tipo LinkedIn
            toast.classList.remove("hidden");
            setTimeout(() => toast.classList.add("show"), 10);

            setTimeout(() => {
                toast.classList.remove("show");
                setTimeout(() => toast.classList.add("hidden"), 250);
            }, 3000);

            return; // ← IMPORTANTÍSIMO
        }

        // Si NO hay límite → abrir modal
        modalOverlay.classList.remove("hidden");

    });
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


});

    </script>

        <div id="linkedin-toast" class="linkedin-toast hidden">
            <div class="toast-icon">!</div>
            <div class="toast-message">Ya has superado el máximo de newsletters activas.</div>
        
        </div>
</body>
</html>

