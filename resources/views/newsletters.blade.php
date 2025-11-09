<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Newsletters - LinkedIn</title>
    <!-- 1. Enlace a Font Awesome para los iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <!-- 2. Todo tu CSS está ahora aquí adentro -->
    <style>
        :root {
            --linkedin-blue: #0a66c2;
            --linkedin-text-primary: #191919;
            --linkedin-text-secondary: rgba(0, 0, 0, 0.6);
            --linkedin-text-faded: rgba(0, 0, 0, 0.45);
            --linkedin-bg-gray: #f3f2ef;
            --linkedin-bg-white: #fff;
            --linkedin-border-color: #e6e6e6;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--linkedin-bg-gray);
            margin: 0;
            padding: 0;
            -webkit-font-smoothing: antialiased;
        }

      



        .container {
            max-width: 552px;
            margin: 24px auto;
            padding: 0 12px;
        }

        .newsletters-section {
            background-color: var(--linkedin-bg-white);
            border-radius: 8px;
            padding: 16px;
            box-shadow: 0 0 0 1px rgba(0,0,0,.08), 0 2px 3px rgba(0,0,0,.05);
        }

        .newsletters-section h2 {
            font-size: 18px;
            font-weight: 600;
            color: var(--linkedin-text-primary);
            margin: 0 0 16px 0;
            display: inline-block;
        }

        .create-button {
            float: right;
            background-color: transparent;
            color: var(--linkedin-blue);
            border: 1px solid var(--linkedin-blue);
            padding: 6px 16px;
            border-radius: 20px;
            font-weight: 600;
            cursor: pointer;
            font-size: 15px;
            transition: background-color 0.2s, box-shadow 0.2s;
        }
        
        .create-button:hover {
            background-color: rgba(10, 102, 194, 0.1);
            box-shadow: inset 0 0 0 1px var(--linkedin-blue);
        }

        .empty-state {
            text-align: center;
            padding: 40px 0;
            clear: both;
        }

        .illustration {
            width: 300px;
            height: 225px;
            margin: 0 auto 24px;
        }

        .empty-state h3 {
            font-size: 20px;
            font-weight: 600;
            color: var(--linkedin-text-primary);
            margin-bottom: 8px;
        }

        .empty-state p {
            color: var(--linkedin-text-secondary);
            margin: 0;
            line-height: 1.5;
            font-size: 14px;
        }

        /* --- INICIO: ESTILOS DE POST DE NEWSLETTER --- */
        #newsletter-list {
            display: none; /* Oculto por defecto */
            clear: both;
            padding-top: 16px;
        }
        
        .newsletter-post-item {
            display: flex;
            align-items: center;
            padding: 16px 0;
            border-top: 1px solid var(--linkedin-border-color);
        }
        
        .newsletter-post-item:first-child {
             border-top: none;
             padding-top: 0;
        }

        .newsletter-post-item img {
            width: 60px;
            height: 60px;
            border-radius: 4px;
            object-fit: cover;
            margin-right: 12px;
            background-color: var(--linkedin-bg-gray); /* Fondo para placeholders */
        }
        
        .newsletter-post-item-text h4 {
            margin: 0 0 4px 0;
            font-size: 16px;
            font-weight: 600;
            color: var(--linkedin-text-primary);
        }
        
        .newsletter-post-item-text p {
            margin: 0;
            font-size: 14px;
            color: var(--linkedin-text-secondary);
        }

        /* --- FIN: ESTILOS DE POST DE NEWSLETTER --- */


        /* --- INICIO: ESTILOS DEL MODAL --- */

        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.75);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 200;
            padding: 20px;
            box-sizing: border-box;
        }
        
        .modal-overlay.hidden {
            display: none;
        }

        .modal-content {
            background: var(--linkedin-bg-white);
            border-radius: 8px;
            width: 100%;
            max-width: 744px;
            max-height: 90vh;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 24px;
            border-bottom: 1px solid var(--linkedin-border-color);
        }

        

        .close-button {
            background: none;
            border: none;
            font-size: 28px;
            color: var(--linkedin-text-secondary);
            cursor: pointer;
            padding: 0;
            line-height: 1;
        }
        
        .close-button:hover {
            color: var(--linkedin-text-primary);
        }

        .modal-body {
            padding: 24px;
            line-height: 1.5;
            color: var(--linkedin-text-primary);
        }
        
        .modal-body p {
            font-size: 14px;
            color: var(--linkedin-text-secondary);
            margin-top: 0;
        }
        
        .modal-body p a {
            color: var(--linkedin-blue);
            text-decoration: none;
            font-weight: 600;
        }
        
        .modal-body h3 {
            font-size: 16px;
            font-weight: 600;
            margin-top: 24px;
            margin-bottom: 16px;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 16px;
        }
        
        @media (min-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr 1fr;
            }
        }
        
        .form-group {
            display: flex;
            flex-direction: column;
        }
        
        .form-group label {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 4px;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 14px;
            background-color: var(--linkedin-bg-white);
        }
        
        /* AÑADIDO: Estilo para campos inválidos */
        .form-group input:invalid,
        .form-group textarea:invalid {
            border-color: red;
        }
        
        .form-group textarea {
            min-height: 80px;
            resize: vertical;
        }
        
        .form-group.full-width {
            grid-column: 1 / -1;
        }
        
        .form-group select {
            color: var(--linkedin-text-secondary);
        }

        .image-upload {
            grid-column: 1 / -1;
            display: flex;
            align-items: center;
            background: var(--linkedin-bg-gray);
            padding: 16px;
            border-radius: 8px;
        }
        
        .image-preview-container {
            width: 60px;
            height: 60px;
            background-color: #e0e0e0;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            color: #888;
            margin-right: 16px;
            flex-shrink: 0;
        }
        
        .image-preview-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 4px;
        }
        
        .image-upload-info {
            flex-grow: 1;
            overflow: hidden;
        }
        
        .image-upload-info p {
            font-size: 14px;
            margin: 0;
            color: var(--linkedin-text-primary);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .image-upload-info .size-info {
            font-size: 12px;
            color: var(--linkedin-text-secondary);
        }
        
        .btn-upload {
            margin-left: auto;
            background-color: var(--linkedin-bg-white);
            color: var(--linkedin-blue);
            border: 1px solid var(--linkedin-blue);
            border-radius: 20px;
            padding: 6px 16px;
            font-weight: 600;
            cursor: pointer;
            flex-shrink: 0;
        }

        .info-section {
            grid-column: 1 / -1;
            margin-top: 16px;
        }
        
        .info-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 20px;
        }
        
        .info-icon {
            font-size: 24px;
            color: var(--linkedin-text-secondary);
            margin-right: 16px;
            min-width: 24px;
            text-align: center;
        }
        
        .info-text h4 {
            margin: 0 0 4px 0;
            font-size: 15px;
            font-weight: 600;
        }
        
        .info-text p {
            margin: 0;
            font-size: 14px;
        }

        .modal-footer {
            padding: 12px 24px;
            border-top: 1px solid var(--linkedin-border-color);
            text-align: right;
            background-color: #f9f9f9;
            border-bottom-left-radius: 8px;
            border-bottom-right-radius: 8px;
        }
        
        .btn-secondary {
            background: transparent;
            color: var(--linkedin-text-secondary);
            border: 1px solid var(--linkedin-text-secondary);
            border-radius: 20px;
            padding: 6px 16px;
            font-weight: 600;
            cursor: pointer;
            margin-right: 8px;
        }
        
        .btn-secondary:hover {
            background-color: rgba(0,0,0,0.05);
        }
        
        .btn-primary {
            background: var(--linkedin-blue);
            color: var(--linkedin-bg-white);
            border: none;
            border-radius: 20px;
            padding: 6px 16px;
            font-weight: 600;
            cursor: pointer;
        }
        
        .btn-primary:hover {
            background-color: #004182;
        }
        
        .btn-primary:disabled { /* AÑADIDO */
            background-color: #ccc;
            cursor: not-allowed;
        }


        /* --- FIN: ESTILOS DEL MODAL --- */

    </style>
