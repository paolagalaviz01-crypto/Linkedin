<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
    <title>Registro</title>
    
</head>
<body>
    <header class="header">
    <a href="/">
        <img src="img/Linkedin-Logo.png" alt="Logo de LinkedIn" class="logoizq">
    </a>
</header>
<div class="container">

    <h2>Saca el máximo partido a tu vida profesional</h2>

    <form method="POST" action="/register">
        @csrf
        <div>
            <label>Nombre</label>
            <input type="text" name="name" required>
        </div>
        <div>
            <label>Correo</label>
            <input type="email" name="email" required>
            </div>
        <div>
            <label>Contraseña</label>
            <input type="password" name="password" required>
        </div>
        <div>
            <label>Confirmar Contraseña</label>
            <input type="password" name="password_confirmation" required>
        </div>

        <div class="checkbox-container">
            <input type="checkbox" name="remember" id="remember">
            <label for="remember">Recordarme</label>
        </div>

        <button type="submit" class="btn-submit">Aceptar y unirse</button>
        <div class="small-text">
            Al hacer clic en «Aceptar y unirse», aceptas las <a href="#">Condiciones de uso</a>, la <a href="#">Política de privacidad</a> y la <a href="#">Política de cookies</a> de LinkedIn.
        </div>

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

</body>
</html>