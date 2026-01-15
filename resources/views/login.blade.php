<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LinkedIn Login</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>

<header class="header">
    <a href="/">
        <img src="{{ asset('img/Linkedin-Logo.png') }}" alt="Logo de LinkedIn" class="logoizq">
    </a>
</header>

<div class="container">

    <div class="login-box">
        <form action="{{ route('login.post') }}" method="POST" class="login-form">
            @csrf

            <h2>Iniciar sesión</h2>
            <p class="small">Mantente al día con tus conexiones profesionales</p>

            @if ($errors->any())
                <p class="error">{{ $errors->first() }}</p>
            @endif

            <input type="text" name="email" placeholder="Email o teléfono" required>

            <div class="password-container">
                <input type="password" id="password" name="password" placeholder="Contraseña" required>
                <span class="show-password" onclick="togglePassword()">Mostrar</span>
            </div>

            <a href="#" class="forgot-password">¿Has olvidado tu contraseña?</a>

            <label class="keep-signed-in">
                <input type="checkbox" checked>
                Mantener la sesión iniciada
            </label>

            <button type="submit" class="login-submit">Iniciar sesión</button>
        </form>
    </div>

    <p class="signup-text">
        ¿Estás empezando a usar LinkedIn?
        <a href="{{ route('register.step1') }}">Unirse ahora</a>
    </p>

    <footer>
        <p>
            LinkedIn © 2025 ·
            <a href="#">Condiciones de uso</a> ·
            <a href="#">Política de privacidad</a> ·
            <a href="#">Pautas comunitarias</a> ·
            <a href="#">Política de cookies</a> ·
            <a href="#">Política de copyright</a> ·
            <a href="#">Enviar comentarios</a> ·
            <a href="#">Idioma ▼</a>
        </p>
    </footer>
</div>

<script>
    function togglePassword() {
        const passwordField = document.getElementById('password');
        const toggleText = document.querySelector('.show-password');

        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            toggleText.textContent = 'Ocultar';
        } else {
            passwordField.type = 'password';
            toggleText.textContent = 'Mostrar';
        }
    }
</script>

</body>
</html>