</head>
<body>
    


    <main class="container">
        <section class="newsletters-section">
            <h2>Newsletters</h2>
            <button class="create-button" id="open-modal-button">Crear newsletter +</button>
            
            <!-- Contenedor para el estado vacío (AHORA CON ID) -->
            <div class="empty-state" id="empty-state">
                <img src="https://placehold.co/300x225/F3F2EF/66757F?text=Ilustraci%C3%B3n" alt="Ilustración de sillas vacías" class="illustration">
                <h3>No hay newsletters</h3>
                <p>Parece que no te has suscrito a ninguna</p>
                <p>newsletter.</p>
            </div>
            
            <!-- Contenedor para las newsletters publicadas (AÑADIDO) -->
            <div id="newsletter-list">
                <!-- Las newsletters creadas se añadirán aquí -->
            </div>
            
        </section>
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
                <form id="newsletter-form">
                    <input type="file" id="image-input" accept="image/png, image/jpeg" style="display: none;">

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="newsletter-title">Título de la newsletter*</label>
                            <!-- AÑADIDO: 'required' para validación -->
                            <input type="text" id="newsletter-title" placeholder="Añade un título a la newsletter" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="newsletter-frequency">¿Con qué frecuencia quieres publicar?*</label>
                            <select id="newsletter-frequency" required>
                                <option value="" disabled selected>Selecciona una opción</option>
                                <option value="diaria">Diaria</option>
                                <option value="semanal">Semanal</option>
                                <option value="quincenal">Quincenal</option>
                                <option value="mensual">Mensual</option>
                            </select>
                        </div>
                        
                        <div class="form-group full-width">
                            <label for="newsletter-description">Descripción de la newsletter*</label>
                            <!-- AÑADIDO: 'required' para validación -->
                            <textarea id="newsletter-description" placeholder="Añade una descripción a tu newsletter" required></textarea>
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
                            <button type="button" class="btn-upload" id="upload-button">Cargar imagen</button>
                        </div>
                        
                        <div class="info-section">
                            <!-- ... (info-items sin cambios) ... -->
                             <div class="info-item">
                                <i class="info-icon fas fa-envelope"></i>
                                <div class="info-text">
                                    <h4>Se invitará a tus contactos y seguidores a suscribirse</h4>
                                    <p>Avisaremos a tu red cuando publiques el primer número de tu newsletter e invitaremos a nuevos seguidores a suscribirse.</p>
                                </div>
                            </div>
                            <div class="info-item">
                                <i class="info-icon fas fa-check-circle"></i>
                                <div class="info-text">
                                    <h4>Te suscribiremos a tu newsletter</h4>
                                    <p>Te enviaremos una copia de la notificación y el email que reciben tus suscriptores.</p>
                                </div>
                            </div>
                            <div class="info-item">
                                <i class="info-icon fas fa-award"></i>
                                <div class="info-text">
                                    <h4>La newsletter se incluirá en tu perfil.</h4>
                                    <p>Añadiremos tu newsletter a la sección «Destacados» de tu perfil cuando publiques el primer artículo. Si lo prefieres, puedes quitarla en cualquier momento. <a href="#">Más información</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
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

        openModalButton.addEventListener('click', showModal);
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
        
        // --- NUEVO: Lógica de Publicación y Validación ---
        
        const newsletterForm = document.getElementById('newsletter-form');
        const submitNewsletterButton = document.getElementById('submit-newsletter-button');
        const emptyState = document.getElementById('empty-state');
        const newsletterList = document.getElementById('newsletter-list');
        
        const newsletterTitleInput = document.getElementById('newsletter-title');
        const newsletterDescriptionInput = document.getElementById('newsletter-description');
        const newsletterFrequencyInput = document.getElementById('newsletter-frequency');

        // Función para validar el formulario y activar/desactivar el botón "Hecho"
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

        // Añadir listeners de validación a los campos
        newsletterTitleInput.addEventListener('input', validateForm);
        newsletterDescriptionInput.addEventListener('input', validateForm);
        newsletterFrequencyInput.addEventListener('change', validateForm);

        // Función para resetear el formulario del modal
        const resetModalForm = () => {
            newsletterTitleInput.value = '';
            newsletterDescriptionInput.value = '';
            newsletterFrequencyInput.selectedIndex = 0; // Resetea el <select>
            
            imagePreview.src = '';
            imagePreview.style.display = 'none';
            imageIconPlaceholder.style.display = 'block';
            imageUploadText.textContent = 'Añade una imagen o logotipo a tu newsletter para aumentar la interacción.';
            imageInput.value = null; // Limpia el input de archivo
            
            validateForm(); // Desactiva el botón "Hecho"
        };

        // Función para "Publicar" la newsletter
        const postNewsletter = () => {
            // 1. Obtener valores
            const title = newsletterTitleInput.value;
            const description = newsletterDescriptionInput.value;
            const imgSrc = (imagePreview.src && imagePreview.style.display === 'block') 
                            ? imagePreview.src 
                            : 'https://placehold.co/60x60/F3F2EF/888?text=NL'; // Placeholder si no hay imagen

            // 2. Ocultar estado vacío y mostrar lista
            emptyState.style.display = 'none';
            newsletterList.style.display = 'block';
            
            // 3. Crear el nuevo elemento de la newsletter
            const postItem = document.createElement('div');
            postItem.className = 'newsletter-post-item';
            
            const postImage = document.createElement('img');
            postImage.src = imgSrc;
            postImage.alt = "Imagen de newsletter";
            
            const postText = document.createElement('div');
            postText.className = 'newsletter-post-item-text';
            
            const postTitle = document.createElement('h4');
            postTitle.textContent = title;
            
            const postDescription = document.createElement('p');
            postDescription.textContent = description;
            
            postText.appendChild(postTitle);
            postText.appendChild(postDescription);
            
            postItem.appendChild(postImage);
            postItem.appendChild(postText);
            
            // 4. Añadir el nuevo post al INICIO de la lista
            newsletterList.prepend(postItem);
            
            // 5. Ocultar el modal y resetear el formulario
            hideModal();
            resetModalForm();
        };

        // Asignar el evento al botón "Hecho"
        submitNewsletterButton.addEventListener('click', postNewsletter);
        
        // También llama a resetModalForm cuando se cancela o cierra
        closeModalButton.addEventListener('click', resetModalForm);
        cancelModalButton.addEventListener('click', resetModalForm);

    </script>

</body>
</html>

