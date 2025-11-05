<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil - LinkedIn</title>
    <link rel="stylesheet" href="{{ asset('css/font_awesome_6_0_0.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/perfil.css') }}">
    

   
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
    <main>
        <div class="main-content">

            
            <section class="profile">
                <div class="banner">
                    <button class="edit-banner-btn" id="btnEditarBanner">Cambiar fondo</button>
                </div>
                <div class="profile-info">
                    <div class="profile-pic">{{ $user->profile_initial ?? '' }}</div>
                    <div class="profile-text">
                        <h2 id="nombre">{{ $user->name }}</h2>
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
                    <h4>Análisis</h4>
                    <p>0 visualizaciones del perfil | 0 impresiones de tu publicación</p>
                </div>
                <div class="box">
                    <h4>Experiencia</h4>
                    <p>Cargo laboral — Organización (2023 - actualidad)</p>
                    <button>Añadir experiencia</button>
                </div>
                <div class="box">
                    <h4>Educación</h4>
                    <p>Facultad de informática culiacán — Licenciatura (2021 - 2026)</p>
                    <button>Añadir educación</button>
                </div>
                <div class="box">
                    <h4>Aptitudes</h4>
                    <p>Informa sobre tu idoneidad para nuevas oportunidades laborales.</p>
                    <button>Añadir aptitudes</button>
                </div>
            </section>
        </div>

        <aside class="right">
            <div class="box">
                <h4>Idioma del perfil</h4>
                <p>Español</p>
            </div>
            <div class="box">
                <h4>URL y perfil público</h4>
                <p>www.linkedin.com/in/usuario</p>
            </div>
            <div class="box ad">
                <h4>See who’s hiring on LinkedIn</h4>
                <div class="img-placeholder"></div>
            </div>
            <div class="box">
                <h4>Personas que podrías conocer</h4>
                <ul>
                    <li>Andrés M. – Ingeniero de Pruebas</li>
                    <li>Jorge B. – Gerente de Sistemas</li>
                    <li>Jesús A. – Desarrollador Java | Python</li>
                </ul>
            </div>
        </aside>
    </main>

    <div id="modalPerfil" class="modal">
        <div class="modal-content">
            <span class="close-btn" id="cerrarModal">&times;</span>
            <h2>Acerca de este perfil</h2>
            <div class="modal-section">
                <p><strong>RAUL FERNANDO CONTRERAS VILLAGOMEZ</strong></p>
                <p>Miembro desde <strong>octubre de 2025</strong></p>
            </div>
            <div class="modal-section">
                <h4>Información de contacto</h4>
                <p>Actualizado hace menos de una semana</p>
            </div>
            <div class="modal-section">
                <h4>Foto del perfil</h4>
                <p>Actualizado hace menos de una semana</p>
            </div>
            <div class="modal-section">
                <h4>Verificaciones</h4>
                <p>Más información sobre cómo los miembros verifican su información.</p>
                <button style="background-color:#0a66c2;color:white;border:none;padding:10px 15px;border-radius:8px;cursor:pointer;">Verifica tu identidad gratis</button>
                <p style="font-size:14px;margin-top:8px;color:#555;">Transmite autenticidad para inspirar confianza.</p>
            </div>
        </div>
    </div>

    <div id="modalContacto" class="modal">
        <div class="modal-content" style="max-width: 400px; padding: 20px;">
            <span class="close-btn" id="cerrarContactoModal">&times;</span>
            <h2 style="font-size: 20px; color: #333; border-bottom: 1px solid #ddd; padding-bottom: 10px; margin-bottom: 15px;">
                RAUL FERNANDO CONTRERAS VILLAGOMEZ
            </h2>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <h4 style="font-size: 16px; font-weight: 600; color: #333; margin: 0;">Información de contacto</h4>
                <span id="abrirEdicionContacto" style="font-size: 18px; color: #555; cursor: pointer;">&#9998;</span>
            </div>

            <div style="margin-bottom: 15px;">
                <p style="font-size: 14px; color: #555; margin-bottom: 5px;">Tu perfil</p>
                <p style="font-weight: 600; font-size: 14px; color: #0a66c2;">linkedin.com/in/raul-fernando-contreras-villagomez</p>
            </div>

             <div style="margin-bottom: 10px;">
                <p style="font-size: 14px; color: #555; margin-bottom: 5px;">Enviar email</p>
                <p style="font-weight: 600; font-size: 14px; color: #333;">{{ $user->email }}</p> 
            </div>
            
            <div id="cumpleanosDisplay" class="hidden-if-empty" style="margin-bottom: 10px;">
                <p style="font-size: 14px; color: #555; margin-bottom: 5px;">Cumpleaños</p>
                <p id="fechaCumpleanos" style="font-weight: 600; font-size: 14px; color: #333;"></p>
            </div>

        </div>
    </div>

    <div id="modalEdicionContacto" class="modal">
        <div class="modal-content" style="max-width: 550px; padding: 0;">
            <div style="border-bottom: 1px solid #ddd; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center;">
                <h2 style="font-size: 20px; color: #333; margin: 0; color: #333;">Editar información de contacto</h2>
                <span class="close-btn" id="cerrarEdicionContactoModal" style="position: static; margin: 0; padding: 0;">&times;</span>
            </div>

            <div style="padding: 20px 30px; overflow-y: auto; max-height: 80vh;"> <form id="formEdicionContacto">
                    <div style="margin-bottom: 20px;">
                        <label for="urlPerfil" style="display: block; font-size: 14px; color: #555; margin-bottom: 5px;">URL del perfil</label>
                        <p style="font-size: 14px; color: #0a66c2; margin-top: 0;">
                            <a href="https://www.linkedin.com/in/raul-fernando-contreras-villagomez" target="_blank" style="color: #0a66c2; text-decoration: none;">https://www.linkedin.com/in/raul-fernando-contreras-villagomez</a>
                        </p>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label for="email" style="display: block; font-size: 14px; color: #555; margin-bottom: 5px;">Email</label>
                        <input type="email" id="email" value="{{ $user->email }}" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px;" readonly>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label for="telefono" style="display: block; font-size: 14px; color: #555; margin-bottom: 5px;">Número de teléfono</label>
                        <input type="text" id="telefono"value="{{ $user->phone_number ?? '' style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px;">
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label for="tipoTelefono" style="display: block; font-size: 14px; color: #555; margin-bottom: 5px;">Tipo de número de teléfono</label>
                        <select id="tipoTelefono" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; background: white;">
                            <option value="">Selecciona una opción</option>
                            <option value="Móvil">Móvil</option>
                            <option value="Casa">Casa</option>
                            <option value="Trabajo">Trabajo</option>
                        </select>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label for="direccion" style="display: block; font-size: 14px; color: #555; margin-bottom: 5px;">Dirección</label>
                        <textarea id="direccion" rows="2" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; resize: none;"></textarea>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-size: 14px; color: #555; margin-bottom: 5px;">Fecha de nacimiento</label>
                        <div style="display: flex; gap: 10px;">
                            <select id="selectMesNacimiento" style="flex: 1; padding: 8px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; background: white;">
                                <option value="">Mes</option>
                                <option value="Enero">Enero</option>
                                <option value="Febrero">Febrero</option>
                                <option value="Marzo">Marzo</option>
                                <option value="Abril">Abril</option>
                                <option value="Mayo">Mayo</option>
                                <option value="Junio">Junio</option>
                                <option value="Julio">Julio</option>
                                <option value="Agosto">Agosto</option>
                                <option value="Septiembre">Septiembre</option>
                                <option value="Octubre">Octubre</option>
                                <option value="Noviembre">Noviembre</option>
                                <option value="Diciembre">Diciembre</option>
                            </select>
                            <select id="selectDiaNacimiento" style="flex: 1; padding: 8px; border: 1px solid #ccc; border-radius: 4px; font-size: 14px; background: white;">
                                <option value="">Día</option>
                                </select>
                        </div>
                    </div>
                    
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; font-size: 14px; color: #555; margin-bottom: 5px;">Visibilidad de la fecha de nacimiento</label>
                        <div id="campoVisibilidad" class="visibility-field">
                            <span id="textoVisibilidad">Solo tú</span>
                            <span>&#9998;</span> 
                        </div>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <h4 style="font-size: 16px; margin-bottom: 5px; color: #333;">Sitio web</h4>
                        <a href="#" style="font-size: 14px; color: #0a66c2; text-decoration: none;">+ Añadir sitio web</a>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <h4 style="font-size: 16px; margin-bottom: 5px; color: #333;">Mensajería instantánea</h4>
                        <a href="#" style="font-size: 14px; color: #0a66c2; text-decoration: none;">+ Añadir opción de mensajería</a>
                    </div>
                </form>
            </div>

            <div style="border-top: 1px solid #ddd; padding: 10px 30px; text-align: right;">
                <button id="btnGuardarContacto" type="button" style="background-color:#0a66c2; color:white; border:none; padding:10px 15px; border-radius:20px; cursor:pointer; font-weight: 600;">Guardar</button>
            </div>
        </div>
    </div>

    <div id="modalVisibilidadNacimiento" class="modal">
        <div class="modal-content" style="max-width: 450px; padding: 0;">
            <div style="border-bottom: 1px solid #ddd; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center;">
                <h2 style="font-size: 20px; color: #333; margin: 0;">Visibilidad de la fecha de nacimiento</h2>
                <span class="close-btn" id="cerrarModalVisibilidadNacimiento" style="position: static; margin: 0; padding: 0;">&times;</span>
            </div>
            <div style="padding: 20px 30px;">
                <div style="margin-bottom: 15px;">
                    <label style="display: block; font-size: 14px; margin-bottom: 8px;">
                        <input type="radio" name="visibilidadNacimiento" value="Solo tú" checked>
                        Solo tú
                    </label>
                    <label style="display: block; font-size: 14px; margin-bottom: 8px;">
                        <input type="radio" name="visibilidadNacimiento" value="Tus contactos">
                        Tus contactos
                        <p style="font-size: 12px; color: #777; margin-left: 20px;">Solo los miembros de LinkedIn conectados directamente contigo.</p>
                    </label>
                    <label style="display: block; font-size: 14px; margin-bottom: 8px;">
                        <input type="radio" name="visibilidadNacimiento" value="Tu red">
                        Tu red
                        <p style="font-size: 12px; color: #777; margin-left: 20px;">Solo los miembros de LinkedIn conectados directamente contigo y tu red.</p>
                    </label>
                    <label style="display: block; font-size: 14px; margin-bottom: 8px;">
                        <input type="radio" name="visibilidadNacimiento" value="Todos los miembros de LinkedIn">
                        Todos los miembros de LinkedIn
                        <p style="font-size: 12px; color: #777; margin-left: 20px;">Incluyendo a personas que han optado por ver los perfiles de toda su red.</p>
                    </label>
                </div>
            </div>
            <div style="border-top: 1px solid #ddd; padding: 10px 30px; text-align: right;">
                <button id="btnSeleccionarVisibilidad" type="button" style="background-color:#0a66c2; color:white; border:none; padding:10px 15px; border-radius:20px; cursor:pointer; font-weight: 600;">Seleccionar</button>
            </div>
        </div>
    </div>

    <div id="modalEditarBanner" class="modal">
        <div class="modal-content" style="max-width: 550px; padding: 0;">
            <div class="modal-header">
                <h2 style="font-size: 20px; color: #333; margin: 0;">Añadir una imagen de portada</h2>
                <span class="close-btn" id="cerrarModalBanner" style="position: static; margin: 0; padding: 0;">&times;</span>
            </div>
            <div class="modal-body">
                <div class="upload-section">
                    <h3>Cargar una foto</h3>
                    <p>Muestra tu personalidad, intereses, trabajo o momentos con tu equipo</p>
                    <label for="inputBannerFile" class="custom-file-upload">
                        <button type="button">Cargar foto</button>
                    </label>
                    <input type="file" id="inputBannerFile" accept="image/*" style="display: none;">
                </div>

                <div class="image-selection-section">
                    <h3>Elegir imagen</h3>
                    <p style="font-size: 14px; color: #555; margin-bottom: 15px;">Con la tecnología de <a href="#">Lummi.ai</a></p>
                    <div class="image-selection-grid" id="imageSelectionGrid">
                       </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <div class="help-text">
                    Una imagen de portada te ayudará a destacar. <a href="#">Más información</a>
                </div>
                <button id="btnGuardarBanner" type="button" style="background-color:#0a66c2; color:white; border:none; padding:10px 15px; border-radius:20px; cursor:pointer; font-weight: 600; opacity: 0.5;" disabled>Guardar</button>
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
        // --- Referencias a los Modales principales ---
        const nombre = document.getElementById('nombre');
        const modalPerfil = document.getElementById('modalPerfil');
        const cerrarPerfil = document.getElementById('cerrarModal');

        const mostrarContacto = document.getElementById('mostrarContacto');
        const modalContacto = document.getElementById('modalContacto');
        const cerrarContacto = document.getElementById('cerrarContactoModal');
        const abrirEdicion = document.getElementById('abrirEdicionContacto');
        
        const modalEdicion = document.getElementById('modalEdicionContacto');
        const cerrarEdicion = document.getElementById('cerrarEdicionContactoModal');
        
        // --- Elementos de Fecha de Nacimiento ---
        const selectMesNacimiento = document.getElementById('selectMesNacimiento');
        const selectDiaNacimiento = document.getElementById('selectDiaNacimiento');
        const cumpleanosDisplay = document.getElementById('cumpleanosDisplay');
        const fechaCumpleanos = document.getElementById('fechaCumpleanos');

        // --- Elementos para la funcionalidad de Guardar Contacto ---
        const btnGuardarContacto = document.getElementById('btnGuardarContacto');
        const notificacionGuardado = document.getElementById('notificacionGuardado');

        // --- Elementos para el Modal de Visibilidad de Fecha de Nacimiento ---
        const campoVisibilidad = document.getElementById('campoVisibilidad');
        const textoVisibilidad = document.getElementById('textoVisibilidad');
        const modalVisibilidadNacimiento = document.getElementById('modalVisibilidadNacimiento');
        const cerrarModalVisibilidadNacimiento = document.getElementById('cerrarModalVisibilidadNacimiento');
        const btnSeleccionarVisibilidad = document.getElementById('btnSeleccionarVisibilidad');
        const radioButtonsVisibilidad = document.querySelectorAll('#modalVisibilidadNacimiento input[name="visibilidadNacimiento"]');

        // --- Elementos para la Edición del Banner (NUEVOS Y ACTUALIZADOS) ---
        const btnEditarBanner = document.getElementById('btnEditarBanner');
        const modalEditarBanner = document.getElementById('modalEditarBanner');
        const cerrarModalBanner = document.getElementById('cerrarModalBanner');
        const inputBannerFile = document.getElementById('inputBannerFile');
        const btnGuardarBanner = document.getElementById('btnGuardarBanner');
        const bannerDiv = document.querySelector('.banner'); // Referencia al div del fondo
        const imageSelectionGrid = document.getElementById('imageSelectionGrid');
        const imageOptions = document.querySelectorAll('.image-option');

        let selectedImageURL = null; // Para almacenar la URL de la imagen seleccionada de la cuadrícula


        // Variable para almacenar la opción de visibilidad seleccionada
        let visibilidadSeleccionada = "Solo tú"; 


        // --- 1. Control del modal "Acerca de este perfil" ---
        nombre.addEventListener('click', () => modalPerfil.style.display = 'flex');
        cerrarPerfil.addEventListener('click', () => modalPerfil.style.display = 'none');


        // --- 2. Control del modal "Información de contacto" ---
        mostrarContacto.addEventListener('click', (e) => {
            e.preventDefault(); 
            actualizarCumpleanosEnContacto();
            modalContacto.style.display = 'flex';
        });
        cerrarContacto.addEventListener('click', () => modalContacto.style.display = 'none');
        
        
        // --- 3. Control del modal "Editar información de contacto" ---
        abrirEdicion.addEventListener('click', () => {
            modalContacto.style.display = 'none';
            modalEdicion.style.display = 'flex';
            textoVisibilidad.textContent = visibilidadSeleccionada;
        });
        cerrarEdicion.addEventListener('click', () => modalEdicion.style.display = 'none');

        // --- 4. Control del Modal de Visibilidad de Fecha de Nacimiento ---
        campoVisibilidad.addEventListener('click', () => {
            modalVisibilidadNacimiento.style.display = 'flex';
            radioButtonsVisibilidad.forEach(radio => {
                if (radio.value === visibilidadSeleccionada) {
                    radio.checked = true;
                } else {
                    radio.checked = false;
                }
            });
        });
        cerrarModalVisibilidadNacimiento.addEventListener('click', () => {
            modalVisibilidadNacimiento.style.display = 'none';
        });

        btnSeleccionarVisibilidad.addEventListener('click', () => {
            let selectedValue = '';
            radioButtonsVisibilidad.forEach(radio => {
                if (radio.checked) {
                    selectedValue = radio.value;
                }
            });
            visibilidadSeleccionada = selectedValue;
            textoVisibilidad.textContent = selectedValue; 
            modalVisibilidadNacimiento.style.display = 'none';
        });


        // --- 5. Funcionalidad de Guardar Contacto y Notificación ---
        btnGuardarContacto.addEventListener('click', () => {
            actualizarCumpleanosEnContacto(); 
            
            modalEdicion.style.display = 'none';
            notificacionGuardado.textContent = 'Se ha guardado';
            notificacionGuardado.style.display = 'block';

            setTimeout(() => {
                notificacionGuardado.style.display = 'none';
            }, 3000);
        });
        
        // --- 6. Función para actualizar el cumpleaños en el modal de contacto ---
        function actualizarCumpleanosEnContacto() {
            const dia = selectDiaNacimiento.value;
            const mes = selectMesNacimiento.value;

            if (dia && mes) {
                fechaCumpleanos.textContent = `${dia} de ${mes}`;
                cumpleanosDisplay.classList.remove('hidden-if-empty');
                cumpleanosDisplay.style.display = 'block'; 
            } else {
                fechaCumpleanos.textContent = '';
                cumpleanosDisplay.classList.add('hidden-if-empty');
                cumpleanosDisplay.style.display = 'none';
            }
        }

        // --- 7. Funcionalidad de Edición de Banner (ACTUALIZADA) ---
        function updateGuardarBannerButtonState() {
            if (inputBannerFile.files.length > 0 || selectedImageURL) {
                btnGuardarBanner.disabled = false;
                btnGuardarBanner.style.opacity = 1;
            } else {
                btnGuardarBanner.disabled = true;
                btnGuardarBanner.style.opacity = 0.5;
            }
        }

        btnEditarBanner.addEventListener('click', () => {
            modalEditarBanner.style.display = 'flex';
            // Restablecer el estado del botón al abrir el modal
            inputBannerFile.value = ''; // Limpiar el input de archivo
            selectedImageURL = null; // Limpiar la selección de imagen
            imageOptions.forEach(option => option.classList.remove('selected')); // Desmarcar todas
            updateGuardarBannerButtonState();
        });

        cerrarModalBanner.addEventListener('click', () => {
            modalEditarBanner.style.display = 'none';
        });

        // Cuando se selecciona un archivo para subir
        inputBannerFile.addEventListener('change', () => {
            // Desmarcar cualquier imagen predefinida seleccionada
            imageOptions.forEach(option => option.classList.remove('selected'));
            selectedImageURL = null; 
            updateGuardarBannerButtonState();
        });

        // Cuando se selecciona una imagen predefinida
        imageOptions.forEach(option => {
            option.addEventListener('click', () => {
                // Desmarcar todas las opciones primero
                imageOptions.forEach(opt => opt.classList.remove('selected'));
                // Marcar la opción seleccionada
                option.classList.add('selected');
                selectedImageURL = option.dataset.imageUrl;
                inputBannerFile.value = ''; // Limpiar el input de archivo si se selecciona una imagen predefinida
                updateGuardarBannerButtonState();
            });
        });

        btnGuardarBanner.addEventListener('click', () => {
            if (inputBannerFile.files.length > 0) {
                const file = inputBannerFile.files[0];
                const reader = new FileReader();

                reader.onload = function(event) {
                    bannerDiv.style.backgroundImage = `url('${event.target.result}')`;
                };
                reader.readAsDataURL(file);

            } else if (selectedImageURL) {
                bannerDiv.style.backgroundImage = `url('${selectedImageURL}')`;
            }

            modalEditarBanner.style.display = 'none';
            notificacionGuardado.textContent = 'Fondo actualizado'; 
            notificacionGuardado.style.display = 'block';

            setTimeout(() => {
                notificacionGuardado.style.display = 'none';
                notificacionGuardado.textContent = 'Se ha guardado'; 
            }, 3000);
        });

        // --- 8. Cierre al hacer clic fuera (para todos los modales) ---
        window.addEventListener('click', (e) => { 
            if (e.target === modalPerfil) modalPerfil.style.display = 'none';
            if (e.target === modalContacto) modalContacto.style.display = 'none';
            if (e.target === modalEdicion) modalEdicion.style.display = 'none';
            if (e.target === modalVisibilidadNacimiento) modalVisibilidadNacimiento.style.display = 'none';
            if (e.target === modalEditarBanner) modalEditarBanner.style.display = 'none'; 
        });

        // --- 9. Carrusel ---
        const carousel = document.getElementById('carousel');
        const next = document.getElementById('next');
        const prev = document.getElementById('prev');
        let index = 0; 

        next.addEventListener('click', () => {
            const cardCount = carousel.children.length; 
            const visibleCards = 2; 
            const maxIndex = Math.max(0, cardCount - visibleCards); 
            
            index = Math.min(index + 1, maxIndex); 
            carousel.style.transform = `translateX(-${index * (100 / visibleCards + 1.5)}%)`; 
        });

        prev.addEventListener('click', () => {
            index = Math.max(index - 1, 0);
            const visibleCards = 2; 
            carousel.style.transform = `translateX(-${index * (100 / visibleCards + 1.5)}%)`;
        });
        
        
        // --- 10. FUNCIÓN DE GENERACIÓN DE DÍAS ---
        function generarOpcionesDia() {
            const select = document.getElementById('selectDiaNacimiento');
            for (let i = 1; i <= 31; i++) {
                const option = document.createElement('option');
                
                option.value = i;
                option.textContent = i;
                select.appendChild(option);
            }
        }

        // Llama a la función al cargar la página para poblar el select
        generarOpcionesDia();





    </script>
</body>
</html>