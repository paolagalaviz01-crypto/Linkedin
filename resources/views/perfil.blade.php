<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Perfil - LinkedIn</title>
  <link rel="stylesheet" href="css/perfil.css">

  <style>
    /* --- Estilos del modal (ventana emergente) --- */
    .modal {
      display: none;
      position: fixed;
      z-index: 1000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.5);
      justify-content: center;
      align-items: center;
    }

    .modal-content {
      background-color: #fff;
      border-radius: 12px;
      padding: 30px;
      width: 90%;
      max-width: 500px;
      text-align: left;
      box-shadow: 0 0 20px rgba(0,0,0,0.3);
      position: relative;
      animation: fadeIn 0.3s ease-in-out;
      font-family: Arial, sans-serif;
    }

    .modal-content h2 {
      color: #0a66c2;
      margin-top: 0;
    }

    .modal-content p {
      margin: 8px 0;
      line-height: 1.5;
    }

    .modal-section {
      margin-top: 15px;
      border-top: 1px solid #ddd;
      padding-top: 10px;
    }

    .close-btn {
      position: absolute;
      top: 10px;
      right: 20px;
      font-size: 28px;
      font-weight: bold;
      color: #555;
      cursor: pointer;
      transition: color 0.2s;
    }

    .close-btn:hover {
      color: #000;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Cursor al pasar por el nombre */
    .profile-text h2 {
      cursor: pointer;
      transition: color 0.3s;
    }

    .profile-text h2:hover {
      color: #0a66c2;
      text-decoration: underline;
    }
  </style>
</head>

<body>
  <header>
    <div class="logo">in</div>
    <input type="text" placeholder="Buscar">
    <nav>
      <a href="#">Inicio</a>
      <a href="#">Mi red</a>
      <a href="#">Empleos</a>
      <a href="#">Mensajes</a>
      <a href="#">Notificaciones</a>
      <a href="#">Yo</a>
    </nav>
  </header>

  <main>
    <!-- Perfil principal -->
    <section class="profile">
      <div class="banner"></div>
      <div class="profile-info">
        <div class="profile-pic">R</div>
        <div class="profile-text">
          <h2 id="nombre">RAUL FERNANDO CONTRERAS VILLAGOMEZ</h2>
          <p>Estudiante en facultad de informática culiacán</p>
          <p class="location">Culiacán Rosales, Sinaloa, México • <a href="#">Información de contacto</a></p>
          <div class="buttons">
            <button class="primary">Tengo interés en...</button>
            <button class="secondary">Añadir sección</button>
            <button class="secondary">Mejorar perfil</button>
          </div>
        </div>
      </div>
    </section>

    <!-- Panel derecho -->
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

    <!-- Sección inferior -->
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
      </div>

      <div class="box">
        <h4>Aptitudes</h4>
        <p>Informa sobre tu idoneidad para nuevas oportunidades laborales.</p>
        <button>Añadir aptitudes</button>
      </div>
    </section>
  </main>

  <!-- Modal estilo LinkedIn -->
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

  <script>
    // --- Control del modal ---
    const nombre = document.getElementById('nombre');
    const modal = document.getElementById('modalPerfil');
    const cerrar = document.getElementById('cerrarModal');

    nombre.addEventListener('click', () => {
      modal.style.display = 'flex';
    });

    cerrar.addEventListener('click', () => {
      modal.style.display = 'none';
    });

    window.addEventListener('click', (e) => {
      if (e.target === modal) modal.style.display = 'none';
    });
  </script>
</body>
</html>
