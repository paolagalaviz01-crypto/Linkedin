<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
    <title>Registro - Paso 1</title>
</head>
<body>
    <header class="header">
        <a href="/">
            <img src="{{ asset('img/Linkedin-Logo.png') }}" alt="Logo de LinkedIn" class="logoizq">
        </a>
    </header>

    <main class="main">
        <h1 class="title">Saca el máximo partido a tu vida profesional</h1>

        <div class="form-container">
            <form method="POST" action="{{ route('register.step1') }}">
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                </div>

                <div class="form-group">
  <label for="password">Contraseña</label>
  <div class="password-container">
    <input type="password" id="password" name="password" required>
    <span class="toggle-password" onclick="togglePassword()">Mostrar</span>
  </div>
  <small id="passwordHelp" style="color: red;"></small>
</div>

                <div class="checkbox-container">
                    <input type="checkbox" id="remember">
                    <label for="remember">Recordarme</label>
                </div>

                <p class="terms">
                    Al hacer clic en «Aceptar y unirse» aceptas las 
                    <a href="#">Condiciones de uso</a>, la 
                    <a href="#">Política de privacidad</a> y la 
                    <a href="#">Política de cookies</a> de LinkedIn.
                </p>

                <button type="submit" class="btn-submit">Aceptar y unirse</button>

                @if ($errors->any())
                    <div class="errors">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </form>

            <div class="bottom-text">
                ¿Ya estás en LinkedIn? <a href="/login">Iniciar sesión</a>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="footer-content">
            <img src="{{ asset('img/linkedin-small-icon.png') }}" alt="LinkedIn pequeño" class="footer-logo">
            <span>© 2025</span>
            <a href="#">Acerca de</a>
            <a href="#">Accesibilidad</a>
            <a href="#">Condiciones de uso</a>
            <a href="#">Política de privacidad</a>
            <a href="#">Política de cookies</a>
            <a href="#">Política de copyright</a>
            <a href="#">Política de marca</a>
            <a href="#">Controles de invitados</a>
            <a href="#">Pautas comunitarias</a>
            <div class="footer-lang">
                <label for="lang">Idioma</label>
                <select id="lang">
                    <option>Español (es)</option>
                    <option>English (en)</option>
                    <option>Português (pt)</option>
                    <option>Français (fr)</option>
                </select>
            </div>
        </div>
    </footer>

    <script>
        const form = document.querySelector('form');
        const passwordInput = document.getElementById('password');
        const passwordHelp = document.getElementById('passwordHelp');
        const showBtn = document.querySelector('.show-btn');

        showBtn.addEventListener('click', () => {
            const type = passwordInput.type === 'password' ? 'text' : 'password';
            passwordInput.type = type;
            showBtn.textContent = type === 'password' ? 'Mostrar' : 'Ocultar';
        });

        function hasSequentialNumbers(password) {
            for (let i = 0; i < password.length - 2; i++) {
                const seq = password.substr(i, 3);
                if (!isNaN(seq) && parseInt(seq[0]) + 1 === parseInt(seq[1]) && parseInt(seq[1]) + 1 === parseInt(seq[2])) {
                    return true;
                }
            }
            return false;
        }

        form.addEventListener('submit', (e) => {
            const password = passwordInput.value;
            const pattern = /^(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]).{6,20}$/;

            if (!pattern.test(password)) {
                e.preventDefault();
                passwordHelp.textContent = 'La contraseña debe tener 6-20 caracteres, al menos una mayúscula, un número y un carácter especial.';
                return;
            }

            if (hasSequentialNumbers(password)) {
                e.preventDefault();
                passwordHelp.textContent = 'La contraseña no puede contener secuencias como 123 o 456.';
                return;
            }

            passwordHelp.textContent = '';
        });

        function togglePassword() {
  const input = document.getElementById('password');
  const toggle = document.querySelector('.toggle-password');
  if (input.type === 'password') {
    input.type = 'text';
    toggle.textContent = 'Ocultar';
  } else {
    input.type = 'password';
    toggle.textContent = 'Mostrar';
  }
}

    </script>
</body>
</html>
